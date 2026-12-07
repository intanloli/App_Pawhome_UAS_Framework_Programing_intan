<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Pet;
use App\Models\Adoption;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::withCount('pets')->get();
        $featuredPets = Pet::with('category')->where('is_featured', true)->where('status', 'Tersedia')->get();

        $query = Pet::with('category')->latest();

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('breed', 'like', '%' . $request->search . '%');
            });
        }

        $pets = $query->paginate(8)->withQueryString();

        $summary = [
            'available' => Pet::where('status', 'Tersedia')->count(),
            'adopted' => Pet::where('status', 'Sudah Diadopsi')->count(),
            'categories' => Category::count(),
        ];

        return view('home', compact('categories', 'featuredPets', 'pets', 'summary'));
    }

    public function show(Pet $pet)
    {
        $pet->increment('views_count');

        $relatedPets = Pet::with('category')
            ->where('category_id', $pet->category_id)
            ->where('id', '!=', $pet->id)
            ->latest()
            ->take(4)
            ->get();

        return view('pets.show', compact('pet', 'relatedPets'));
    }
}
