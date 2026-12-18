<?php

namespace App\EventListener;

use Knp\Menu\ItemInterface;
use Sonata\AdminBundle\Event\ConfigureMenuEvent;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

/**
 * Puts the top-level sidebar entries in the order given by the
 * `admin_menu_order` parameter (see services.yaml): the group labels, in
 * order. Entries not listed keep their relative order after the listed ones;
 * with an empty list nothing changes.
 *
 * Group order otherwise follows service registration order, which can't
 * express this once bundle-provided admins are mixed in — re-ordering the
 * built tree is the one extension point that leaves how each entry is built
 * untouched.
 */
#[AsEventListener(event: ConfigureMenuEvent::SIDEBAR, method: 'onConfigureMenu', priority: -100)]
final readonly class MenuOrderListener
{
    /**
     * @param list<string> $order
     */
    public function __construct(
        #[Autowire('%admin_menu_order%')]
        private array $order,
    ) {
    }

    public function onConfigureMenu(ConfigureMenuEvent $event): void
    {
        if ([] === $this->order) {
            return;
        }

        $menu = $event->getMenu();
        $children = $menu->getChildren();

        $rank = function (ItemInterface $item): int {
            $position = array_search($item->getLabel(), $this->order, true);

            return false === $position ? count($this->order) : $position;
        };

        $names = array_keys($children);
        // usort is stable: entries outside the list keep their relative order.
        usort($names, static fn (string $a, string $b): int => $rank($children[$a]) <=> $rank($children[$b]));

        $menu->reorderChildren($names);
    }
}
