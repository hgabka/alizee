<?php

namespace App\Tests\Smoke;

use App\Entity\Pages\ContentPage;
use App\Entity\Pages\HomePage;
use App\Entity\User;
use App\Tests\TypedServices;
use Doctrine\DBAL\Connection;
use Doctrine\ORM\EntityManagerInterface;
use Hgabka\MediaBundle\Entity\Folder;
use Hgabka\MediaBundle\Entity\Media;
use Hgabka\NodeBundle\Entity\NodeTranslation;
use Hgabka\NodeBundle\Helper\Services\PageCreatorService;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Console\Tester\CommandTester;

/**
 * The basics of every project: the public pages open, the admin needs a login, a preview needs a signed link.
 * Extend it with the pages of the project.
 *
 * @coversNothing
 */
class SiteSmokeTest extends WebTestCase
{
    use TypedServices;

    /** the tables the tests write to */
    private const TABLES = ['hg_media_folders', 'hg_media_folder_translation', 'hg_media_media', 'hg_media_media_translation', 'hg_node_node_versions', 'hg_node_node_translations', 'hg_node_nodes', 'app_home_pages', 'app_content_pages', 'hg_seo_seo', 'acl_object_identity_ancestors', 'acl_entries', 'acl_object_identities'];

    private KernelBrowser $client;

    /** @var array<string, int> the highest id of the tables before the test */
    private array $maxIds = [];

    protected function setUp(): void
    {
        $this->client = static::createClient();
        foreach (self::TABLES as $table) {
            $this->maxIds[$table] = (int) $this->connection()->fetchOne(sprintf('SELECT COALESCE(MAX(%s), 0) FROM %s', $this->idColumn($table), $table));
        }

        $user = (new User())->setUsername('smoke-test')->setEmail('smoke-test@example.com')->setEnabled(true);
        $user->setRoles(['ROLE_SUPER_ADMIN']);
        $user->setPassword('not-used');
        $this->entityManager()->persist($user);
        $this->entityManager()->flush();
    }

    protected function tearDown(): void
    {
        $connection = $this->connection();
        $connection->executeStatement('SET FOREIGN_KEY_CHECKS=0');
        foreach (array_reverse($this->maxIds) as $table => $max) {
            $connection->executeStatement(sprintf('DELETE FROM %s WHERE %s > ?', $table, $this->idColumn($table)), [$max]);
        }
        $connection->executeStatement('SET FOREIGN_KEY_CHECKS=1');

        $user = $this->entityManager()->getRepository(User::class)->findOneBy(['username' => 'smoke-test']);
        if (null !== $user) {
            $this->entityManager()->remove($user);
            $this->entityManager()->flush();
        }

        parent::tearDown();
    }

    public function testPublicPagesAndSitemapOpen(): void
    {
        $home = $this->page(new HomePage(), 'smoke-home', true);
        $this->page(new ContentPage(), 'smoke-content', true, $home);

        $this->client->request('GET', '/smoke-content');
        $this->assertResponseIsSuccessful();
        // the HTTP cache is off by default
        $this->assertTrue($this->client->getResponse()->headers->hasCacheControlDirective('private'));

        $this->client->request('GET', '/sitemap.xml');
        $this->assertResponseIsSuccessful();
        $this->assertStringContainsString('/smoke-content</loc>', (string) $this->client->getResponse()->getContent());

        $this->client->request('GET', '/smoke-missing');
        $this->assertResponseStatusCodeSame(404);
    }

    public function testPreviewNeedsASignedLink(): void
    {
        $draft = $this->page(new ContentPage(), 'smoke-draft', false);
        $id = $draft->getId();

        foreach (['/smoke-draft', '/preview/smoke-draft'] as $url) {
            $this->client->request('GET', $url);
            $this->assertResponseStatusCodeSame(404, $url);
        }

        $this->loginAsAdmin();
        $this->client->request('GET', '/admin/cms/preview/' . $id);
        $this->assertResponseRedirects();
        $this->client->followRedirect();
        $this->assertResponseIsSuccessful();
    }

