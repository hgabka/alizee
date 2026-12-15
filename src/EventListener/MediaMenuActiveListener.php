<?php

namespace App\EventListener;

use Sonata\AdminBundle\Event\ConfigureMenuEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RequestStack;

use const PHP_URL_QUERY;

/**
 * HgabkaMediaBundle rebuilds the "Médiatár" group's children itself (one
 * item per folder, see AdminMenuListener::addMenuItems), which happens
 * after Sonata's own active-item matching already ran, and folderId is a
 * query parameter, not a routing requirement, so KnpMenu's route voter
 * can't tell the folders apart. Mark the matching one — and by extension
 * (isAncestor) the "Médiatár" group itself — current by hand.
 */
class MediaMenuActiveListener implements EventSubscriberInterface
{
    public function __construct(private RequestStack $requestStack)
    {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            ConfigureMenuEvent::SIDEBAR => ['onConfigureMenu', -10],
        ];
    }

    public function onConfigureMenu(ConfigureMenuEvent $event): void
    {
        $group = $event->getMenu()->getChild('hg_media.group');
        if (null === $group) {
            return;
        }

        $folderId = $this->requestStack->getCurrentRequest()?->query->get('folderId');
        if (null === $folderId) {
            return;
        }

        foreach ($group->getChildren() as $child) {
            $query = [];
            parse_str((string) parse_url($child->getUri() ?? '', PHP_URL_QUERY), $query);

            if (isset($query['folderId']) && (string) $query['folderId'] === (string) $folderId) {
                $child->setCurrent(true);

                break;
            }
        }
    }
}
