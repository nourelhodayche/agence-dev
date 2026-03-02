<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController\HomeController;
use App\Http\Controllers\FrontendController\PageController;
use App\Http\Controllers\FrontendController\DemandeServiceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\PackController;
use App\Http\Controllers\Admin\ServicePackController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Frontend\ServicePageController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\Admin\ServiceRequestController;
use App\Http\Controllers\Admin\NewsletterController;





Route::get('/clear-cache', function () {
    Artisan::call('optimize:clear');
    return Artisan::output();
})->middleware('auth');


/**
 * Routes d'authentification
 */
// Routes de connexion
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Routes d'inscription
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Route de déconnexion
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/**
 * Routes administrateur
 */
Route::middleware(['auth', AdminMiddleware::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Routes pour les services
        Route::resource('services', ServiceController::class);

        // Routes pour les packs de services
        Route::resource('service-packs', ServicePackController::class);

        // Routes pour les demandes de service
        Route::resource('service-requests', ServiceRequestController::class);

        // Newsletter routes
        Route::get('/newsletter', [App\Http\Controllers\Admin\NewsletterController::class, 'index'])->name('newsletter.index');
        Route::put('/newsletter/{id}/unsubscribe', [App\Http\Controllers\Admin\NewsletterController::class, 'unsubscribe'])->name('newsletter.unsubscribe');
        Route::delete('/newsletter/{id}', [App\Http\Controllers\Admin\NewsletterController::class, 'destroy'])->name('newsletter.destroy');


        // Activer/Désactiver un abonné à la newsletter
        Route::put('/newsletter/{id}/toggle', [NewsletterController::class, 'toggleActive'])->name('newsletter.toggle');

        Route::post('/admin/newsletter/send-email', [App\Http\Controllers\Admin\NewsletterController::class, 'sendEmail'])->name('newsletter.sendEmail');
    });

/**
 * Routes Frontend
 */

// Pages d'index
Route::controller(HomeController::class)->group(function () {
    Route::get('/', 'indexOne')->name('home');
    Route::get('index-two', 'indexTwo')->name('indexTwo');
    Route::get('index-three', 'indexThree')->name('indexThree');
    Route::get('index-four', 'indexFour')->name('indexFour');
    Route::get('index-five', 'indexFive')->name('indexFive');
});

// Pages de services
Route::get('/service', [ServicePageController::class, 'webDevelopment'])->name('service');
Route::get('/serviceOne', [ServicePageController::class, 'googleAds'])->name('serviceOne');
Route::get('/serviceTwo', [ServicePageController::class, 'metaAds'])->name('serviceTwo');
Route::get('/serviceThree', [ServicePageController::class, 'communityManagement'])->name('serviceThree');
Route::get('/serviceFour', [ServicePageController::class, 'rebranding'])->name('serviceFour');
Route::get('service-details', [ServicePageController::class, 'maintenance'])->name('serviceDetails');

// Demande de service
Route::get('/demande-service', [DemandeServiceController::class, 'index'])->name('demande.service.index');
Route::post('/demande-service', [DemandeServiceController::class, 'store'])->name('demande.service');

// Autres pages
Route::controller(PageController::class)->group(function () {
    Route::get('about', 'about')->name('about');
    Route::get('pricing', 'pricing')->name('pricing');
    Route::get('pricing-package', 'pricingPackage')->name('pricingPackage');
    Route::get('blog', 'blog')->name('blog');
    Route::get('blog-grid', 'blogGrid')->name('blogGrid');
    Route::get('blog-list', 'blogList')->name('blogList');
    Route::get('blog-details', 'blogDetails')->name('blogDetails');
    Route::get('team', 'team')->name('team');
    Route::get('team-one', 'teamOne')->name('teamOne');
    Route::get('team-two', 'teamTwo')->name('teamTwo');
    Route::get('team-details', 'teamDetails')->name('teamDetails');
    Route::get('project', 'project')->name('project');
    Route::get('project-one', 'projectOne')->name('projectOne');
    Route::get('project-two', 'projectTwo')->name('projectTwo');
    Route::get('project-details', 'projectDetails')->name('projectDetails');
    Route::get('faq', 'faq')->name('faq');
    Route::get('contact', 'contact')->name('contact');
});

Route::post('/contact', [App\Http\Controllers\FrontendController\ContactController::class, 'store'])->name('contact.store');



// Routes admin pour la newsletter
/*Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/newsletter', [NewsletterController::class, 'index'])->name('admin.newsletter.index');
    Route::put('/admin/newsletter/{id}/unsubscribe', [NewsletterController::class, 'unsubscribe'])->name('admin.newsletter.unsubscribe');
});*/

// routes/web.php ou routes/admin.php
Route::post('/service', [ServiceRequestController::class, 'store'])->name('service.store');
Route::post('/serviceOne', [ServiceRequestController::class, 'store'])->name('serviceOne.store');
Route::post('/serviceTwo', [ServiceRequestController::class, 'store'])->name('serviceTwo.store');
Route::post('/serviceThree', [ServiceRequestController::class, 'store'])->name('serviceThree.store');
Route::post('/serviceFour', [ServiceRequestController::class, 'store'])->name('serviceFour.store');
Route::post('/serviceDetails', [ServiceRequestController::class, 'store'])->name('serviceDetails.store');


Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

Route::get('/newsletter/export', [NewsletterController::class, 'export'])->name('admin.newsletter.export');


Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

Route::get('/admin/statistics', [DashboardController::class, 'statistics'])->name('admin.statistics');

use App\Http\Controllers\FrontendController\BlogController;

Route::get('/blog-list', [PageController::class, 'blogList'])->name('blogList');
Route::get('/blog-Grid', [PageController::class, 'blogGrid'])->name('blogGrid');
