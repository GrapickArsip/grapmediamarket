<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,CatalogController,CartController,CheckoutController,DashboardController,MidtransController};
use App\Http\Controllers\Admin\{ServiceController as AdminServiceController,OrderController as AdminOrderController};
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\InvoiceController;

Route::get('/', [CatalogController::class,'home'])->name('home');
Route::get('/layanan', [CatalogController::class,'index'])->name('catalog.index');
Route::get('/layanan/{service:slug}', [CatalogController::class,'show'])->name('catalog.show');
Route::get('/login',[AuthController::class,'loginForm'])->name('login');
Route::post('/login',[AuthController::class,'login']);
Route::get('/register',[AuthController::class,'registerForm'])->name('register');
Route::post('/register',[AuthController::class,'register']);
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth')->name('logout');

Route::get('/cart',[CartController::class,'index'])->name('cart.index');
Route::post('/cart/{service}',[CartController::class,'store'])->name('cart.store');
Route::patch('/cart/item/{item}',[CartController::class,'update'])->name('cart.update');
Route::delete('/cart/item/{item}',[CartController::class,'destroy'])->name('cart.destroy');
Route::post('/beli/{service}',[CheckoutController::class,'buyNow'])->name('checkout.buy-now');
Route::get('/checkout',[CheckoutController::class,'form'])->name('checkout');
Route::post('/checkout',[CheckoutController::class,'store'])->name('checkout.store');
Route::get('/pesanan/{order}/{token}',[CustomerOrderController::class,'guestShow'])->name('guest.orders.show');
Route::post('/pesanan/{order}/{token}/brief',[CustomerOrderController::class,'guestBrief'])->name('guest.orders.brief');
Route::post('/pesanan/{order}/{token}/payment-proof',[CustomerOrderController::class,'guestPaymentProof'])->name('guest.orders.payment-proof');
Route::post('/pesanan/{order}/{token}/midtrans',[MidtransController::class,'createGuest'])->name('guest.midtrans.create');
Route::get('/pesanan/{order}/{token}/invoice',[InvoiceController::class,'downloadGuest'])->name('guest.invoices.download');
Route::post('/midtrans/notification',[MidtransController::class,'notification'])->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class])->name('midtrans.notification');

Route::middleware(['auth','role:customer'])->prefix('customer')->name('customer.')->group(function(){
    Route::get('/dashboard',[DashboardController::class,'customer'])->name('dashboard');
    Route::get('/orders',[CustomerOrderController::class,'index'])->name('orders.index');
    Route::get('/orders/{order}',[CustomerOrderController::class,'show'])->name('orders.show');
    Route::post('/orders/{order}/brief',[CustomerOrderController::class,'brief'])->name('orders.brief');
    Route::post('/orders/{order}/midtrans',[MidtransController::class,'create'])->name('midtrans.create');
    Route::post('/orders/{order}/payment-proof',[CustomerOrderController::class,'paymentProof'])->name('orders.payment-proof');
    Route::get('/invoices/{order}/download',[InvoiceController::class,'download'])->name('invoices.download');
});

Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.')->group(function(){
    Route::get('/dashboard',[DashboardController::class,'admin'])->name('dashboard');
    Route::resource('services',AdminServiceController::class)->except(['show']);
    Route::get('/orders',[AdminOrderController::class,'index'])->name('orders.index');
    Route::get('/orders/{order}',[AdminOrderController::class,'show'])->name('orders.show');
    Route::patch('/orders/{order}',[AdminOrderController::class,'update'])->name('orders.update');
    Route::post('/orders/{order}/result',[AdminOrderController::class,'uploadResult'])->name('orders.result');
    Route::get('/invoices/{order}/download',[InvoiceController::class,'download'])->name('invoices.download');
});
