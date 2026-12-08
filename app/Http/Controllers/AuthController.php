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
            'email' => 'required|email:rfc,dns|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Alamat email tidak valid atau domain email tidak aktif.',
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

        // Kirim email ucapan terima kasih ke Gmail pendaftar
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
            // Abaikan jika SMTP sedang gangguan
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
            'email' => ['required', 'email:rfc,dns', 'exists:users,email'],
        ], [
            'email.email' => 'Format email tidak valid atau domain email tidak aktif.',
            'email.exists' => 'Email tersebut tidak terdaftar di sistem PawHome.',
        ]);

        $user = User::where('email', $request->email)->first();
        $token = Password::createToken($user);
        $resetUrl = route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]);

        try {
            $htmlContent = "
                <div style='font-family: Arial, sans-serif; max-width: 520px; margin: auto; padding: 24px; border: 1px solid #e7e5e4; border-radius: 16px; background-color: #ffffff;'>
                    <h2 style='color: #d97706; margin-bottom: 8px;'>PawHome Animal Shelter</h2>
                    <h3 style='color: #1c1917; margin-top: 0;'>Verifikasi Reset Kata Sandi</h3>
                    <p style='color: #57534e; font-size: 14px;'>Halo <strong>{$user->name}</strong>,</p>
                    <p style='color: #57534e; font-size: 14px; line-height: 1.6;'>
                        Kami menerima permintaan untuk mengatur ulang kata sandi akun PawHome Anda. Klik tombol verifikasi di bawah ini untuk membuat kata sandi baru:
                    </p>
                    <div style='margin: 24px 0; text-align: center;'>
                        <a href='{$resetUrl}' style='background-color: #d97706; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 10px; font-weight: bold; font-size: 14px; display: inline-block;'>
                            Reset Password Sekarang
                        </a>
                    </div>
                    <p style='color: #78716c; font-size: 12px; line-height: 1.5;'>
                        Jika tombol tidak dapat diklik, salin dan buka tautan berikut di browser Anda:<br>
                        <a href='{$resetUrl}' style='color: #d97706; word-break: break-all;'>{$resetUrl}</a>
                    </p>
                    <hr style='border: none; border-top: 1px solid #f5f5f4; margin: 20px 0;'>
                    <p style='color: #a8a29e; font-size: 11px;'>Abaikan email ini jika Anda tidak merasa melakukan permintaan reset kata sandi.</p>
                </div>
            ";

            Mail::html($htmlContent, function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Verifikasi Reset Sandi Akun PawHome');
            });

            return back()->with('success', 'Tautan verifikasi reset sandi telah dikirim ke email ' . $user->email . '. Silakan periksa Kotak Masuk atau folder Spam Anda!');
        } catch (\Throwable $e) {
            return back()->withErrors([
                'email' => 'Gagal mengirim email verifikasi: ' . $e->getMessage(),
            ]);
        }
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
