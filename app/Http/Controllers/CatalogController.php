<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Color;
use App\Models\Price;
use App\Models\TshirtImage;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        $images = TshirtImage::with('category')
            ->whereNull('customer_id') // só imagens públicas do catálogo
            ->when($request->name, function ($query, $name) {
                $query->where('name', 'like', "%{$name}%");
            })
            ->when($request->description, function ($query, $description) {
                $query->where('description', 'like', "%{$description}%");
            })
            ->when($request->category_id, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->orderBy('name')
            ->get();

        return view('catalog.index', compact('images', 'categories'));
    }

    public function show(TshirtImage $image)
{
    $colors = Color::orderBy('name')->get();
    $price = Price::firstOrFail();

    return view('catalog.show', compact('image', 'colors', 'price'));
}
}