<?php

namespace App\Entity\Pages;

use App\Form\Pages\FolderPageAdminType;
use Doctrine\ORM\Mapping as ORM;
use Hgabka\NodeBundle\Entity\AbstractFolderPage;
use Hgabka\NodeBundle\Entity\Pages\LinkPage;

#[ORM\Entity]
#[ORM\Table(name: 'app_folder_pages')]
class FolderPage extends AbstractFolderPage
{
    /**
     * Returns the default backend form type for this page.
     *
     * @return string
     */
    public function getDefaultAdminType(): string
    {
        return FolderPageAdminType::class;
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
                'name' => 'Gyűjtőoldal',
                'class' => self::class,
            ],
            [
                'name' => 'Link',
                'class' => LinkPage::class,
            ],
        ];
    }
}
