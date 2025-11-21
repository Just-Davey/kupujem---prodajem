<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Models\Category;
use Illuminate\Http\Request;

class AdController extends Controller
{
    // INDEX (lista svih oglasa)
    public function index()
    {
        $ads = Ad::with('user', 'category') // da vidimo ime korisnika + kategoriju
                 ->orderBy('id')
                 ->paginate(10);

        return view('admin.ads.index', compact('ads'));
    }

    // EDIT
    public function edit(Ad $ad)
    {
        $categories = Category::all(); // za dropdown u formi
        return view('admin.ads.edit', compact('ad', 'categories'));
    }

    // UPDATE
    public function update(Request $request, Ad $ad)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'price' => 'required|numeric',
            'condition' => 'required|in:novo,polovno',
            'location' => 'required',
            'phone' => 'required',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $ad->update($validated);

        return redirect()->route('admin.ads.index')
            ->with('success', 'Oglas uspešno izmenjen!');
    }

    // DELETE
    public function destroy(Ad $ad)
    {
        $ad->delete();

        return redirect()->route('admin.ads.index')
            ->with('success', 'Oglas obrisan.');
    }
    //SHOW
    public function show(Ad $ad)
    {
        $ad->load('images', 'user'); // eager loading

        return view('admin.ads.show', compact('ad'));
    }

    public function create()
{
    $categories = \App\Models\Category::all();
    $users = \App\Models\User::all(); // admin bira za kog korisnika dodaje oglas

    return view('admin.ads.create', compact('categories', 'users'));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|max:255',
        'description' => 'required',
        'price' => 'required|numeric',
        'condition' => 'required|in:novo,polovno',
        'location' => 'required',
        'phone' => 'required',
        'category_id' => 'nullable|exists:categories,id',
        'user_id' => 'required|exists:users,id',   // admin bira korisnika
        'images.*' => 'image|max:4096',
    ]);

    // Kreiranje oglasa
    $ad = \App\Models\Ad::create($validated);

    // Upload slika
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $img) {
            $path = $img->store('ads', 'public');
            $ad->images()->create(['path' => $path]);
        }
    }

    return redirect()->route('admin.ads.index')->with('success', 'Oglas uspešno kreiran!');
}
}
