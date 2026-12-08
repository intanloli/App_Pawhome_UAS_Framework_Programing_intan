<?php

namespace App\Http\Controllers;

use App\Models\Adoption;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdoptionController extends Controller
{
    // Halaman riwayat & statistik pengajuan milik User yang sedang login
    public function myAdoptions(Request $request)
    {
        $userId = Auth::id();

        $stats = [
            'total' => Adoption::where('user_id', $userId)->count(),
            'pending' => Adoption::where('user_id', $userId)->where('status', 'Menunggu Verifikasi')->count(),
            'approved' => Adoption::where('user_id', $userId)->where('status', 'Disetujui')->count(),
        ];

        $query = Adoption::with('pet.category')->where('user_id', $userId)->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $adoptions = $query->get();

        return view('adoptions.my', compact('adoptions', 'stats'));
    }

    // Simpan pengajuan adopsi baru dari User
    public function store(Request $request, Pet $pet)
    {
        if ($pet->status !== 'Tersedia') {
            return back()->with('error', 'Maaf, hewan ini sudah diadopsi.');
        }

        $alreadyApplied = Adoption::where('user_id', Auth::id())
            ->where('pet_id', $pet->id)
            ->where('status', 'Menunggu Verifikasi')
            ->exists();

        if ($alreadyApplied) {
            return back()->with('error', 'Anda sudah mengajukan adopsi untuk hewan ini dan sedang menunggu verifikasi.');
        }

        $request->validate([
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'reason' => 'required|string|max:1000',
        ]);

        // Buat kode pengajuan unik berdasarkan ID tertinggi agar tidak bentrok
        $nextNumber = (Adoption::max('id') ?? 0) + 1;
        do {
            $code = 'ADP-' . date('Y') . '-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (Adoption::where('adoption_code', $code)->exists());

        Adoption::create([
            'adoption_code' => $code,
            'user_id' => Auth::id(),
            'pet_id' => $pet->id,
            'phone' => $request->phone,
            'address' => $request->address,
            'reason' => $request->reason,
            'status' => 'Menunggu Verifikasi',
        ]);

        return redirect()->route('adoptions.my')
            ->with('success', "Pengajuan adopsi berhasil dikirim! Kode pengajuan Anda: {$code}");
    }

    // Halaman daftar semua pengajuan untuk Admin Shelter
    public function adminIndex()
    {
        $adoptions = Adoption::with(['user', 'pet.category'])->latest()->get();
        return view('admin.adoptions.index', compact('adoptions'));
    }

    // Proses Setujui / Tolak oleh Admin
    public function updateStatus(Request $request, Adoption $adoption)
    {
        $request->validate([
            'status' => 'required|in:Disetujui,Ditolak',
            'admin_note' => 'nullable|string|max:500',
        ]);

        $adoption->update([
            'status' => $request->status,
            'admin_note' => $request->admin_note,
        ]);

        if ($request->status === 'Disetujui') {
            $adoption->pet->update(['status' => 'Sudah Diadopsi']);
        }

        return back()->with('success', 'Status pengajuan adopsi berhasil diperbarui.');
    }

    // Pembatalan pengajuan adopsi oleh User (jika masih Menunggu Verifikasi)
    public function destroy(Adoption $adoption)
    {
        if ($adoption->user_id !== Auth::id() || $adoption->status !== 'Menunggu Verifikasi') {
            return back()->with('error', 'Pengajuan ini tidak dapat dibatalkan.');
        }

        $adoption->delete();

        return back()->with('success', 'Pengajuan adopsi berhasil dibatalkan.');
    }

    // Cetak surat bukti persetujuan adopsi
    public function receipt(Adoption $adoption)
    {
        if ($adoption->user_id !== Auth::id() || $adoption->status !== 'Disetujui') {
            abort(403, 'Bukti adopsi hanya tersedia untuk pengajuan yang telah disetujui.');
        }

        $adoption->load(['user', 'pet.category']);
        return view('adoptions.receipt', compact('adoption'));
    }
}
