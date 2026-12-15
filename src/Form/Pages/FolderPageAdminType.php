<?php

namespace App\Form\Pages;

use App\Entity\Pages\FolderPage;
use Hgabka\NodeBundle\Form\Pages\AbstractFolderPageAdminType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FolderPageAdminType extends AbstractFolderPageAdminType
{
    /**
     * Sets the default options for this type.
     *
     * @param OptionsResolver $resolver the resolver for the options
     */
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => FolderPage::class,
        ]);
    }
}
