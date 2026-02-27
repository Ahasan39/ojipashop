<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    function __construct()
    {
        $this->middleware("auth.jwt", [
            "except" => [
                "paymentMethods",
            ],
        ]);
    }

    public function facebookFeed(){
        $products = Product::select(
            'id',
            'slug',
            'name',
            'description',
            'stock',
            'new_price',
            'image',
            'brand_id'
        )
            ->where('status', 1)
            ->limit(20)
            ->get();

        $products = $products->map(fn($p) => [
            'id' => (string) $p->id,
            'title' => $p->name, // name → title
            'description' => strip_tags($p->description),
            'availability' => $p->stock , // stock → quantity
            'condition' => 'new',
            'price' => $p->new_price , // new_price → price
            'image_link' => asset($p->image),
            'brand' => 'Your Brand'
            'url' => ''
        ]);

        return response()->view('frontEnd.product-catalog.facebook-feed', compact('products'))
            ->header('Content-Type', 'text/xml');


    }
}
