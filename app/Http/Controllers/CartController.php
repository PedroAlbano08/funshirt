<?php

namespace App\Http\Controllers;

use App\Models\Color;
use App\Models\Price;
use App\Models\TshirtImage;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        return view('cart.index', compact('cart'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'tshirt_image_id' => ['required', 'exists:tshirt_images,id'],
            'color_code' => ['required', 'exists:colors,code'],
            'size' => ['required', 'in:XS,S,M,L,XL'],
            'qty' => ['required', 'integer', 'min:1'],
        ]);

        $image = TshirtImage::findOrFail($request->tshirt_image_id);
        $color = Color::findOrFail($request->color_code);
        $price = Price::firstOrFail();

        $qty = (int) $request->qty;

        if ($image->customer_id === null) {
            $unitPrice = $qty >= $price->qty_discount
                ? $price->unit_price_catalog_discount
                : $price->unit_price_catalog;
        } else {
            $unitPrice = $qty >= $price->qty_discount
                ? $price->unit_price_own_discount
                : $price->unit_price_own;
        }

        $key = $image->id . '_' . $color->code . '_' . $request->size;

        $cart = session()->get('cart', []);

        if (isset($cart[$key])) {
            $cart[$key]['qty'] += $qty;
            $cart[$key]['sub_total'] = $cart[$key]['qty'] * $cart[$key]['unit_price'];
        } else {
            $cart[$key] = [
                'tshirt_image_id' => $image->id,
                'image_name' => $image->name,
                'image_url' => $image->image_url,
                'color_code' => $color->code,
                'color_name' => $color->name,
                'size' => $request->size,
                'qty' => $qty,
                'unit_price' => $unitPrice,
                'sub_total' => $qty * $unitPrice,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'T-shirt adicionada ao carrinho.');
    }

    public function update(Request $request, string $key)
    {
        $request->validate([
            'qty' => ['required', 'integer', 'min:0'],
        ]);

        $cart = session()->get('cart', []);

        if (! isset($cart[$key])) {
            return redirect()->route('cart.index');
        }

        if ((int) $request->qty === 0) {
            unset($cart[$key]);
        } else {
            $cart[$key]['qty'] = (int) $request->qty;
            $cart[$key]['sub_total'] = $cart[$key]['qty'] * $cart[$key]['unit_price'];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Carrinho atualizado.');
    }

    public function remove(string $key)
    {
        $cart = session()->get('cart', []);

        unset($cart[$key]);

        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Item removido do carrinho.');
    }

    public function clear()
    {
        session()->forget('cart');

        return redirect()->route('cart.index')
            ->with('success', 'Carrinho limpo.');
    }
}