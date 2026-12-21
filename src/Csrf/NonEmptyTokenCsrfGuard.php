<?php

namespace Gems\Csrf;

use Mezzio\Csrf\CsrfGuardInterface;

class NonEmptyTokenCsrfGuard implements CsrfGuardInterface
{
    public function __construct(private readonly CsrfGuardInterface $csrfGuard)
    {
    }

    public function generateToken(string $keyName = '__csrf'): string
    {
        return $this->csrfGuard->generateToken($keyName);
    }

    public function validateToken(string $token, string $csrfKey = '__csrf'): bool
    {
        if ($token === '') {
            return false;
        }
        return $this->csrfGuard->validateToken($token, $csrfKey);
    }
}