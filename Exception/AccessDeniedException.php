<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Security\Exception;

use GalacticShrine\Translation\Contracts\TranslatableExceptionInterface;
use GalacticShrine\Translation\Contracts\TranslatableMessage;
use RuntimeException;

final class AccessDeniedException extends RuntimeException implements TranslatableExceptionInterface
{
    public function __construct()
    {
        parent::__construct('Access denied.');
    }

    public function GetTranslatableMessage(): TranslatableMessage
    {
        return new TranslatableMessage('ender.security.access_denied', [], 'Access denied.', 'exceptions');
    }
}
