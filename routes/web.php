<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\CompositionController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\OrderLeadController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\SasPayWebhookController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\UsageController;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Pages publiques
|--------------------------------------------------------------------------
*/

Route::get('/', HomeController::class)->name('home');

Route::get('/produits', [ProductController::class, 'index'])->name('products.index');
Route::get('/produits/{product:slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('/composition', CompositionController::class)->name('composition');
Route::get('/utilisation', UsageController::class)->name('usage');
Route::get('/a-propos', AboutController::class)->name('about');
Route::get('/faq', FaqController::class)->name('faq');

Route::get('/recettes', [RecipeController::class, 'index'])->name('recipes.index');
Route::get('/recettes/{recipe:slug}', [RecipeController::class, 'show'])->name('recipes.show');

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

/*
|--------------------------------------------------------------------------
| Commandes (demandes de contact, jamais confirmées automatiquement)
|--------------------------------------------------------------------------
*/

Route::post('/commandes', [OrderLeadController::class, 'store'])
    ->middleware('throttle:orders')
    ->name('orders.store');

Route::get('/commandes/recue', [OrderLeadController::class, 'received'])->name('orders.received');

/*
|--------------------------------------------------------------------------
| Paiement en ligne (SasPay) — page de retour, relance et webhook
|--------------------------------------------------------------------------
| La page de retour ne prouve jamais le paiement : le statut réel est
| revérifié auprès de l'API SasPay. Le webhook est authentifié par signature
| HMAC (X-Webhook-Signature / X-Webhook-Timestamp), jamais par session.
*/

Route::get('/paiement/retour/{reference}', [PaymentController::class, 'return'])->name('payments.return');

Route::post('/paiement/{reference}/relancer', [PaymentController::class, 'retry'])
    ->middleware('throttle:payments')
    ->name('payments.retry');

Route::post('/webhooks/saspay', SasPayWebhookController::class)
    ->withoutMiddleware([PreventRequestForgery::class])
    ->middleware('throttle:webhooks')
    ->name('webhooks.saspay');

/*
|--------------------------------------------------------------------------
| Pages légales et éditoriales gérées en administration
|--------------------------------------------------------------------------
*/

Route::get('/mentions-legales', [LegalController::class, 'mentions'])->name('legal.mentions');
Route::get('/politique-confidentialite', [LegalController::class, 'privacy'])->name('legal.privacy');
Route::get('/conditions-generales-vente', [LegalController::class, 'terms'])->name('legal.terms');

Route::get('/pages/{page:slug}', PageController::class)->name('pages.show');

/*
|--------------------------------------------------------------------------
| Référencement
|--------------------------------------------------------------------------
*/

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
