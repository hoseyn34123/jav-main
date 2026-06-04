<?php

use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\ArticleCategoryController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\BaseProductController;
use App\Http\Controllers\Admin\ColorController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InventoryTransactionController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductCategoryController;
use App\Http\Controllers\Admin\ProductCommentController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductImageController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SpecificationController;
use App\Http\Controllers\Admin\SizeController;
use App\Http\Controllers\Admin\SizeModelController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\LanguageController;
use App\Http\Controllers\Admin\StaticPageController;
use App\Http\Controllers\Admin\UserController;
use App\Models\InventoryTransaction;
use Illuminate\Http\Request;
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

// Route::get('login-me', function (Request $request) {
//     \Auth::loginUsingId(1);
// });

Route::middleware('admin')->post('ckeditor/upload', function (Request $request) {
    if ($request->hasFile('upload')){
        $originName = $request->file('upload')->getClientOriginalName();
        $fileName = pathinfo($originName, PATHINFO_FILENAME);
        $extension = $request->file('upload')->getClientOriginalExtension();
        $fileName = $fileName . '_' . time() . '.' . $extension;

        $request->file('upload')->move('uploads/ckeditor', $fileName);

        $CKEditorFuncNum = $request->input('CKEditorFuncNum');
        $url = asset('uploads/ckeditor/' . $fileName);
        $msg = 'تصویر با موفقیت بارگذاری شد.';
        $response = "<script>window.parent.CKEDITOR.tools.callFunction($CKEditorFuncNum, '$url', '$msg')</script>";

        @header('Content-type: text/html; charset=utf-8');
        echo $response;
    }
})->name('ckeditor.upload');



