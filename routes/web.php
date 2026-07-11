<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AmenityController;
use App\Http\Controllers\PressMediaController;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\BasicController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SliderController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// ──────────────────────────────────────
//  Public / Frontend Routes
// ──────────────────────────────────────
Route::get('/', [FrontendController::class, 'index']);
Route::get('/about', [FrontendController::class, 'about'])->name('about');
Route::get('/projects', [FrontendController::class, 'projects']);
Route::get('/project/{slug}/{id}', [FrontendController::class, 'projectDetail'])->name('project.show');
Route::get('/stories', [FrontendController::class, 'stories'])->name('stories');
Route::get('/story-details/{id}', [FrontendController::class, 'storyDetails'])->name('story.details');
Route::get('/stories-category', [FrontendController::class, 'storyDetails'])->name('stories.category');
Route::get('/press-media', [FrontendController::class, 'pressMedia'])->name('press-media');
Route::get('/press-media-details/{id}', [FrontendController::class, 'pressMediaDetails'])->name('press-media-details');
Route::get('/press-media-category', [FrontendController::class, 'pressMediaCategory'])->name('press-media.category');
Route::get('/press-media/category/{category}', [FrontendController::class, 'pressMediaCategory'])->name('press-media.category.slug');
Route::get('/career', [FrontendController::class, 'career']);
Route::get('/contact', [FrontendController::class, 'contact']);
Route::post('/send-cv', [FrontendController::class, 'sendCv']);
// Route::post('/contact-send', [FrontendController::class, 'contactSend'])->name('contact.send');
Route::post('/contact-send', [FrontendController::class, 'sendMail'])->name('contact.send');

// Language Switcher
Route::get('/locale/{lang}', function ($lang) {
    session(['locale' => $lang]);
    return redirect()->back();
})->name('locale.switch');


Route::get('/migrate', function () {

    // Maintenance mode (optional but recommended)
    //Artisan::call('down');

    // Clear all cache
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    Artisan::call('optimize:clear');

    // Run migration
    //Artisan::call('migrate', [
    //    '--force' => true
    //]);

    // Re-cache আবার (optional)
    // Route cache is skipped because this file still contains closure routes.
    Artisan::call('config:cache');

    // Back to live
    //Artisan::call('up');

    return "Maintenance cache refresh completed.";
})->middleware('auth');

Auth::routes();

