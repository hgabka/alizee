<?php

namespace App\Admin;

use Knp\Menu\ItemInterface;
use Sonata\AdminBundle\Admin\AdminInterface;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;

use function in_array;

/**
 * The one place that decides what the admin sees in the sidebar and on the dashboard. The groups below come first,
 * in this order, for everyone. Everyone except ROLE_SUPER_ADMIN sees only these; ROLE_SUPER_ADMIN also keeps the
 * extra entries, after the listed ones, in their original relative order.
 *
 * Only the visible entries are filtered here: access to the hidden admins is still decided by the roles.
 */
final readonly class AdminMenuArranger
{
    /**
     * Visible entries in order: the Sonata group name, or the admin code for a group with the on_top option.
     */
    private const array ORDER = [
        ['group' => 'hg_node.group'],       // CMS
        ['group' => 'hg_menu.group'],       // Menük
        ['group' => 'hg_seo.group'],        // SEO beállítások
        ['group' => 'hg_media.group'],      // Médiatár
        ['group' => 'hg_settings.group', 'admin' => 'hg_settings.admin.settings'], // Beállítások
        ['group' => 'hg_user.admin.group'], // Felhasználók
    ];

    public function __construct(private AuthorizationCheckerInterface $authorizationChecker)
    {
    }

    public function isFiltered(): bool
    {
        return !$this->authorizationChecker->isGranted('ROLE_SUPER_ADMIN');
    }

    /**
     * Sidebar: removes the other top-level entries and orders the rest.
     */
    public function arrangeMenu(ItemInterface $menu): void
    {
        $ordered = [];
        foreach (self::ORDER as $definition) {
            foreach ($menu->getChildren() as $name => $child) {
                $admin = $child->getExtra('admin');
                if ($this->matches((string) $name, $admin instanceof AdminInterface ? $admin->getCode() : null, $definition)) {
                    $ordered[] = $name;

                    break;
                }
            }
        }

        foreach (array_keys($menu->getChildren()) as $name) {
            if (in_array($name, $ordered, true)) {
                continue;
            }

            if ($this->isFiltered()) {
                $menu->removeChild($name);
            } else {
                $ordered[] = $name;
            }
        }

        $menu->reorderChildren($ordered);
    }

    /**
     * Dashboard: the same filter and order for the list of Sonata dashboard groups.
     *
     * @param array<int|string, array<string, mixed>> $groups
     *
     * @return array<int|string, array<string, mixed>>
     */
    public function arrangeDashboardGroups(iterable $groups): array
    {
        $groups = [...$groups];
        $result = [];
        $used = [];
        foreach (self::ORDER as $definition) {
            foreach ($groups as $name => $group) {
                $code = null;
                foreach ($group['items'] ?? [] as $item) {
                    if ($item instanceof AdminInterface) {
                        $code = $item->getCode();
                    }
                }
                if ($this->matches((string) ($group['label'] ?? $name), $code, $definition) || $this->matches((string) $name, $code, $definition)) {
                    $result[] = $group;
                    $used[$name] = true;

                    break;
                }
            }
        }

        if (!$this->isFiltered()) {
            foreach ($groups as $name => $group) {
                if (!isset($used[$name])) {
                    $result[] = $group;
                }
            }
        }

        return $result;
    }

    /**
     * @param array{group: string, admin?: string} $definition
     */
    private function matches(string $groupName, ?string $adminCode, array $definition): bool
    {
        return $groupName === $definition['group']
            || (null !== $adminCode && isset($definition['admin']) && $adminCode === $definition['admin']);
    }
}
