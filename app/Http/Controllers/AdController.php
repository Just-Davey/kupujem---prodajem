<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use App\Models\AdImage;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;



class AdController extends Controller
{
    public function create()
    {
        $categories = Category::all(); 
        return view('ads.create', compact('categories'));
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
        'images.*' => 'image|mimes:jpg,jpeg,png|max:2048', 
    ]);

    $validated['user_id'] = Auth::id();

    $ad = Ad::create($validated);

    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {

            $path = $image->store('ads', 'public');


            AdImage::create([
                'ad_id' => $ad->id,
                'path'  => $path,
            ]);
        }
    }

    return redirect()->route('profile.show')->with('success', 'Oglas uspešno dodat!');
}

public function show(Ad $ad)
{
    $ad->load('images', 'user', 'category');

    $similarAds = Ad::where('category_id', $ad->category_id)
                ->where('id', '!=', $ad->id)
                ->with('images')
                ->latest()
                ->take(3)
                ->get();

    return view('ads.show', compact('ad', 'similarAds'));
}

public function edit(Ad $ad)
{
    $this->authorizeAction($ad);

    $categories = Category::all();

    return view('ads.edit', compact('ad', 'categories'));
}

public function update(Request $request, Ad $ad)
{
    $this->authorizeAction($ad);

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

            if ($image && $image->isValid()) {

                $path = $image->store('ads', 'public');

                AdImage::create([
                    'ad_id' => $ad->id,
                    'path'  => $path,
                ]);
            }
        }
    }

    return redirect()
        ->route('profile.show')
        ->with('success', 'Oglas je uspešno izmenjen!');
}

public function uploadImages(Request $request, Ad $ad)
{
    $this->authorizeAction($ad);

    $request->validate([
        'images.*' => 'required|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    foreach ($request->file('images') as $image) {
        $path = $image->store('ads', 'public');

        AdImage::create([
            'ad_id' => $ad->id,
            'path' => $path,
        ]);
    }

    return back()->with('success', 'Slike uspešno dodate!');
}

public function destroy(Ad $ad)
{
    $this->authorizeAction($ad);

    $ad->delete();

    return redirect()->route('profile.show')->with('success', 'Oglas je obrisan.');
}

private function authorizeAction(Ad $ad)
{
    $user = Auth::user();

    if (!$user) {
        abort(403, 'Morate biti ulogovani.');
    }

    if ($user->id !== $ad->user_id && $user->role !== 'admin') {
        abort(403, 'Nemate dozvolu za ovu akciju.');
    }

    logger()->info('Prošao authorizeAction i stigao do update-a');
}

        public function index(Request $request)
        {
            $sort = $request->input('sort');
            $condition = $request->input('condition');
            $minPrice = $request->input('min_price');
            $maxPrice = $request->input('max_price');

            $dynamicMin = Ad::min('price');
            $dynamicMax = Ad::max('price'); 


            $adsQuery = Ad::with('images');


            if ($minPrice !== null) {
                $adsQuery->where('price', '>=', $minPrice);
            }

            if ($maxPrice !== null) {
                $adsQuery->where('price', '<=', $maxPrice);
            }

            if ($condition && $condition !== 'all') {
                $adsQuery->where('condition', $condition);
            }

            switch ($sort) {
                case 'oldest':
                    $adsQuery->orderBy('created_at', 'asc');
                    break;

                case 'price_asc':
                    $adsQuery->orderBy('price', 'asc');
                    break;

                case 'price_desc':
                    $adsQuery->orderBy('price', 'desc');
                    break;

                case 'az':
                    $adsQuery->orderBy('title', 'asc');
                    break;

                case 'za':
                    $adsQuery->orderBy('title', 'desc');
                    break;

                default:
                    $adsQuery->orderBy('created_at', 'desc');
            }

            $ads = $adsQuery->paginate(12)->withQueryString();

            $sidebarCategories = \App\Models\Category::whereNull('parent_id')->get();

            return view('home', [
                'ads' => $ads,
                'sidebarCategories' => $sidebarCategories,
                'sort' => $sort,
                'condition' => $condition,
                'minPrice' => $minPrice,
                'maxPrice' => $maxPrice,
                'dynamicMin' => $dynamicMin,
                'dynamicMax' => $dynamicMax,
            ]);
        }
    
        public function search(Request $request)
        {
            $q = $request->input('q');

            if (!$q) {
                return redirect()->back()->with('error', 'Unesite tekst za pretragu.');
            }

            $ads = Ad::query()
                ->where('title', 'LIKE', "%$q%")
                ->orWhere('description', 'LIKE', "%$q%")
                ->orWhere('price', 'LIKE', "%$q%")
                ->orWhere('location', 'LIKE', "%$q%")
                ->orWhereHas('category', function ($query) use ($q) {
                    $query->where('name', 'LIKE', "%$q%");
                })
                ->with('images')
                ->paginate(12);

            return view('ads.search-results', compact('ads', 'q'));
        }

        public function searchResults(Request $request)
{
    $q = $request->input('q');

    if (!$q) {
        return redirect()->back()->with('error', 'Unesite tekst za pretragu.');
    }

    $sidebarCategories = \App\Models\Category::whereNull('parent_id')->get();

    $ads = Ad::where(function ($query) use ($q) {
            $query->where('title', 'LIKE', "%$q%")
                  ->orWhere('description', 'LIKE', "%$q%")
                  ->orWhere('location', 'LIKE', "%$q%");
        })
        ->with('images')
        ->paginate(12);

    return view('ads.search-results', compact('ads', 'q', 'sidebarCategories'));
}

public function deleteImage(AdImage $image)
{
    // provera autorizacije
    if (auth()->id() !== $image->ad->user_id && auth()->user()->role !== 'admin') {
        abort(403);
    }

    // obriši fajl iz storage-a
    Storage::disk('public')->delete($image->path);

    // obriši iz baze
    $image->delete();

    return back()->with('success', 'Slika je obrisana.');
}
}
