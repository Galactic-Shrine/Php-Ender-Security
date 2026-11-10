<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Security\Authorization;

enum AccessDecision
{
    case Grant;
    case Deny;
    case Abstain;
}
