<?php

namespace App\Tests\Smoke;

use App\Entity\User;
use App\Tests\TypedServices;
use Doctrine\ORM\EntityManagerInterface;
use Sonata\AdminBundle\Admin\AbstractAdmin;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Who may give which role on the user pages of the admin.
 *
 * @coversNothing
 */
class UserAdminTest extends WebTestCase
{
    use TypedServices;

    private const USERNAMES = ['role-test', 'role-test-new'];

    private KernelBrowser $client;

    protected function tearDown(): void
    {
        foreach (self::USERNAMES as $username) {
            $user = $this->user($username);
            if (null !== $user) {
                $this->entityManager()->remove($user);
            }
        }
        $this->entityManager()->flush();

        parent::tearDown();
    }

    public function testAnAdminCreatesAdminsOnlyWithoutChoosingARole(): void
    {
        $this->loginWithRole('ROLE_ADMIN');

        $crawler = $this->client->request('GET', '/admin/users/create');
        $this->assertResponseIsSuccessful();
        $this->assertCount(0, $crawler->filter('input[name$="[roles][]"]'));

        $form = $crawler->filter('button[name="btn_create_and_list"]')->form();
        foreach (array_keys($form->getPhpValues()) as $name) {
            $values = $form->getPhpValues()[$name];
            if (is_array($values) && isset($values['username'])) {
                $form[$name . '[username]'] = 'role-test-new';
                $form[$name . '[email]'] = 'role-test-new@example.com';
            }
        }
        $this->client->submit($form);
        $this->assertResponseRedirects();

        $created = $this->user('role-test-new');
        self::assertNotNull($created);
        self::assertContains('ROLE_ADMIN', $created->getRoles());
        self::assertNotContains('ROLE_SUPER_ADMIN', $created->getRoles());
    }

    public function testAnAdminFindsTheUsersInTheMenu(): void
    {
        $this->loginWithRole('ROLE_ADMIN');

        $crawler = $this->client->request('GET', '/admin/dashboard');
        $this->assertResponseIsSuccessful();
        $this->assertGreaterThan(0, $crawler->filter('.sidebar-menu a[href^="/admin/users/"]')->count());
    }

    public function testASuperAdminChoosesTheRoles(): void
    {
        $this->loginWithRole('ROLE_SUPER_ADMIN');

        $crawler = $this->client->request('GET', '/admin/users/create');
        $this->assertResponseIsSuccessful();
        $roles = $crawler->filter('input[name$="[roles][]"]')->extract(['value']);
        self::assertContains('ROLE_ADMIN', $roles);
        self::assertContains('ROLE_MEDIA_ADMIN', $roles);
        self::assertContains('ROLE_SUPER_ADMIN', $roles);
    }

    public function testTheSimpleContentsAreForSuperAdminsOnly(): void
    {
        $this->loginWithRole('ROLE_ADMIN');
        $admin = self::service(AbstractAdmin::class, 'hg_simple_content.admin.simple_content');

        $this->client->request('GET', $admin->generateUrl('list'));
        $this->assertResponseStatusCodeSame(403);
    }

    private function loginWithRole(string $role): void
    {
        $this->client = static::createClient();

        $user = new User()->setUsername('role-test')->setEmail('role-test@example.com')->setEnabled(true);
        $user->setRoles([$role]);
        $user->setPassword('not-used');
        $this->entityManager()->persist($user);
        $this->entityManager()->flush();

        $this->client->loginUser($user, 'admin');
    }

    private function user(string $username): ?User
    {
        return $this->entityManager()->getRepository(User::class)->findOneBy(['username' => $username]);
    }

    private function entityManager(): EntityManagerInterface
    {
        return self::service(EntityManagerInterface::class);
    }
}
