<?php

namespace App\Services;

use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use RuntimeException;
use Throwable;

class JwtService
{
    public function issueToken(User $user): string
    {
        $now = time();
        $ttl = $this->getTtl();

        $payload = [
            'iss'   => (string) config('jwt.issuer', 'paycom-bld'),
            'iat'   => $now,
            'nbf'   => $now,
            'exp'   => $now + $ttl,
            'sub'   => (int) $user->id,
            'name'  => (string) $user->name,
            'email' => (string) $user->email,
            'role'  => (string) ($user->role ?? 'user'),
        ];

        return JWT::encode(
            $payload,
            (string) config('jwt.secret'),
            (string) config('jwt.algorithm', 'HS256')
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function decodeToken(string $token): array
    {
        try {
            $decoded = JWT::decode(
                $token,
                new Key((string) config('jwt.secret'), (string) config('jwt.algorithm', 'HS256'))
            );

            return (array) $decoded;
        } catch (Throwable $e) {
            throw new RuntimeException('Token JWT tidak valid atau sudah kedaluwarsa: ' . $e->getMessage(), 401, $e);
        }
    }

    public function extractBearerToken(Request $request): ?string
    {
        $header = $request->bearerToken();
        if (is_string($header) && trim($header) !== '') {
            return trim($header);
        }

        $auth = (string) ($request->header('Authorization') ?? '');
        if (preg_match('/Bearer\s+(.+)/i', $auth, $matches)) {
            return trim($matches[1]);
        }

        return null;
    }

    public function getTtl(): int
    {
        return max(60, (int) config('jwt.ttl', 86400));
    }
}