    public function testAdminNeedsALogin(): void
    {
        $this->client->request('GET', '/admin/cms/list');
        $this->assertResponseRedirects();

        $this->loginAsAdmin();
        $this->client->request('GET', '/admin/cms/list');
        $this->assertResponseIsSuccessful();
    }

    public function testEveryPageOfTheAdminMenuOpens(): void
    {
        $this->mediaFolder();
        $this->loginAsAdmin();

        $crawler = $this->client->request('GET', '/admin/dashboard');
        $this->assertResponseIsSuccessful();
        $urls = array_unique($crawler->filter('.sidebar-menu a[href^="/"]')->extract(['href']));
        self::assertGreaterThan(5, count($urls), 'The admin menu is not there');

        foreach ($urls as $url) {
            $this->client->request('GET', $url);
            while ($this->client->getResponse()->isRedirection()) {
                $this->client->followRedirect();
            }
            $this->assertResponseIsSuccessful($url);
        }
    }

    public function testThePageEditorAndTheMediaPagesOpen(): void
    {
        $page = $this->page(new ContentPage(), 'smoke-edit', true);
        $media = (new Media())->setCurrentLocale('hu')->setUuid(uniqid('smoke'))->setName('smoke.pdf')
            ->setContentType('application/pdf')->setLocation('local')->setOriginalFilename('smoke.pdf')->setUrl('/uploads/media/smoke.pdf');
        $media->setFolder($this->mediaFolder());
        $this->entityManager()->persist($media);
        $this->entityManager()->flush();
        $this->loginAsAdmin();

        foreach (['/admin/cms/nodes/' . $page->getNode()?->getId(), '/admin/media/' . $media->getId(), '/admin/media/usage/' . $media->getId()] as $url) {
            $this->client->request('GET', $url);
            $this->assertResponseIsSuccessful($url);
        }
    }

    public function testTheScheduledCommandsRun(): void
    {
        $application = new Application(self::$kernel);

        foreach (['hgabka:nodes:cron', 'hgabka:links:check'] as $name) {
            $tester = new CommandTester($application->find($name));
            $this->assertSame(0, $tester->execute([]), $name . ': ' . $tester->getDisplay());
        }
    }

    private function mediaFolder(): Folder
    {
        $folder = (new Folder())->setCurrentLocale('hu')->setRel('media');
        $folder->setName('smoke');
        $this->entityManager()->persist($folder);
        $this->entityManager()->flush();

        return $folder;
    }

    private function loginAsAdmin(): void
    {
        $user = $this->entityManager()->getRepository(User::class)->findOneBy(['username' => 'smoke-test']);
        self::assertInstanceOf(User::class, $user);
        $this->client->loginUser($user, 'admin');
    }

    private function page(HomePage|ContentPage $page, string $slug, bool $online, ?NodeTranslation $parent = null): NodeTranslation
    {
        $page->setTitle($slug);
        $options = ['set_online' => $online, 'creator' => 'smoke-test'];
        if (null !== $parent) {
            $options['parent'] = $parent->getNode();
        }

        $node = self::service(PageCreatorService::class)->createPage($page, [[
            'language' => 'hu',
            'callback' => static function ($page, NodeTranslation $translation) use ($slug, $parent): void {
                $translation->setTitle($slug);
                $translation->setSlug(null === $parent && $page instanceof HomePage ? '' : $slug);
            },
        ]], $options);

        return $node->getNodeTranslation('hu', true);
    }

    private function idColumn(string $table): string
    {
        return 'acl_object_identity_ancestors' === $table ? 'object_identity_id' : 'id';
    }

    private function entityManager(): EntityManagerInterface
    {
        return self::service(EntityManagerInterface::class);
    }

    private function connection(): Connection
    {
        return $this->entityManager()->getConnection();
    }
}
