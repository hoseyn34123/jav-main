<?php

use App\Http\Controllers\Site\ArticleController;
use App\Http\Controllers\Site\AddressController;
use App\Http\Controllers\Site\BasketController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\LoginController;
use App\Http\Controllers\Site\PanelController;
use App\Http\Controllers\Site\ProductController;
use App\Http\Controllers\Site\StaticPageController;
use App\Http\Controllers\Site\WalletController;
use App\Models\County;
use App\Models\Province;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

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

Route::get('/',function(){
   return redirect()->route("admin-login.show");
});

Route::get('/admin-login',[\App\Http\Controllers\Admin\LoginController::class,"show"])->name('admin-login.show');
Route::post('/admin-login',[\App\Http\Controllers\Admin\LoginController::class,"login"])->name('admin-login.login');
Route::get('/admin/logout',[\App\Http\Controllers\Admin\LoginController::class,"logout"])->name('admin-login.logout');


// Route::get('/',[HomeController::class,'home'])->name('home');
// Route::get('product-category/{url}',[ProductController::class,'category'])->name('product-category.show');
// Route::get('products',[ProductController::class,'list'])->name('products');
// Route::post('api-search',[ProductController::class,'api_search'])->name('api-search');
// Route::get('product/{id}/{title?}',[ProductController::class,'show'])->where('title', '.*')->name('product.show');
// Route::get('api-search/{text}',[HomeController::class,'api_search'])->name('api-search');
// Route::get('contact-us',[HomeController::class,'getContactUs'])->name('contact-us');
// Route::post('contact-us',[HomeController::class,'postContactUs'])->name('contact-us');
// Route::get('ocd/{id}',[HomeController::class,'order_confirm_delivery'])->name('order-confirm-delivery');



// Route::controller(ProductController::class)->prefix("/products/{baseProduct}")->name("basket.")->group(function () {
//     Route::get('/comments', 'comments');
//     Route::post('/comment/add', 'commentAdd')->middleware('panel');
// });

// Route::controller(BasketController::class)->prefix("/basket")->name("basket.")->group(function () {

//     Route::get('/step-1', 'showBasket')->name('show');
//     Route::controller(BasketController::class)->middleware("panel")->group(function(){
//         Route::get('/step-2', 'showAddress')->name('addresses');
//         Route::get('/set-address/{id}', 'postAddress')->name('set-address');
//         Route::get('/step-3', 'showPaymentInformation')->name('payment-information');
//         Route::post('/buy-order', 'buyOrder')->name('buy-order');
//         Route::get('/callback', 'callback')->name('callback');
//     });
//     Route::post('/add-item', 'addItemToBasket')->name('add-item');
//     Route::post('/remove-item', 'removeItemFromBasket')->name('remove-item');

// });
// Route::controller(LoginController::class)->prefix("/auth")->name("auth.")->group(function () {
//     Route::get('/', 'auth')->name('show');
//     Route::get('/logout', 'logout')->name('logout');
//     Route::post('/set-code', 'setCode')->name('set-code');
//     Route::post('/send-code', 'sendCode')->name('send-code');
// });
// Route::controller(PanelController::class)->middleware("panel")->prefix("/panel")->name("panel.")->group(function () {
//     Route::get('/', 'dashboard')->name('dashboard');
//     Route::get('/orders', 'orders')->name('orders');
//     Route::get('/get-order-list/', 'get_order_list')->name('get-order-list');
//     Route::get('/order/{id}', 'order')->name('order');
//     Route::get('/order/{id}/to-cancel/', 'orderToCancel')->name('order.to-cancel');
//     Route::post('/set-name', 'setName')->name('set-name');
//     Route::controller(WalletController::class)->prefix("/wallet")->group(function () {
//         Route::get('/', 'wallet')->name('wallet');
//         Route::post('/deposit/request', 'requestPayment')->name('wallet.request');
//         Route::get('/deposit/callback', 'verifyPayment')->name('wallet.callback');
//     });
//     Route::controller(AddressController::class)->prefix("/address")->name("address.")->group(function () {
//         Route::get('/', 'getAddresses')->name('list');
//         Route::get('/get', 'getUserAddresses');
//         Route::get('/states', 'getStates');
//         Route::get('/cities/{stateId}', 'getCitiesByStateId');
//         Route::post('/add', 'addAddress');
//         Route::post('/edit/{id}', 'editAddress');

//         // Route::delete('/addresses/{id}', 'deleteUserAddress');
//     });

// });

// Route::get('/{url}',[StaticPageController::class,'show'])->name('static-page.show');



