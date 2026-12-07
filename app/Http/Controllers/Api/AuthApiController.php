<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\JwtService;
use App\Services\StorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthApiController extends Controller
{
    public function __construct(
        private readonly JwtService $jwt,
        private readonly StorageService $storage,
    ) {
    }

    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name'     => ['required', 'string', 'min:2', 'max:80'],
            'email'    => ['required', 'email', 'max:120', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'avatar'   => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi registrasi gagal.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $this->storage->storeUploadedFile($request->file('avatar'), 'avatars');
        }

        $user = User::create([
            'name'        => trim((string) $request->input('name')),
            'email'       => strtolower(trim((string) $request->input('email'))),
            'password'    => Hash::make((string) $request->input('password')),
            'role'        => 'user',
            'avatar_path' => $avatarPath,
        ]);

        $token = $this->jwt->issueToken($user);

        return response()->json([
            'status'       => 'success',
            'message'      => 'Registrasi berhasil.',
            'token_type'   => 'Bearer',
            'expires_in'   => $this->jwt->getTtl(),
            'access_token' => $token,
            'user'         => $user,
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Email dan password wajib diisi.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $user = User::where('email', strtolower(trim((string) $request->input('email'))))->first();
        if (!$user || !Hash::check((string) $request->input('password'), $user->password)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Email atau password tidak valid.',
            ], 401);
        }

        $token = $this->jwt->issueToken($user);

        return response()->json([
            'status'       => 'success',
            'message'      => 'Autentikasi JWT berhasil.',
            'token_type'   => 'Bearer',
            'expires_in'   => $this->jwt->getTtl(),
            'access_token' => $token,
            'user'         => $user,
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'status'      => 'success',
            'user'        => $request->user(),
            'jwt_payload' => $request->attributes->get('jwt_payload'),
        ]);
    }

    public function refresh(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $token = $this->jwt->issueToken($user);

        return response()->json([
            'status'       => 'success',
            'token_type'   => 'Bearer',
            'expires_in'   => $this->jwt->getTtl(),
            'access_token' => $token,
            'user'         => $user,
        ]);
    }
}
