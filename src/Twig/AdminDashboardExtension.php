<?php

namespace App\Twig;

use App\Admin\AdminMenuArranger;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

class AdminDashboardExtension extends AbstractExtension
{
    public function __construct(private readonly AdminMenuArranger $arranger)
    {
    }

    public function getFilters(): array
    {
        return [
            new TwigFilter('arrange_admin_groups', [$this->arranger, 'arrangeDashboardGroups']),
        ];
    }
}