// ──────────────────────────────────────
//  Admin / Protected Routes
// ──────────────────────────────────────
Route::middleware(['auth'])->group(function () {

    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/dashboard', [BasicController::class, 'dashboard'])->name('dashboard');

    // ── About ──
    Route::resource('admin/about', AboutController::class);

    // ── Sliders ──
    // ⚠️ Static routes BEFORE resource to avoid {slider} wildcard conflict
    Route::post('admin/sliders/update-positions', [SliderController::class, 'updatePosition'])->name('sliders.updatePosition');
    Route::resource('admin/sliders', SliderController::class);
    Route::patch('admin/sliders/{slider}/toggle', [SliderController::class, 'toggle'])->name('sliders.toggle');

    // ── Stories ──
    Route::resource('admin/stories', StoryController::class)->except(['create', 'show']);

    Route::prefix('admin/stories/categories')->name('stories.categories.')->group(function () {
        Route::post('/store', [StoryController::class, 'storeCategory'])->name('store');
        Route::post('/{storyCategory}/update', [StoryController::class, 'updateCategory'])->name('update');
        Route::delete('/{storyCategory}', [StoryController::class, 'destroyCategory'])->name('destroy');
    });

    // ── Press & Media ──
    Route::prefix('admin/press-media/categories')->name('press-media.categories.')->group(function () {
        Route::post('/store', [PressMediaController::class, 'storeCategory'])->name('store');
        Route::put('/{pressMediaCategory}', [PressMediaController::class, 'updateCategory'])->name('update');
        Route::delete('/{pressMediaCategory}', [PressMediaController::class, 'destroyCategory'])->name('destroy');
    });

    Route::resource('admin/press-media', PressMediaController::class)
        ->except(['create', 'show'])
        ->parameters(['press-media' => 'pressMedia']);

    // ── Projects ──
    Route::resource('admin/projects', ProjectController::class);

    // ── Amenities ──
    Route::resource('admin/amenities', AmenityController::class)->except(['show']);

    // ── Gallery ──
    // ⚠️ Static routes BEFORE resource to avoid {gallery} wildcard conflict
    Route::post('admin/gallery/bulk-delete', [GalleryController::class, 'bulkDelete'])->name('gallery.bulk-delete');
    Route::post('admin/gallery/reorder', [GalleryController::class, 'reorder'])->name('gallery.reorder');
    Route::patch('admin/gallery/{gallery}/toggle', [GalleryController::class, 'toggle'])->name('gallery.toggle');
    Route::resource('admin/gallery', GalleryController::class)
        ->names('gallery')
        ->except(['create', 'edit', 'show']);

    // ── Theme Settings ──
    Route::get('admin/theme-settings', [\App\Http\Controllers\ThemeSettingController::class, 'index'])->name('theme-settings.index');
    Route::post('admin/theme-settings', [\App\Http\Controllers\ThemeSettingController::class, 'update'])->name('theme-settings.update');

    // ── Languages ──
    Route::resource('admin/languages', App\Http\Controllers\LanguageController::class)->except(['create', 'show', 'edit'])->names('languages');
    Route::patch('admin/languages/{language}/make-default', [App\Http\Controllers\LanguageController::class, 'makeDefault'])->name('languages.make_default');

    // ── Leads ──
    Route::resource('admin/leads', \App\Http\Controllers\LeadController::class)
        ->only(['index', 'show', 'update', 'destroy'])
        ->names('leads');

    // ── Pages ──
    Route::resource('admin/pages', \App\Http\Controllers\PageController::class)
        ->names('pages');
    
    // ── Page Builder ──
    Route::get('admin/pages/{page}/builder', [\App\Http\Controllers\Admin\PageBuilderController::class, 'index'])->name('pages.builder.index');
    Route::post('admin/pages/{page}/builder', [\App\Http\Controllers\Admin\PageBuilderController::class, 'storeBlock'])->name('pages.builder.store');
    Route::put('admin/pages/{page}/builder/{block}', [\App\Http\Controllers\Admin\PageBuilderController::class, 'updateBlock'])->name('pages.builder.update');
    Route::delete('admin/pages/{page}/builder/{block}', [\App\Http\Controllers\Admin\PageBuilderController::class, 'destroyBlock'])->name('pages.builder.destroy');
    Route::post('admin/pages/{page}/builder/reorder', [\App\Http\Controllers\Admin\PageBuilderController::class, 'updateOrder'])->name('pages.builder.reorder');

    // ── Settings ──
    Route::get('admin/settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('admin/settings', [\App\Http\Controllers\Admin\SettingController::class, 'store'])->name('settings.store');

    // ── Forms ──
    Route::resource('admin/forms', \App\Http\Controllers\Admin\FormController::class)
        ->names('forms')
        ->except(['create', 'show', 'edit']);

    // ── Media Library ──
    Route::resource('admin/media', \App\Http\Controllers\Admin\MediaController::class)
        ->names('media')
        ->except(['create', 'edit', 'show']);

    // ── Menus ──
    Route::get('admin/menus', [\App\Http\Controllers\Admin\MenuController::class, 'index'])->name('menus.index');
    Route::get('admin/menus/{menu}', [\App\Http\Controllers\Admin\MenuController::class, 'show'])->name('menus.show');
    Route::post('admin/menus/{menu}/items', [\App\Http\Controllers\Admin\MenuController::class, 'storeItem'])->name('menus.items.store');
    Route::delete('admin/menus/items/{item}', [\App\Http\Controllers\Admin\MenuController::class, 'destroyItem'])->name('menus.items.destroy');
    Route::post('admin/menus/{menu}/update-tree', [\App\Http\Controllers\Admin\MenuController::class, 'updateTree'])->name('menus.update_tree');
});

// SEO Routes
Route::get('/sitemap.xml', [App\Http\Controllers\SitemapController::class, 'sitemap']);
Route::get('/robots.txt', [App\Http\Controllers\SitemapController::class, 'robots']);

// Public CMS Route (Must be at the very bottom)
// We add a constraint to exclude reserved slugs
Route::post('/forms/{form}/submit', [\App\Http\Controllers\FormSubmissionController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('forms.submit');
Route::get('/{slug}', [App\Http\Controllers\FrontendController::class, 'page'])
    ->where('slug', '^(?!admin|login|logout|register|projects|contact|sitemap\.xml|robots\.txt|api|storage).*$')
    ->name('page');
