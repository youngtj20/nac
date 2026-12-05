<?php

use App\Http\Controllers\AddressLookupController;
use App\Http\Controllers\Admin\AddressCodeController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FocusAreaController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\NavigationController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\StateController as AdminStateController;
use App\Http\Controllers\Admin\SubscriberController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CouncilMemberController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LeadershipController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProgrammeController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\StateController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/category/{category:slug}', [NewsController::class, 'category'])->name('news.category');
Route::get('/news/{post:slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('/programmes', [ProgrammeController::class, 'index'])->name('programmes.index');
Route::get('/programmes/{programme:slug}', [ProgrammeController::class, 'show'])->name('programmes.show');

Route::get('/states', [StateController::class, 'index'])->name('states.index');
Route::get('/states/{state:slug}', [StateController::class, 'show'])->name('states.show');

Route::get('/resources/publications', [PublicationController::class, 'index'])->name('publications.index');
Route::get('/resources/publications/{publication:slug}/download', [PublicationController::class, 'download'])->name('publications.download');
Route::get('/resources/faqs', [FaqController::class, 'index'])->name('faqs.index');
Route::get('/media/gallery', [GalleryController::class, 'index'])->name('gallery.index');

Route::get('/about/leadership', [LeadershipController::class, 'index'])->name('leadership.index');
Route::get('/about/council-members', [CouncilMemberController::class, 'index'])->name('council-members.index');

Route::get('/address-lookup', [AddressLookupController::class, 'index'])->name('address.lookup');

Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store')->middleware('throttle:8,1');

Route::get('/search', [SearchController::class, 'index'])->name('search.index');
Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter.store')->middleware('throttle:10,1');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

/*
|--------------------------------------------------------------------------
| Administration
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.store')->middleware('throttle:8,1');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('content', [ContentController::class, 'edit'])->name('content.edit');
        Route::put('content', [ContentController::class, 'update'])->name('content.update');

        Route::get('navigation', [NavigationController::class, 'index'])->name('navigation.index');
        Route::put('navigation/spacing', [NavigationController::class, 'updateSpacing'])->name('navigation.spacing');
        Route::get('navigation/create', [NavigationController::class, 'create'])->name('navigation.create');
        Route::post('navigation', [NavigationController::class, 'store'])->name('navigation.store');
        Route::get('navigation/{navigation}/edit', [NavigationController::class, 'edit'])->name('navigation.edit');
        Route::put('navigation/{navigation}', [NavigationController::class, 'update'])->name('navigation.update');
        Route::delete('navigation/{navigation}', [NavigationController::class, 'destroy'])->name('navigation.destroy');

        Route::resource('posts', PostController::class)->except('show');
        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('pages', App\Http\Controllers\Admin\PageController::class)->except('show');
        Route::resource('programmes', App\Http\Controllers\Admin\ProgrammeController::class)->except('show');
        Route::resource('focus-areas', FocusAreaController::class)->except('show');
        Route::resource('sliders', SliderController::class)->except('show');
        Route::resource('states', AdminStateController::class)->except('show');
        Route::put('team/card-size', [TeamMemberController::class, 'updateCardSize'])->name('team.card-size');
        Route::resource('team', TeamMemberController::class)->except('show');
        Route::resource('publications', App\Http\Controllers\Admin\PublicationController::class)->except('show');
        Route::resource('gallery', App\Http\Controllers\Admin\GalleryController::class)->except('show');
        Route::resource('partners', PartnerController::class)->except('show');
        Route::resource('faqs', App\Http\Controllers\Admin\FaqController::class)->except('show');
        Route::resource('address-codes', AddressCodeController::class)->except('show');
        Route::resource('users', UserController::class)->except('show');

        Route::get('messages', [MessageController::class, 'index'])->name('messages.index');
        Route::get('messages/{message}', [MessageController::class, 'show'])->name('messages.show');
        Route::post('messages/{message}/read', [MessageController::class, 'markRead'])->name('messages.read');
        Route::delete('messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');

        Route::get('subscribers', [SubscriberController::class, 'index'])->name('subscribers.index');
        Route::delete('subscribers/{subscriber}', [SubscriberController::class, 'destroy'])->name('subscribers.destroy');

        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

        Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    });
});

Route::get('/{slug}', [PageController::class, 'show'])->name('page.show');
