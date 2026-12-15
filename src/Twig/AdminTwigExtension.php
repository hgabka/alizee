<?php

namespace App\Twig;

use Sonata\AdminBundle\Admin\AdminInterface;
use Sonata\AdminBundle\Admin\BreadcrumbsBuilderInterface;
use Twig\Environment;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class AdminTwigExtension extends AbstractExtension
{
    /** @var BreadcrumbsBuilderInterface */
    protected $breadcrumbBuilder;

    /**
     * @param BreadcrumbsBuilderInterface $breadcrumbBuilder
     */
    public function __construct(BreadcrumbsBuilderInterface $breadcrumbBuilder)
    {
        $this->breadcrumbBuilder = $breadcrumbBuilder;
    }

    /**
     * @return TwigFunction[]
     */
    public function getFunctions(): array
    {
        return [
            new TwigFunction('render_breadcrumbs_for_admin', [$this, 'renderBreadcrumbsForAdmin'], [
                'is_safe' => ['html'],
                'needs_environment' => true,
            ]),
        ];
    }

    /**
     * @param AdminInterface<object> $admin
     *
     * @phpstan-template T of object
     *
     * @phpstan-param AdminInterface<T> $admin
     */
    public function renderBreadcrumbsForAdmin(
        Environment $environment,
        AdminInterface $admin,
        string $action,
    ): string {
        return $environment->render('admin_layout/Breadcrumb/breadcrumb_title.html.twig', [
            'items' => $this->breadcrumbBuilder->getBreadcrumbs($admin, $action),
            'admin' => $admin,
        ]);
    }
}
