<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Pet;
use App\Models\Adoption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PetController extends Controller
{
    public function index(Request $request)
    {
        $categoriesList = Category::orderBy('name')->get();

        $groupedCategories = Category::with(['pets' => function ($query) use ($request) {
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            if ($request->filled('search')) {
                $query->where(function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search . '%')
                        ->orWhere('breed', 'like', '%' . $request->search . '%');
                });
            }
            $query->latest();
        }])
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('slug', $request->category);
            })
            ->orderBy('name')
            ->get();

        $stats = [
            'available' => Pet::where('status', 'Tersedia')->count(),
            'adopted'   => Pet::where('status', 'Sudah Diadopsi')->count(),
            'pending'   => Adoption::whereIn('status', ['Menunggu Verifikasi', 'Pending'])->count(),
        ];

        return view('admin.pets.index', compact('groupedCategories', 'categoriesList', 'stats'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.pets.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'name'           => 'required|string|max:100',
            'breed'          => 'required|string|max:100',
            'age'            => 'required|string|max:50',
            'gender'         => 'required|in:Jantan,Betina',
            'vaccine_status' => 'required|string|max:150',
            'description'    => 'required|string',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'adoption_fee'   => 'nullable|integer|min:0',
            'location'       => 'nullable|string|max:100',
            'health_info'    => 'nullable|string|max:150',
            'whatsapp'       => 'nullable|string|max:20',
        ]);

        $data['slug'] = Str::slug($request->name) . '-' . rand(100, 999);
        $data['is_featured'] = $request->has('is_featured');
        $data['adoption_fee'] = $request->adoption_fee ?? 0;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('pets', 'public');
        }

        Pet::create($data);

        return redirect()->route('admin.pets.index')->with('success', 'Profil hewan berhasil ditambahkan.');
    }

    public function edit(Pet $pet)
    {
        $categories = Category::all();
        return view('admin.pets.edit', compact('pet', 'categories'));
    }

    public function update(Request $request, Pet $pet)
    {
        $data = $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'name'           => 'required|string|max:100',
            'breed'          => 'required|string|max:100',
            'age'            => 'required|string|max:50',
            'gender'         => 'required|in:Jantan,Betina',
            'vaccine_status' => 'required|string|max:150',
            'description'    => 'required|string',
            'status'         => 'required|in:Tersedia,Sudah Diadopsi',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'adoption_fee'   => 'nullable|integer|min:0',
            'location'       => 'nullable|string|max:100',
            'health_info'    => 'nullable|string|max:150',
            'whatsapp'       => 'nullable|string|max:20',
        ]);

        $data['is_featured'] = $request->has('is_featured');
        $data['adoption_fee'] = $request->adoption_fee ?? 0;

        if ($request->hasFile('image')) {
            if ($pet->image) {
                Storage::disk('public')->delete($pet->image);
            }
            $data['image'] = $request->file('image')->store('pets', 'public');
        }

        $pet->update($data);

        return redirect()->route('admin.pets.index')->with('success', 'Profil hewan berhasil diperbarui.');
    }

    public function destroy(Pet $pet)
    {
        if ($pet->image) {
            Storage::disk('public')->delete($pet->image);
        }
        $pet->delete();

        return back()->with('success', 'Data hewan berhasil dihapus.');
    }
}
