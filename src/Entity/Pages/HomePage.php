<?php

namespace App\Entity\Pages;

use App\Form\Pages\HomePageAdminType;
use Doctrine\ORM\Mapping as ORM;
use Hgabka\HttpCacheBundle\Attribute\HttpCache;
use Hgabka\NodeBundle\Entity\AbstractPage;
use Hgabka\NodeBundle\Entity\HomePageInterface;
use Hgabka\NodeBundle\Entity\Pages\LinkPage;
use Hgabka\PagePartBundle\Helper\HasPageTemplateInterface;

#[ORM\Entity]
#[ORM\Table(name: 'app_home_pages')]
#[HttpCache]
class HomePage extends AbstractPage implements HasPageTemplateInterface, HomePageInterface
{
    /**
     * Returns the default backend form type for this page.
     *
     * @return string
     */
    public function getDefaultAdminType(): string
    {
        return HomePageAdminType::class;
    }

    /**
     * @return array<array<string, mixed>>
     */
    public function getPossibleChildTypes(): array
    {
        return [
            [
                'name' => 'Egyszerű aloldal',
                'class' => ContentPage::class,
            ],
            [
                'name' => 'Link',
                'class' => LinkPage::class,
            ],
            [
                'name' => 'Gyűjtőoldal',
                'class' => FolderPage::class,
            ],
        ];
    }

    /**
     * @return string[]
     */
    public function getPagePartAdminConfigurations(): array
    {
        return ['main'];
    }

    /**
     * {@inheritdoc}
     */
    public function getPageTemplates(): array
    {
        return ['homepage'];
    }

    /**
     * @return string
     */
    public function getDefaultView(): string
    {
        return 'Pages/HomePage/view.html.twig';
    }

    /**
     * {@inheritdoc}
     */
    public function getSearchType(): string
    {
        return 'Home';
    }
}
