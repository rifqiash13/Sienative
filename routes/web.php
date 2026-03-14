<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\ContactController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

// ==========================================
// PUBLIC ROUTES
// ==========================================

// SEO Routes
Route::get('/sitemap.xml', function () {
    $projects = \App\Models\Project::active()->orderBy('updated_at', 'desc')->get();

    $content = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
    $content .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

    // Homepage
    $content .= '  <url>' . PHP_EOL;
    $content .= '    <loc>' . url('/') . '</loc>' . PHP_EOL;
    $content .= '    <changefreq>weekly</changefreq>' . PHP_EOL;
    $content .= '    <priority>1.0</priority>' . PHP_EOL;
    $content .= '  </url>' . PHP_EOL;

    // Portfolio
    $content .= '  <url>' . PHP_EOL;
    $content .= '    <loc>' . route('portfolio') . '</loc>' . PHP_EOL;
    $content .= '    <changefreq>weekly</changefreq>' . PHP_EOL;
    $content .= '    <priority>0.8</priority>' . PHP_EOL;
    if ($projects->count() > 0) {
        $content .= '    <lastmod>' . $projects->first()->updated_at->toW3cString() . '</lastmod>' . PHP_EOL;
    }
    $content .= '  </url>' . PHP_EOL;

    $content .= '</urlset>';

    return response($content, 200)->header('Content-Type', 'application/xml');
})->name('sitemap');

Route::get('/robots.txt', function () {
    $content = "User-agent: *\n";
    $content .= "Allow: /\n";
    $content .= "Disallow: /admin/\n";
    $content .= "Disallow: /login\n";
    $content .= "\n";
    $content .= "Sitemap: " . url('/sitemap.xml') . "\n";

    return response($content, 200)->header('Content-Type', 'text/plain');
})->name('robots');
Route::get('/', function () {
    $services = \App\Models\Service::active()->orderBy('sort_order')->take(3)->get();
    $clients = \App\Models\Client::active()->orderBy('sort_order')->get();
    $testimonials = \App\Models\Testimonial::active()->orderBy('sort_order')->take(3)->get();
    $products = \App\Models\Product::active()->orderBy('sort_order')->take(3)->get();
    $faqs = \App\Models\Faq::active()->orderBy('sort_order')->take(5)->get();

    return view('welcome', compact('services', 'clients', 'testimonials', 'products', 'faqs'));
})->name('home');

Route::get('/layanan', function () {
    $services = \App\Models\Service::active()->orderBy('sort_order')->get();
    return view('services', compact('services'));
})->name('services');

Route::get('/produk', function () {
    $products = \App\Models\Product::active()->orderBy('sort_order')->get();
    return view('products', compact('products'));
})->name('products');

Route::get('/tentang-kami', function () {
    return view('about');
})->name('about');

Route::get('/kontak', function () {
    return view('contact');
})->name('contact');

Route::post('/kontak', [\App\Http\Controllers\HomeController::class, 'submitContact']);

// Testimonial Link Generator (Public)
Route::get('/testimoni/{token}', [\App\Http\Controllers\TestimonialInvitationController::class, 'show'])->name('testimonial.submit');
Route::post('/testimoni/{token}', [\App\Http\Controllers\TestimonialInvitationController::class, 'store'])->name('testimonial.submit.store');
Route::get('/testimoni/{token}/thankyou', [\App\Http\Controllers\TestimonialInvitationController::class, 'thankyou'])->name('testimonial.thankyou');

// Admin Routes
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/portfolio', function () {
    $query = \App\Models\Project::active()->orderBy('sort_order');

    if (request('category')) {
        $query->where('category', request('category'));
    }

    $projects = $query->paginate(12)->withQueryString();
    $categories = \App\Models\Project::active()->whereNotNull('category')->where('category', '!=', '')->distinct()->pluck('category');
    return view('portfolio', compact('projects', 'categories'));
})->name('portfolio');

Route::get('/tim', function () {
    $employees = \App\Models\Employee::active()->orderBy('sort_order')->get();
    return view('team', compact('employees'));
})->name('team');

Route::get('/blog', function () {
    $posts = \App\Models\Post::published()->orderBy('published_at', 'desc')->paginate(9);
    return view('blog.index', compact('posts'));
})->name('blog.index');

