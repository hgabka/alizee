<?php

namespace App\EventListener;

use App\Entity\User;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;

/**
 * Keeps `User::$lastLogin` up to date on every successful login.
 */
#[AsEventListener(event: LoginSuccessEvent::class, method: 'onLoginSuccess')]
readonly class BackendUserLoginListener
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function onLoginSuccess(LoginSuccessEvent $event): void
    {
        $user = $event->getUser();

        if (!$user instanceof User) {
            return;
        }

        // `User::$lastLogin` is a mutable datetime column, Doctrine's
        // DateTimeType rejects a DateTimeImmutable outright.
        $user->setLastLogin(new DateTime());
        $this->em->flush();
    }
}
