<?php

namespace App\Security;

use Sonata\AdminBundle\Admin\AdminInterface;
use Sonata\AdminBundle\Security\Handler\SecurityHandlerInterface;
use Symfony\Component\DependencyInjection\Attribute\AutowireDecorated;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;

use function in_array;

/**
 * Decorates Sonata's own role-based security handler to carve out a
 * handful of admin sections (Átirányítások, Körlevelek,
 * Feliratkozottak, Tartalmak) that only ROLE_KING may reach — even a
 * plain ROLE_SUPER_ADMIN, which Sonata's handler otherwise lets bypass
 * every admin's access check unconditionally, is denied here.
 */
final class KingOnlyAdminSecurityHandler implements SecurityHandlerInterface
{
    private const array KING_ONLY_CODES = [
        'hg_settings.admin.redirect',
        'hg_email.admin.message',
        'hg_email.admin.subscriber',
        'hg_simple_content.admin.simple_content',
    ];

    public function __construct(
        #[AutowireDecorated]
        private readonly SecurityHandlerInterface $decorated,
        private readonly AuthorizationCheckerInterface $authorizationChecker,
    ) {
    }

    public function isGranted(AdminInterface $admin, $attributes, ?object $object = null): bool
    {
        if (in_array($admin->getCode(), self::KING_ONLY_CODES, true)) {
            return $this->authorizationChecker->isGranted('ROLE_KING');
        }

        return $this->decorated->isGranted($admin, $attributes, $object);
    }

    public function getBaseRole(AdminInterface $admin): string
    {
        return $this->decorated->getBaseRole($admin);
    }

    public function buildSecurityInformation(AdminInterface $admin): array
    {
        return $this->decorated->buildSecurityInformation($admin);
    }

    public function createObjectSecurity(AdminInterface $admin, object $object): void
    {
        $this->decorated->createObjectSecurity($admin, $object);
    }

    public function deleteObjectSecurity(AdminInterface $admin, object $object): void
    {
        $this->decorated->deleteObjectSecurity($admin, $object);
    }
}
