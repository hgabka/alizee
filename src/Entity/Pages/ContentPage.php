<?php

namespace App\Entity\Pages;

use App\Form\Pages\ContentPageAdminType;
use Doctrine\ORM\Mapping as ORM;
use Hgabka\HttpCacheBundle\Attribute\HttpCache;
use Hgabka\NodeBundle\Entity\AbstractPage;
use Hgabka\PagePartBundle\Helper\HasPageTemplateInterface;

#[ORM\Entity]
#[ORM\Table(name: 'app_content_pages')]
#[HttpCache]
class ContentPage extends AbstractPage implements HasPageTemplateInterface
{
    /**
     * Returns the default backend form type for this page.
     *
     * @return string
     */
    public function getDefaultAdminType(): string
    {
        return ContentPageAdminType::class;
    }

    /**
     * @return array<array<string, mixed>>
     */
    public function getPossibleChildTypes(): array
    {
        return [
            [
                'name' => 'Egyszerű aloldal',
                'class' => self::class,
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
        return ['contentpage'];
    }

    /**
     * @return string
     */
    public function getDefaultView(): string
    {
        return 'Pages/ContentPage/view.html.twig';
    }
}
