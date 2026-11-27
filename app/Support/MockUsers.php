<?php

namespace App\Support;

/**
 * Mock authentication (mirrors pos/react stores/auth.ts).
 *
 * Any non-empty email/password logs in. A suggested demo account
 * (caixa@loja.com / demo123) is shown on the login screen.
 */
class MockUsers
{
    public const DEMO_EMAIL = 'caixa@loja.com';
    public const DEMO_PASSWORD = 'demo123';

    /**
     * @return array{id:int,name:string,email:string,role:string,store:string}|null
     */
    public function authenticate(string $email, string $password): ?array
    {
        if ($email === '' || $password === '') {
            return null;
        }

        $isDemo = $email === self::DEMO_EMAIL;
        $handle = explode('@', $email)[0] ?: 'Operador';
        $raw = trim(preg_replace('/[._-]/', ' ', $handle)) ?: 'Operador';
        $name = $isDemo ? 'Ana Souza' : ucfirst($raw);

        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'role' => 'Operador de Caixa',
            'store' => 'Loja Centro',
        ];
    }

    /** @return array<string,mixed> */
    public function register(string $name, string $email): array
    {
        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'role' => 'Operador de Caixa',
            'store' => '',
        ];
    }
}
