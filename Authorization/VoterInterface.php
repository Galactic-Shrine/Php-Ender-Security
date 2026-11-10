<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Security\Authorization;

use GalacticShrine\Ender\Security\Principal;

interface VoterInterface
{
    public function Vote(Principal $Principal, string $Permission, mixed $Subject = null): AccessDecision;
}
