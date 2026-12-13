<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Security\Authorization;

use GalacticShrine\Translation\Contracts\ExceptionMessages;
use GalacticShrine\Ender\Security\Exception\AccessDeniedException;
use GalacticShrine\Ender\Security\Principal;
use InvalidArgumentException;

/** Fail-closed policy: any Deny vetoes, otherwise one Grant is required. */
final class AuthorizationChecker
{
    /** @var list<VoterInterface> */
    private array $Voters = [];

    /** @param iterable<VoterInterface> $Voters */
    public function __construct(private readonly PermissionProviderInterface $Provider, iterable $Voters = [])
    {
        foreach ($Voters as $Voter) { $this->AddVoter($Voter); }
    }

    public function AddVoter(VoterInterface $Voter): void { $this->Voters[] = $Voter; }

    public function IsGranted(Principal $Principal, string $Permission, mixed $Subject = null): bool
    {
        if ($Permission === '') {
            throw ExceptionMessages::Attach(
                new InvalidArgumentException('Permission cannot be empty.'),
                'ender.security.permission_required',
            );
        }
        $Grant = in_array($Permission, $this->Provider->GetPermissions($Principal), true);
        foreach ($this->Voters as $Voter) {
            $Decision = $Voter->Vote($Principal, $Permission, $Subject);
            if ($Decision === AccessDecision::Deny) { return false; }
            if ($Decision === AccessDecision::Grant) { $Grant = true; }
        }
        return $Grant;
    }

    public function Require(Principal $Principal, string $Permission, mixed $Subject = null): void
    {
        if (!$this->IsGranted($Principal, $Permission, $Subject)) {
            throw new AccessDeniedException();
        }
    }
}
