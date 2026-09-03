<?php

use App\Http\Controllers\Admin\BrandsController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\ProductVariantController;
use App\Http\Controllers\Admin\FotoProdukController;
use App\Http\Controllers\Admin\PembelianController;
use App\Http\Controllers\Admin\PenjualanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoutingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriProdukController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\FavController;
use App\Http\Controllers\Frontend\ProfileController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\PaymentController;
use App\Http\Controllers\Frontend\kategoriBrandController;
use App\Http\Controllers\Frontend\sepatuKategoriController;
use App\Http\Controllers\Frontend\ProdukController as produk;
use App\Http\Controllers\Frontend\UlasanController;
use App\Http\Controllers\Admin\UlasanController as AdminUlasanController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
require __DIR__ . '/auth.php';

// Route::group(['prefix' => '/', 'middleware' => 'auth'], function () {


// Route::get('', [RoutingController::class, 'index'])->name('root');
// Route::get('/home', fn()=>view('index'))->name('home');
// Route::get('{first}/{second}/{third}', [RoutingController::class, 'thirdLevel'])->name('third');
// Route::get('{first}/{second}', [RoutingController::class, 'secondLevel'])->name('second');
// Route::get('{any}', [RoutingController::class, 'root'])->name('any');
// });

Route::prefix('/admin')->middleware(['auth'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('notifications/{id}/read', [DashboardController::class, 'markNotificationAsRead'])->name('notifications.read');
    Route::get('notifications/read-all', [DashboardController::class, 'markAllNotificationsAsRead'])->name('notifications.readAll');
    Route::resource('kategori-produk', KategoriProdukController::class);
    Route::resource('brands', BrandsController::class);
    Route::post('produk/upload-image', [ProdukController::class, 'uploadImage'])->name('produk.upload-image');
    Route::resource('produk', ProdukController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('pelanggan', PelangganController::class);
    Route::resource('users', UserController::class);
    Route::get('penjualan/export', [PenjualanController::class, 'export'])->name('penjualan.export');

    // Product Variants Routes
    Route::get('produk/{product}/variants/create', [ProductVariantController::class, 'create'])->name('produk.variants.create');
    Route::post('produk/{product}/variants', [ProductVariantController::class, 'store'])->name('produk.variants.store');
    Route::get('variants/{variant}/edit', [ProductVariantController::class, 'edit'])->name('variants.edit');
    Route::put('variants/{variant}', [ProductVariantController::class, 'update'])->name('variants.update');
    Route::delete('variants/{variant}', [ProductVariantController::class, 'destroy'])->name('variants.destroy');

    // Pembelian Routes
    Route::resource('pembelian', PembelianController::class);
    Route::put('pembelian/{pembelian}/update-status', [PembelianController::class, 'updateStatus'])->name('pembelian.updateStatus');

    // Pnjualan Routes
    // Route::get('test', [PenjualanController::class, 'test'])->name('test');

    Route::resource('penjualan', PenjualanController::class);
    Route::put('penjualan/{penjualan}/update-status', [PenjualanController::class, 'updateStatus'])->name('penjualan.updateStatus');

    // Ulasan Routes (Admin)
    Route::get('ulasan', [AdminUlasanController::class, 'index'])->name('admin.ulasan.index');
    Route::get('ulasan/{id}', [AdminUlasanController::class, 'show'])->name('admin.ulasan.show');
    Route::put('ulasan/{id}/update-status', [AdminUlasanController::class, 'updateStatus'])->name('admin.ulasan.updateStatus');
    Route::delete('ulasan/{id}', [AdminUlasanController::class, 'destroy'])->name('admin.ulasan.destroy');

    // Promotions Routes
    Route::resource('promotions', \App\Http\Controllers\Admin\PromotionController::class, ['as' => 'admin']);
    Route::get('promotions/{promotion}/items', [\App\Http\Controllers\Admin\PromotionController::class, 'manageItems'])->name('admin.promotions.items');
    Route::post('promotions/{promotion}/items', [\App\Http\Controllers\Admin\PromotionController::class, 'storeItem'])->name('admin.promotions.items.store');
    Route::delete('promotions/{promotion}/items/{item}', [\App\Http\Controllers\Admin\PromotionController::class, 'destroyItem'])->name('admin.promotions.items.destroy');
});

Route::get('/login', fn() => view('auth.login'))->name('login');
Route::get('/auth/logout', fn() => view('auth.logout'))->name('logout.view');
// Route::get('/', fn()=>view('frontend.home.home'))->name('home');

// navbar
Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('produk', [produk::class, 'produk'])->name('produk');
Route::get('cart', [CartController::class, 'cart'])->name('cart')->middleware('auth');
Route::get('contact', [ContactController::class, 'contact'])->name('contact');
Route::get('wishlist', [FavController::class, 'wishlist'])->name('wishlist')->middleware('auth');
Route::post('wishlist/add', [FavController::class, 'addToWishlist'])->name('wishlist.add')->middleware('auth');
Route::delete('wishlist/remove/{productVariantId}', [FavController::class, 'removeFromWishlist'])->name('wishlist.remove')->middleware('auth');

// profile
Route::get('profile', [ProfileController::class, 'profile'])->name('profile')->middleware('auth');
Route::get('alamat', [ProfileController::class, 'alamat'])->name('alamat')->middleware('auth');
Route::post('alamat', [ProfileController::class, 'storeAddress'])->name('alamat.store')->middleware('auth');
Route::put('alamat/{id}', [ProfileController::class, 'updateAddress'])->name('alamat.update')->middleware('auth');
Route::delete('alamat/{id}', [ProfileController::class, 'deleteAddress'])->name('alamat.destroy')->middleware('auth');
Route::post('alamat/{id}/primary', [ProfileController::class, 'setPrimaryAddress'])->name('alamat.primary')->middleware('auth');
Route::get('setting', [ProfileController::class, 'setting'])->name('setting')->middleware('auth');
Route::put('profile/update', [ProfileController::class, 'update'])->name('profile.update')->middleware('auth');
Route::put('password/update', [ProfileController::class, 'updatePassword'])->name('password.update')->middleware('auth');


Route::get('orders', [ProfileController::class, 'orders'])->name('orders')->middleware('auth');
Route::get('orders/{id}', [ProfileController::class, 'orderDetails'])->name('orders.show')->middleware('auth');
Route::post('orders/{id}/complete', [ProfileController::class, 'completeOrder'])->name('orders.complete')->middleware('auth');
Route::post('orders/{id}/payment', [PaymentController::class, 'store'])->name('payment.store')->middleware('auth');

// Ulasan Routes (Frontend)
Route::post('ulasan', [UlasanController::class, 'store'])->name('ulasan.store')->middleware('auth');
Route::get('ulasan/produk/{produkId}', [UlasanController::class, 'getProductReviews'])->name('ulasan.product');

// detail frontend
Route::get('produk/detail/{id}', [produk::class, 'show'])->name('products.details');
Route::post('addtocart/{id}', [CartController::class, 'addtocart'])->name('addtocart')->middleware('auth');
Route::post('cart/increment/{id}', [CartController::class, 'incrementQuantity'])->name('cart.increment')->middleware('auth');
Route::post('cart/decrement/{id}', [CartController::class, 'decrementQuantity'])->name('cart.decrement')->middleware('auth');
Route::delete('deleteCart/{id}', [CartController::class, 'deleteCart'])->name('deleteCart')->middleware('auth');
Route::get('checkout', [CheckoutController::class, 'checkout'])->name('checkout')->middleware('auth');
Route::post('checkout', [CheckoutController::class, 'store'])->name('checkout.store')->middleware('auth');
Route::get('kategoriBrand/{slug}', [kategoriBrandController::class, 'kategoriBrand'])->name('kategoriBrand');
Route::get('kategoriSepatu/{id}', [sepatuKategoriController::class, 'kategoriSepatu'])->name('kategoriSepatu');
