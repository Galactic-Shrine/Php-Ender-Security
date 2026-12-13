<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Security;

use GalacticShrine\Translation\Contracts\ExceptionMessages;
use GalacticShrine\Ender\Contracts\Identity\IdentifierInterface;
use InvalidArgumentException;

/** Immutable authenticated principal; the ID is an Identity contract (GsId by default). */
final readonly class Principal
{
    /** @var list<string> */
    private array $Roles;

    /** @param list<string> $Roles */
    public function __construct(public IdentifierInterface $Id, array $Roles = [])
    {
        foreach ($Roles as $Role) {
            if (!is_string($Role) || $Role === '') {
                throw ExceptionMessages::Attach(
                    new InvalidArgumentException('Role names must be nonempty strings.'),
                    'ender.security.role_names_invalid',
                );
            }
        }
        $this->Roles = array_values(array_unique($Roles));
    }

    /** @return list<string> */
    public function Roles(): array { return $this->Roles; }
}
