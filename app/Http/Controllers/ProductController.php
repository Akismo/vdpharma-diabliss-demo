<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Payments\PaymentManager;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::query()
            ->published()
            ->ordered()
            ->with(['images', 'primaryImage', 'nutritionFacts', 'ingredients'])
            ->get();

        return view('pages.products.index', compact('products'));
    }

    public function show(Request $request, Product $product, PaymentManager $payments): View
    {
        abort_unless($product->is_published, 404);

        $product->load(['images', 'primaryImage', 'nutritionFacts', 'ingredients']);

        $related = Product::query()
            ->published()
            ->whereKeyNot($product->getKey())
            ->ordered()
            ->with('primaryImage')
            ->get();

        $quantity = min(50, max(1, (int) $request->integer('quantity', 1)));
        $onlinePaymentAvailable = $payments->onlinePaymentAvailableFor($product);

        return view('pages.products.show', [
            'product' => $product,
            'related' => $related,
            'quantity' => $quantity,
            'onlinePaymentAvailable' => $onlinePaymentAvailable,
            'onlinePaymentTotal' => $onlinePaymentAvailable ? $payments->amountFor($product, $quantity) : null,
            'flowMedia' => config('vdpharma_media.products.'.$product->slug),
        ]);
    }
}
