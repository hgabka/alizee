<?php

namespace App\DataFixtures;

use App\Entity\Pages\ContentPage;
use App\Entity\Pages\HomePage;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\OrderedFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Hgabka\NodeBundle\Entity\Node;
use Hgabka\NodeBundle\Helper\Services\PageCreatorService;
use Hgabka\PagePartBundle\Entity\TextPagePart;
use Hgabka\PagePartBundle\Helper\Services\PagePartCreatorService;
use Hgabka\UtilsBundle\Entity\Role;
use Hgabka\UtilsBundle\Model\UserManager;

/**
 * DefaultSiteFixtures.
 */
class TestSiteFixtures extends Fixture implements OrderedFixtureInterface
{
    /**
     * Username that is used for creating pages.
     */
    public const ADMIN_USERNAME = 'admin';

    /**
     * @var ObjectManager
     */
    private $manager;

    /**
     * @var PageCreatorService
     */
    private $pageCreator;

    /**
     * @var PagePartCreatorService
     */
    private $pagePartCreator;

    /** @var UserManager */
    private $userManager;

    /**
     * Defined locales during generation.
     *
     * @var list<string>
     */
    private array $requiredLocales;

    /**
     * TestSiteFixtures constructor.
     *
     * @param PageCreatorService     $pageCreator
     * @param PagePartCreatorService $pagePartCreator
     * @param UserManager            $userManager
     * @param string                 $requiredLocales the locales, separated by "|"
     */
    public function __construct(
        PageCreatorService $pageCreator,
        PagePartCreatorService $pagePartCreator,
        UserManager $userManager,
        string $requiredLocales,
    ) {
        $this->pageCreator = $pageCreator;
        $this->pagePartCreator = $pagePartCreator;
        $this->userManager = $userManager;
        $this->requiredLocales = explode('|', $requiredLocales);
    }

    /**
     * Load data fixtures with the passed EntityManager.
     *
     * @param ObjectManager $manager
     */
    public function load(ObjectManager $manager): void
    {
        $this->manager = $manager;

        /** @var \App\Entity\User $user */
        $user = $this->userManager->createUser();
        $user->setUsername('admin');
        $user->setPlainPassword('Stigmata76');
        $user->setRoles(['ROLE_KING']);
        $user->setEmail('test@test.hu');
        $user->setEnabled(true);

        $manager->persist($user);
        $manager->flush();
        $this->userManager->updateUser($user);

        /** @var \App\Entity\User $user2 */
        $user2 = $this->userManager->createUser();
        $user2->setUsername('testadmin');
        $user2->setName('Adminisztrátor');
        $user2->setPlainPassword('Pass1234');
        $user2->setRoles(['ROLE_ADMIN']);
        $user2->setEmail('test@test2.hu');
        $user2->setEnabled(true);

        $manager->persist($user2);
        $this->userManager->updateUser($user2);

        $this->createHomePage();
        $this->createContentPages();

        $this->manager->flush();

        $this->initRoles();
    }

    /**
     * Get the order of this fixture.
     *
     * @return int
     */
    public function getOrder(): int
    {
        return 51;
    }

    protected function createNewContentPageHelper(Node $parent, string $title, string $slug, string $internalName): ContentPage
    {
        $contentPage = new ContentPage();
        $contentPage->setTitle($title);

        $translations = [];
        foreach ($this->requiredLocales as $locale) {
            $translations[] = [
                'language' => $locale,
                'callback' => static function ($page, $translation, $seo) use ($slug, $title) {
                    $translation->setTitle($title);
                    $translation->setSlug($slug);
                    $translation->setWeight(20);
                },
            ];
        }

        $options = [
            'parent' => $parent,
            'page_internal_name' => $internalName,
            'set_online' => true,
            'hidden_from_nav' => false,
            'creator' => self::ADMIN_USERNAME,
        ];

        $this->pageCreator->createPage($contentPage, $translations, $options);

        return $contentPage;
    }

    protected function initRoles(): void
    {
        $role1 = new Role('ROLE_PERMISSIONMANAGER');
        $role1
            ->setName('Engedélykezelő')
        ;
        $this->manager->persist($role1);

        $role2 = new Role('ROLE_ADMIN');
        $role2
            ->setName('Admin')
        ;
        $this->manager->persist($role2);

        $role3 = new Role('ROLE_SUPER_ADMIN');
        $role3
            ->setName('Szuperadmin')
        ;
        $this->manager->persist($role3);

        $roleKing = new Role('ROLE_KING');
        $roleKing
            ->setName('King')
        ;
        $this->manager->persist($roleKing);

        $role4 = new Role('PUBLIC_ACCESS');
        $role4
            ->setName('Vendég felhasználó')
        ;
        $this->manager->persist($role4);

        /*$role5 = new Role('ROLE_BUYER');
        $role5
            ->setName('Regisztrált felhasználó')
        ;
        $this->manager->persist($role5);*/
        $this->manager->flush();
    }

    /**
     * Create a Homepage.
     */
    private function createHomePage(): void
    {
        $homePage = new HomePage();
        $homePage
            ->setTitle('Home')
            ->setPageTitle('Főoldal')
        ;

        $translations = [];
        foreach ($this->requiredLocales as $locale) {
            $translations[] = [
                'language' => $locale,
                'callback' => static function ($page, $translation, $seo) {
                    $translation->setTitle('Főoldal');
                    $translation->setSlug('');
                },
            ];
        }

        $options = [
            'parent' => null,
            'page_internal_name' => 'homepage',
            'set_online' => true,
            'hidden_from_nav' => false,
            'creator' => self::ADMIN_USERNAME,
        ];

        $homeNode = $this->pageCreator->createPage($homePage, $translations, $options);

        foreach ($this->requiredLocales as $locale) {
            $pp = new TextPagePart();
            $pp->setContent('<p>Lórum ipse</p>');

            $this->pagePartCreator->addPagePartToPage($homeNode, $pp, $locale);
        }
    }

    /**
     * Create a ContentPage.
     */
    private function createContentPages(): void
    {
        $nodeRepo = $this->manager->getRepository(Node::class);
        $homePage = $nodeRepo->findOneBy(['internalName' => 'homepage']);

        $this->createNewContentPageHelper($homePage, 'Általános szerződési feltételek', 'aszf', 'aszf');

        foreach ($this->requiredLocales as $locale) {
            $pagePart = new TextPagePart();
            $pagePart->setContent('<p>Azt tudniillik, hogy jaziája a kelést kedélyként parta náték felé is bizalt. A kelést kedélyként parta náték felől „fesbet be a dőzésbe” a jobbágyság, és a „arakony” bantosság, amelynek több izzásban is törözlő jaziája van. Hustálja ezt mindenekelőtt az, hogy a jobbágyság sok komlan: van benne kéziségnek gikás kíva, attitűd, varingás és gedvet, furda a kőttes stés tudíriusára, gyező tető, hiúzás, solica, csorítály és sok pellen.</p>');
            $this->pagePartCreator->addPagePartToPage('aszf', $pagePart, $locale);
        }
    }
}
