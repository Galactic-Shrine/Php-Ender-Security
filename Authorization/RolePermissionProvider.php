<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Security\Authorization;

use GalacticShrine\Ender\Security\Principal;
use InvalidArgumentException;

/** Simple mutable provider; a Doctrine/DB provider can implement the same contract. */
final class RolePermissionProvider implements PermissionProviderInterface
{
    /** @var array<string, list<string>> */
    private array $Mappings = [];

    /** @param list<string> $Permissions */
    public function SetRole(string $Role, array $Permissions): void
    {
        if ($Role === '') { throw new InvalidArgumentException('Role cannot be empty.'); }
        foreach ($Permissions as $Permission) {
            if (!is_string($Permission) || $Permission === '') {
                throw new InvalidArgumentException('Permission names must be nonempty strings.');
            }
        }
        $this->Mappings[$Role] = array_values(array_unique($Permissions));
    }

    public function GetPermissions(Principal $Principal): array
    {
        $Permissions = [];
        foreach ($Principal->Roles() as $Role) {
            foreach ($this->Mappings[$Role] ?? [] as $Permission) {
                $Permissions[$Permission] = $Permission;
            }
        }
        return array_values($Permissions);
    }
}