Route::middleware(['admin','role'])->group(function () {

    Route::get('dashboard', [DashboardController::class, 'show'])->name('dashboard');

    // Route::controller(SizeController::class)->prefix("size-model/{size_model_id}/size")->name("size.")->group(function () {
    //     Route::get('/', 'index')->name('index');
    //     Route::post('/sort', 'sort')->name('sort');
    //     Route::post('/add', 'create')->name('create');
    //     Route::post('/edit/{id}', 'update')->name('edit');
    //     Route::get('/delete/{id}', 'delete')->name('delete');
    // });

    // Route::controller(SizeModelController::class)->prefix("/size-model")->name("size-model.")->group(function () {
    //     Route::get('/', 'index')->name('index');
    //     Route::get('/add', 'add')->name('create');
    //     Route::post('/add', 'create')->name('create');
    //     Route::get('/edit/{id}', 'edit')->name('edit');
    //     Route::post('/edit/{id}', 'update')->name('edit');
    //     Route::get('/delete/{id}', 'delete')->name('delete');
    // });
    // Route::controller(ProductController::class)->prefix("/product/{base_product_id}/")->name("product.")->group(function () {
    //     Route::get('/', 'index')->name('index');
    //     Route::get('/add-group', 'group_add')->name('create');
    //     Route::post('/add-group', 'group_create')->name('create');
    //     Route::post('/add', 'create')->name('create');
    //     Route::post('/edit/{id}', 'update')->name('edit');
    //     Route::get('/delete/{id}', 'delete')->name('delete');
    // });
    // Route::controller(OrderController::class)->prefix("/order")->name("order.")->group(function () {
    //     Route::get('/', 'index')->name('index');
    //     Route::get('/{id}/to-cancel', 'toCancel')->name('to-cancel');
    //     Route::get('/{id}', 'showDetail')->name('show-detail');
    //     Route::post('/{id}/tracking', 'tracking')->name('tracking');
    //     Route::get('{order}/print-qr', 'printQr')->name('print-qr');
    // });
    // Route::controller(BaseProductController::class)->prefix("/base-product")->name("base-product.")->group(function () {
    //     Route::get('/', 'index')->name('index');
    //     Route::get('/add', 'add')->name('create');
    //     Route::post('/add', 'create')->name('create');
    //     Route::get('/edit/{id}', 'edit')->name('edit');
    //     Route::post('/edit/{id}', 'update')->name('edit');
    //     Route::get('/specs/{id}', 'show_specs')->name('specs');
    //     Route::post('/specs/{id}', 'post_specs')->name('specs');
    //     Route::get('/delete/{id}', 'delete')->name('delete');
    // });

    // Route::controller(ProductImageController::class)->prefix("/base-product/{base_product_id}/image/")->name("product-image.")->group(function () {
    //     Route::get('/', 'index')->name('index');
    //     Route::post('/add', 'create')->name('create');
    //     Route::post('/edit/{id}', 'edit')->name('edit');
    //     Route::post('/sort', 'sort')->name('sort');
    //     Route::get('/delete/{id}', 'delete')->name('delete');
    // });
    // Route::controller(InventoryTransactionController::class)->prefix("/inventory-transaction/")->name("inventory-transaction.")->group(function () {
    //     Route::get('/', 'index')->name('index');
    //     Route::post('/upper/list', 'bulkIncrease')->name('upper-inventory');

    //     Route::post('/upper/{id}', 'upper')->name('upper-inventory');
    // });
    // Route::controller(ColorController::class)->prefix("/color")->name("color.")->group(function () {
    //     Route::get('/', 'index')->name('index');
    //     Route::post('/add', 'create')->name('create');
    //     Route::post('/edit/{id}', 'update')->name('edit');
    //     Route::get('/delete/{id}', 'delete')->name('delete');
    // });
    // Route::controller(ProductCommentController::class)->prefix("/product-comment")->name("product-comment.")->group(function () {
    //     Route::get('', 'index')->name('index');
    //     Route::post('/{id}/status', 'updateStatus')->name('updateStatus');
    //     Route::post('/{id}/reply', 'replyToComment')->name('reply');
    // });
    Route::controller(StaticPageController::class)->prefix("/static-page")->name("static-page.")->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/add/{lang}', 'add')->name('create');
        Route::post('/add/{lang}', 'create')->name('create');
        Route::get('/edit/{lang}/{id}', 'edit')->name('edit');
        Route::post('/edit/{lang}/{id}', 'update')->name('edit');
        Route::get('/delete/{id}', 'delete')->name('delete');
    });
    Route::controller(ProductCategoryController::class)->prefix("/product-category")->name("product-category.")->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/add/{lang}', 'add')->name('create');
        Route::post('/add/{lang}', 'create')->name('create');
        Route::get('/edit/{lang}/{id}', 'edit')->name('edit');
        Route::post('/edit/{lang}/{id}', 'update')->name('edit');
        Route::get('/delete/{id}', 'delete')->name('delete');
    });
    Route::controller(ArticleCategoryController::class)->prefix("/article-category")->name("article-category.")->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/add/{lang}', 'add')->name('create');
        Route::post('/add/{lang}', 'create')->name('create');
        Route::get('/edit/{lang}/{id}', 'edit')->name('edit');
        Route::post('/edit/{lang}/{id}', 'update')->name('edit');
        Route::get('/delete/{id}', 'delete')->name('delete');
    });
    Route::controller(ArticleController::class)->prefix("/article")->name("article.")->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/add/{lang}', 'add')->name('create');
        Route::post('/add/{lang}', 'create')->name('create');
        Route::get('/edit/{lang}/{id}', 'edit')->name('edit');
        Route::post('/edit/{lang}/{id}', 'update')->name('edit');
        Route::get('/delete/{id}', 'delete')->name('delete');
    });
    // Route::controller(SliderController::class)->prefix("/slider")->name("slider.")->group(function () {
    //     Route::get('/', 'index')->name('index');
    //     Route::get('/add', 'add')->name('create');
    //     Route::post('/add', 'create')->name('create');
    //     Route::post('/sort', 'sort')->name('sort');
    //     Route::get('/edit/{id}', 'edit')->name('edit');
    //     Route::post('/edit/{id}', 'update')->name('edit');
    //     Route::get('/delete/{id}', 'delete')->name('delete');
    // });
    Route::controller(ProductController::class)->prefix("/product")->name("product.")->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/add/{lang}', 'add')->name('create');
        Route::post('/add/{lang}', 'create')->name('create');
        Route::get('/edit/{lang}/{id}', 'edit')->name('edit');
        Route::post('/edit/{lang}/{id}', 'update')->name('edit');
        Route::get('/delete/{id}', 'delete')->name('delete');
        Route::get('/variants/{product_id}', 'variantsPage')->name('variants');
        Route::get('/api/variants/{product_id}', 'apiVariantsList')->name('api-variants');
        Route::get('/api/variant-specs/{product_id}', 'apiVariantSpecs')->name('api-variant-specs');
        Route::post('/api/variants/{product_id}', 'apiVariantsCreate')->name('api-variants-create');
        Route::put('/api/variants/{id}', 'apiVariantsUpdate')->name('api-variants-update');
        Route::delete('/api/variants/{id}', 'apiVariantsDelete')->name('api-variants-delete');
    });
    Route::controller(SpecificationController::class)->prefix("/specification")->name("specification.")->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/add', 'add')->name('create');
        Route::post('/add', 'create')->name('create');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::post('/edit/{id}', 'update')->name('edit');
        Route::get('/delete/{id}', 'delete')->name('delete');
        Route::post('/sort', 'sort')->name('sort');
        Route::get('/values/{specification_id}', 'valuesPage')->name('values');
        Route::get('/api/values', 'valuesList')->name('api-values');
        Route::post('/api/values', 'valuesCreate')->name('api-values-create');
        Route::put('/api/values/{id}', 'valuesUpdate')->name('api-values-update');
        Route::delete('/api/values/{id}', 'valuesDelete')->name('api-values-delete');
    });
    Route::controller(LanguageController::class)->prefix("/language")->name("language.")->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/add', 'add')->name('create');
        Route::post('/add', 'create')->name('create');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::post('/edit/{id}', 'update')->name('edit');
        Route::get('/delete/{id}', 'delete')->name('delete');
    });
    Route::controller(UserController::class)->prefix("/user")->name("user.")->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/add', 'add')->name('create');
        Route::post('/add', 'create')->name('create');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::post('/edit/{id}', 'update')->name('edit');
        Route::get('/delete/{id}', 'delete')->name('delete');
    });
    // Route::controller(SettingController::class)->prefix("/setting")->name("setting.")->group(function () {
    //     Route::get('/information', 'getInformation')->name('information');
    //     Route::post('/information', 'postInformation')->name('information');
    //     Route::get('/sensitive-information', 'getSensitiveInformation')->name('sensitive-information');
    //     Route::post('/sensitive-information', 'postSensitiveInformation')->name('sensitive-information');
    //     Route::get('/first-page-categories', 'get_fp_categories')->name('first-page-categories');
    //     Route::post('/first-page-categories', 'post_fp_categories')->name('first-page-categories');
    // });
    Route::controller(AdminUserController::class)->prefix("/admin-user")->name("admin-user.")->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/add', 'add')->name('create');
        Route::post('/add', 'create')->name('create');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::post('/edit/{id}', 'update')->name('edit');
        Route::get('/delete/{id}', 'delete')->name('delete');
    });
    // Route::controller(ContactController::class)->prefix("/contact")->name("contact.")->group(function () {
    //     Route::get('/', 'index')->name('index');
    //     Route::get('/delete/{id}', 'delete')->name('delete');
    // });
    Route::controller(RoleController::class)->prefix("/role")->name("role.")->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/add', 'add')->name('create');
        Route::post('/add', 'create')->name('create');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::post('/edit/{id}', 'update')->name('edit');
        Route::get('/delete/{id}', 'delete')->name('delete');
    });
});