Route::get('/blog/{post:slug}', function (\App\Models\Post $post) {
    if (!$post->is_published) {
        abort(404);
    }
    // Get related posts
    $relatedPosts = \App\Models\Post::published()
        ->where('id', '!=', $post->id)
        ->when($post->category, function ($q) use ($post) {
            $q->where('category', $post->category);
        })
        ->orderBy('published_at', 'desc')
        ->limit(3)
        ->get();
        
    return view('blog.show', compact('post', 'relatedPosts'));
})->name('blog.show');

// ==========================================
// AUTH ROUTES
// ==========================================
Route::get('/admin/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/admin/login', [LoginController::class, 'login']);
Route::post('/admin/logout', [LoginController::class, 'logout'])->name('logout');

// ==========================================
// ADMIN ROUTES
// ==========================================
Route::prefix('admin')->name('admin.')->middleware(AdminMiddleware::class)->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Messages
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{message}', [MessageController::class, 'show'])->name('messages.show');
    Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
    Route::patch('/messages/{message}/read', [MessageController::class, 'markAsRead'])->name('messages.read');

    // Testimonials
    Route::get('/testimonials/generate', [TestimonialController::class, 'generateInvitation'])->name('testimonials.generate');
    Route::post('/testimonials/generate', [TestimonialController::class, 'storeInvitation'])->name('testimonials.generate.store');
    Route::get('/testimonials', [TestimonialController::class, 'index'])->name('testimonials.index');
    Route::get('/testimonials/create', [TestimonialController::class, 'create'])->name('testimonials.create');
    Route::post('/testimonials', [TestimonialController::class, 'store'])->name('testimonials.store');
    Route::get('/testimonials/{testimonial}/edit', [TestimonialController::class, 'edit'])->name('testimonials.edit');
    Route::put('/testimonials/{testimonial}', [TestimonialController::class, 'update'])->name('testimonials.update');
    Route::delete('/testimonials/{testimonial}', [TestimonialController::class, 'destroy'])->name('testimonials.destroy');
    Route::patch('/testimonials/{testimonial}/toggle', [TestimonialController::class, 'toggleActive'])->name('testimonials.toggle');

    // Posts (Blog)
    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
    Route::patch('/posts/{post}/toggle', [PostController::class, 'togglePublish'])->name('posts.toggle');

    // Clients
    Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
    Route::get('/clients/create', [ClientController::class, 'create'])->name('clients.create');
    Route::post('/clients', [ClientController::class, 'store'])->name('clients.store');
    Route::get('/clients/{client}/edit', [ClientController::class, 'edit'])->name('clients.edit');
    Route::put('/clients/{client}', [ClientController::class, 'update'])->name('clients.update');
    Route::delete('/clients/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');
    Route::patch('/clients/{client}/toggle', [ClientController::class, 'toggleActive'])->name('clients.toggle');

    // Services
    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/create', [ServiceController::class, 'create'])->name('services.create');
    Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
    Route::get('/services/{service}/edit', [ServiceController::class, 'edit'])->name('services.edit');
    Route::put('/services/{service}', [ServiceController::class, 'update'])->name('services.update');
    Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');
    Route::patch('/services/{service}/toggle', [ServiceController::class, 'toggleActive'])->name('services.toggle');

    // Products
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::patch('/products/{product}/toggle', [ProductController::class, 'toggleActive'])->name('products.toggle');

    // Projects
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
    Route::patch('/projects/{project}/toggle', [ProjectController::class, 'toggleActive'])->name('projects.toggle');

    // Employees
    Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
    Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
    Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
    Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
    Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
    Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');
    Route::patch('/employees/{employee}/toggle', [EmployeeController::class, 'toggleActive'])->name('employees.toggle');

    // Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

    // Faqs
    Route::get('/faqs', [FaqController::class, 'index'])->name('faqs.index');
    Route::get('/faqs/create', [FaqController::class, 'create'])->name('faqs.create');
    Route::post('/faqs', [FaqController::class, 'store'])->name('faqs.store');
    Route::get('/faqs/{faq}/edit', [FaqController::class, 'edit'])->name('faqs.edit');
    Route::put('/faqs/{faq}', [FaqController::class, 'update'])->name('faqs.update');
    Route::delete('/faqs/{faq}', [FaqController::class, 'destroy'])->name('faqs.destroy');
    Route::patch('/faqs/{faq}/toggle', [FaqController::class, 'toggleActive'])->name('faqs.toggle');
});
