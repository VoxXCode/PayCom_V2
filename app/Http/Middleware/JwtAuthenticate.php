<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class JwtAuthenticate
{
    public function __construct(private readonly JwtService $jwt)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $token = $this->jwt->extractBearerToken($request);

        if ($token === null) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Token JWT tidak ditemukan. Sertakan header Authorization: Bearer <token>.',
            ], 401);
        }

        try {
            $payload = $this->jwt->decodeToken($token);
            $userId = (int) ($payload['sub'] ?? 0);
            $user = $userId > 0 ? User::find($userId) : null;

            if (!$user) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Pengguna pemilik token JWT tidak ditemukan.',
                ], 401);
            }

            Auth::setUser($user);
            $request->setUserResolver(fn () => $user);
            $request->attributes->set('jwt_payload', $payload);
        } catch (Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 401);
        }

        return $next($request);
    }
}
