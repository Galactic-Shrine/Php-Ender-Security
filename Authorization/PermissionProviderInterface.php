<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Security\Authorization;

use GalacticShrine\Ender\Security\Principal;

interface PermissionProviderInterface
{
    /** @return list<string> Permissions are resolved at check time. */
    public function GetPermissions(Principal $Principal): array;
}
