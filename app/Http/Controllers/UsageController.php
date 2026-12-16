<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Product;
use Illuminate\View\View;

class UsageController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.usage', [
            'products' => Product::query()->published()->ordered()->get(),
            'faqs' => Faq::query()
                ->published()
                ->where('category', 'utilisation')
                ->ordered()
                ->get(),
        ]);
    }
}
