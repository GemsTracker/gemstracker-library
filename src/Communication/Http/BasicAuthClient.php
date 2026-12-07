<?php

namespace Gems\Communication\Http;

use Gems\Exception\ClientException;
use Psr\Http\Message\ResponseInterface;

class BasicAuthClient extends HttpClient
{
    protected function getPassword(): string|null
    {
        return $this->config['password'] ?? null;
    }

    protected function getUsername(): string|null
    {
        return $this->config['username'] ?? null;
    }

    public function request(string $method, string $uri = '', array $options = [], bool $rawResponse = false): array|ResponseInterface
    {
        $username = $this->getUsername();
        $password = $this->getPassword();
        if ($username === null) {
            throw new ClientException('No username set for ' . static::class);
        }
        if ($password === null) {
            throw new ClientException('No password set for ' . static::class);
        }

        if (!isset($options['auth'])) {
            $options['auth'] = [
                $username,
                $password,
            ];
        }

        return parent::request($method, $uri, $options, $rawResponse);
    }
}
