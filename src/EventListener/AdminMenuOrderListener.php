<?php

namespace App\EventListener;

use App\Admin\AdminMenuArranger;
use Sonata\AdminBundle\Event\ConfigureMenuEvent;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

/**
 * Applies AdminMenuArranger to the sidebar. Runs after the bundles' own sidebar listeners (negative priority),
 * because those rewrite their groups.
 */
#[AsEventListener(event: ConfigureMenuEvent::SIDEBAR, method: 'onSidebar', priority: -100)]
final readonly class AdminMenuOrderListener
{
    public function __construct(private AdminMenuArranger $arranger)
    {
    }

    public function onSidebar(ConfigureMenuEvent $event): void
    {
        $this->arranger->arrangeMenu($event->getMenu());
    }
}
