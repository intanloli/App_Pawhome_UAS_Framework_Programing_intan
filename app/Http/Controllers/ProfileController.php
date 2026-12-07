<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();

        $checks = [
            'name'           => !empty($user->name),
            'phone'          => !empty($user->phone),
            'nik'            => !empty($user->nik),
            'occupation'     => !empty($user->occupation),
            'housing_type'   => !empty($user->housing_type),
            'pet_experience' => !empty($user->pet_experience),
            'address'        => !empty($user->address),
            'ktp_image'      => !empty($user->ktp_image),
        ];

        $completed = count(array_filter($checks));
        $total     = count($checks);
        $score     = (int) round(($completed / $total) * 100);

        return view('profile.edit', compact('user', 'checks', 'score'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'phone'          => ['required', 'string', 'max:25'],
            'nik'            => ['required', 'string', 'max:20'],
            'occupation'     => ['required', 'string', 'max:100'],
            'housing_type'   => ['required', 'string', 'max:100'],
            'pet_experience' => ['required', 'string', 'max:100'],
            'address'        => ['required', 'string', 'max:500'],
            'avatar'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'ktp_image'      => [$user->ktp_image ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], [
            'nik.required'       => 'Username media sosial aktif wajib diisi untuk verifikasi keaslian akun.',
            'nik.max'            => 'Username media sosial maksimal 20 karakter (contoh: @username).',
            'ktp_image.required' => 'Foto area rumah / halaman / kandang wajib diunggah untuk verifikasi kelayakan tempat tinggal.',
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $validated['avatar'] = $request->file('avatar')->store('profiles', 'public');
        }

        if ($request->hasFile('ktp_image')) {
            if ($user->ktp_image) {
                Storage::disk('public')->delete($user->ktp_image);
            }
            $validated['ktp_image'] = $request->file('ktp_image')->store('housing', 'public');
        }

        $validated['is_verified_adopter'] = true;

        $user->update($validated);

        return back()->with('success', 'Profil, akun media sosial, dan foto kelayakan hunian berhasil diperbarui. Akun Anda kini berstatus Terverifikasi Asli!');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::min(6)],
        ], [
            'current_password.current_password' => 'Password lama tidak sesuai.',
            'password.confirmed'                => 'Konfirmasi password baru tidak cocok.',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password akun berhasil diperbarui.');
    }
}
