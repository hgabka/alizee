<?php

namespace App\Form\Pages;

use App\Entity\Pages\ContentPage;
use Hgabka\NodeBundle\Form\PageAdminType;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * The admin type for content pages.
 */
class ContentPageAdminType extends PageAdminType
{
    /**
     * Sets the default options for this type.
     *
     * @param OptionsResolver $resolver the resolver for the options
     */
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ContentPage::class,
        ]);
    }

    /**
     * Returns the name of this type.
     *
     * @return string The name of this type
     */
    public function getBlockPrefix(): string
    {
        return 'contentpage';
    }
}
