<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Common\DataFixtures\OrderedFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Hgabka\SettingsBundle\Entity\Setting;

/**
 * The site's default settings, e.g. `default_sender_mail`/`default_sender_name`
 * consumed by `DefaultSenderListener`. Tagged with its own group so it can be
 * loaded in isolation (`--group=settings --append`) — `TestSiteFixtures` isn't
 * idempotent, so a bare `--append` re-run of everything fails.
 */
class SettingsFixtures extends Fixture implements OrderedFixtureInterface, FixtureGroupInterface
{
    public function load(ObjectManager $manager): void
    {
        $settingDefaultMail = new Setting();
        $settingDefaultMail
            ->setType('email')
            ->setName('default_sender_mail')
            ->setEditable(true)
            ->setVisible(true)
            ->setRequired(true)
            ->setCultureAware(false)
            ->setGeneralValue('info@example.com')
            ->translate('hu')->setDescription('Az oldal emailek feladója (email)')
        ;
        $manager->persist($settingDefaultMail);

        $settingDefaultName = new Setting();
        $settingDefaultName
            ->setType('string')
            ->setName('default_sender_name')
            ->setEditable(true)
            ->setVisible(true)
            ->setRequired(true)
            ->setCultureAware(false)
            ->setGeneralValue('Az oldal neve')
            ->translate('hu')->setDescription('Az oldal emailek feladója (név)')
        ;
        $manager->persist($settingDefaultName);

        $manager->flush();
    }

    public function getOrder(): int
    {
        return 54;
    }

    public static function getGroups(): array
    {
        return ['settings'];
    }
}
