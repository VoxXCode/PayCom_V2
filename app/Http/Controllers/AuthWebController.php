<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\JwtService;
use App\Services\StorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthWebController extends Controller
{
    public function __construct(
        private readonly JwtService $jwt,
        private readonly StorageService $storage,
    ) {
    }

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('profile');
        }

        return view('auth.login', [
            'pageTitle' => 'Masuk Akun (JWT Auth) - PayCom BLD',
            'activeNav' => 'auth',
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->withInput($request->only('email'))
                ->with('flash', ['type' => 'error', 'message' => 'Login gagal. Periksa email dan password Anda.']);
        }

        $request->session()->regenerate();
        /** @var User $user */
        $user = Auth::user();
        session(['jwt_token' => $this->jwt->issueToken($user)]);

        return redirect()
            ->route('profile')
            ->with('flash', ['type' => 'success', 'message' => 'Selamat datang kembali, ' . $user->name . '! Token JWT Anda siap digunakan.']);
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('profile');
        }

        return view('auth.register', [
            'pageTitle' => 'Daftar Akun Baru - PayCom BLD',
            'activeNav' => 'auth',
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'min:2', 'max:80'],
            'email'    => ['required', 'email', 'max:120', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'avatar'   => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.unique'       => 'Email ini sudah terdaftar.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'avatar.mimes'       => 'Foto profil harus berformat JPG, PNG, atau WEBP.',
            'avatar.max'         => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $this->storage->storeUploadedFile($request->file('avatar'), 'avatars');
        }

        $user = User::create([
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'password'    => Hash::make($validated['password']),
            'role'        => 'user',
            'avatar_path' => $avatarPath,
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        session(['jwt_token' => $this->jwt->issueToken($user)]);

        return redirect()
            ->route('profile')
            ->with('flash', ['type' => 'success', 'message' => 'Registrasi berhasil! Akun & token JWT aktif.']);
    }

    public function profile(): View|RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()
                ->route('login')
                ->with('flash', ['type' => 'error', 'message' => 'Silakan login terlebih dahulu untuk mengakses Profil & Token JWT.']);
        }

        /** @var User $user */
        $user = Auth::user();
        $token = session('jwt_token');
        if (!is_string($token) || $token === '') {
            $token = $this->jwt->issueToken($user);
            session(['jwt_token' => $token]);
        }

        return view('auth.profile', [
            'pageTitle'    => 'Profil, JWT Token & File Storage - PayCom BLD',
            'activeNav'    => 'auth',
            'user'         => $user,
            'jwtToken'     => $token,
            'storageFiles' => $this->storage->listFiles(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name'   => ['required', 'string', 'min:2', 'max:80'],
            'avatar' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'avatar.mimes'  => 'Avatar harus berformat JPG, PNG, atau WEBP.',
            'avatar.max'    => 'Ukuran avatar maksimal 2 MB.',
        ]);

        $updateData = ['name' => $validated['name']];

        if ($request->boolean('remove_avatar')) {
            $this->storage->delete($user->avatar_path);
            $updateData['avatar_path'] = null;
        }

        if ($request->hasFile('avatar')) {
            $this->storage->delete($user->avatar_path);
            $updateData['avatar_path'] = $this->storage->storeUploadedFile($request->file('avatar'), 'avatars');
        }

        $user->update($updateData);
        session(['jwt_token' => $this->jwt->issueToken($user->fresh())]);

        return redirect()
            ->route('profile')
            ->with('flash', ['type' => 'success', 'message' => 'Profil & File Storage avatar berhasil diperbarui.']);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('builder.index')
            ->with('flash', ['type' => 'success', 'message' => 'Anda telah keluar dari sesi aplikasi.']);
    }
}
