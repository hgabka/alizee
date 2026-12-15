<?php

namespace App\EventListener;

use Hgabka\EmailBundle\Event\MailBuilderEvents;
use Hgabka\EmailBundle\Event\MailSenderEvent;
use Hgabka\SettingsBundle\Helper\SettingsManager;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

/**
 * Supplies the default "from" address/name for outgoing mail from the
 * `default_sender_mail`/`default_sender_name` Settings (see
 * SettingsFixtures) rather than a hardcoded config value, so it can be
 * changed in the admin.
 */
#[AsEventListener(event: MailBuilderEvents::SET_DEFAULT_SENDER, method: 'onSetDefaultSender')]
readonly class DefaultSenderListener
{
    public function __construct(private SettingsManager $settingManager)
    {
    }

    public function onSetDefaultSender(MailSenderEvent $event): void
    {
        $event->setSenderData([$this->settingManager->get('default_sender_mail') => $this->settingManager->get('default_sender_name')]);
    }
}
