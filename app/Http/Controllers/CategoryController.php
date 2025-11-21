<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Ad;

class CategoryController extends Controller
{
    public function show(Request $request, Category $category)
{
    $categoryIds = $this->getAllCategoryIds($category);

    // FILTRI
    $sort = $request->input('sort');
    $condition = $request->input('condition');
    $minPrice = $request->input('min_price');
    $maxPrice = $request->input('max_price');
    $onlyParent = $request->boolean('only_parent');

    if ($onlyParent) {
        // Samo ova kategorija
        $categoryIds = [$category->id];
    }

    $adsQuery = Ad::with('images')->whereIn('category_id', $categoryIds);

    // CENA
    if ($minPrice !== null) {
        $adsQuery->where('price', '>=', $minPrice);
    }

    if ($maxPrice !== null) {
        $adsQuery->where('price', '<=', $maxPrice);
    }

    // STANJE
    if ($condition && $condition !== 'all') {
        $adsQuery->where('condition', $condition);
    }

    // SORTIRANJE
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

        default: // newest
            $adsQuery->orderBy('created_at', 'desc');
    }

    // PAGINACIJA
    $ads = $adsQuery->paginate(12)->withQueryString();

    return view('categories.show', [
        'category' => $category,
        'ads' => $ads,
        'sort' => $sort,
        'condition' => $condition,
        'minPrice' => $minPrice,
        'maxPrice' => $maxPrice,
        'onlyParent' => $onlyParent,
    ]);
}

    private function getAllCategoryIds(Category $category)
    {
        $ids = [$category->id];

        foreach ($category->children as $child) {
            $ids = array_merge($ids, $this->getAllCategoryIds($child));
        }

        return $ids;
    }

    public function search(Request $request, Category $category)
    {
        $q = $request->input('q');

        if (!$q) {
            return redirect()->back()->with('error', 'Unesite tekst za pretragu.');
        }

        // Uzimamo sve child kategorije (rekurzivno)
        $categoryIds = $this->getAllCategoryIds($category);

        $ads = Ad::whereIn('category_id', $categoryIds)
            ->where(function ($query) use ($q) {
                $query->where('title', 'LIKE', "%$q%")
                    ->orWhere('description', 'LIKE', "%$q%")
                    ->orWhere('price', 'LIKE', "%$q%")
                    ->orWhere('location', 'LIKE', "%$q%");
            })
            ->with('images')
            ->paginate(12);

        return view('categories.search-results', compact('ads', 'q', 'category'));
    }
}
