<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Models\Category;
use Illuminate\Http\Request;

class AdController extends Controller
{
    public function index()
    {
        $ads = Ad::with('user', 'category')
                 ->orderBy('id')
                 ->paginate(10);

        return view('admin.ads.index', compact('ads'));
    }

    public function edit(Ad $ad)
    {
        $categories = Category::all();
        return view('admin.ads.edit', compact('ad', 'categories'));
    }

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

        if ($request->hasFile('images')) {

            $request->validate([
                'images.*' => 'image|mimes:jpg,jpeg,png|max:4096'
            ]);

            foreach ($request->file('images') as $image) {
                $path = $image->store('ads', 'public');
                $ad->images()->create(['path' => $path]);
            }
        }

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
        $ad->load('images', 'user'); 

        return view('admin.ads.show', compact('ad'));
    }

    public function create()
{
    $categories = \App\Models\Category::all();
    $users = \App\Models\User::all(); 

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
        'user_id' => 'required|exists:users,id', 
        'images.*' => 'image|max:4096',
    ]);


    $ad = \App\Models\Ad::create($validated);


    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $img) {
            $path = $img->store('ads', 'public');
            $ad->images()->create(['path' => $path]);
        }
    }

    return redirect()->route('admin.ads.index')->with('success', 'Oglas uspešno kreiran!');
}
}
