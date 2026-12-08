<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Spatie\Permission\Models\Role;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('home'))
                ->with('success', 'Berhasil login! Selamat datang kembali, ' . Auth::user()->name . '.');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar, silakan langsung login.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal harus 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok dengan password.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Berikan role 'user' secara otomatis
        $role = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);
        $user->assignRole($role);

        // Kirim email ucapan terima kasih ke Gmail pendaftar (jika SMTP aktif)
        try {
            $pesan = "Halo {$user->name},\n\n"
                . "Terima kasih telah mendaftar di PawHome — Pusat Adopsi Hewan Peliharaan!\n"
                . "Akun Anda sudah aktif dan siap digunakan untuk mengajukan adopsi sahabat baru.\n\n"
                . "Salam hangat,\nTim Shelter PawHome";

            Mail::raw($pesan, function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Selamat Datang di PawHome! Terima Kasih Sudah Mendaftar');
            });
        } catch (\Throwable $e) {
            // Abaikan jika SMTP tidak dikonfigurasi
        }

        return redirect()->route('login')
            ->with('success', 'Akun berhasil didaftarkan! Silakan login menggunakan akun yang baru Anda buat.')
            ->with('registered_email', $user->email);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Anda telah keluar dari akun.');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetToken(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ], [
            'email.email' => 'Format alamat email tidak valid.',
            'email.exists' => 'Email tersebut tidak terdaftar di sistem PawHome.',
        ]);

        $user = User::where('email', $request->email)->first();
        $token = Password::createToken($user);
        $resetUrl = route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]);

        return back()
            ->with('success', 'Email terdaftar ditemukan! Silakan klik tombol verifikasi di bawah untuk mengatur ulang sandi Anda.')
            ->with('reset_link', $resetUrl)
            ->with('target_email', $user->email);
    }

    public function showResetPassword(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email', 'exists:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.min' => 'Password baru minimal 6 karakter.',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!Password::tokenExists($user, $request->token)) {
            return back()->withErrors(['email' => 'Token reset sandi tidak valid atau sudah kedaluwarsa.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        Password::deleteToken($user);

        return redirect()->route('login')->with('success', 'Password berhasil diperbarui! Silakan login dengan password baru.');
    }
}
