<?php

namespace App\Http\Controllers;

use App\Models\Adoption;
use App\Models\AdoptionUpdate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdoptionUpdateController extends Controller
{
    public function create(Adoption $adoption)
    {
        if ($adoption->user_id !== Auth::id() || $adoption->status !== 'Disetujui') {
            abort(403, 'Kabar pasca-adopsi hanya bisa dikirim untuk adopsi yang sudah disetujui.');
        }

        $adoption->load(['pet.category', 'updates']);
        return view('adoptions.update_form', compact('adoption'));
    }

    public function store(Request $request, Adoption $adoption)
    {
        if ($adoption->user_id !== Auth::id() || $adoption->status !== 'Disetujui') {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:120',
            'story' => 'required|string|max:1500',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('updates', 'public');
        }

        AdoptionUpdate::create([
            'adoption_id' => $adoption->id,
            'user_id' => Auth::id(),
            'pet_id' => $adoption->pet_id,
            'title' => $request->title,
            'story' => $request->story,
            'photo' => $photoPath,
        ]);

        return back()->with('success', 'Kabar perkembangan hewan berhasil dipublikasikan!');
    }
}
