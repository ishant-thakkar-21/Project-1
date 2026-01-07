<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PassBookController;
use App\Http\Controllers\Admin\ProductController;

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

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::group(['middleware' => ['auth'], 'prefix' => 'admin'], function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    // setting
    Route::resource('/setting', SettingController::class);
    Route::post('/password-update', [SettingController::class, 'passwordUpdate'])->name('setting.password-update');

    Route::get('/device-master', [ProductController::class, 'deviceMaster'])->name('device-master');

    Route::post('/device-master/store', [ProductController::class, 'store'])->name('admin.device-master.store');


    Route::get('/add-devices', [ProductController::class, 'addDevices'])->name('add-devices');
    Route::get('/sales', [ProductController::class, 'sales'])->name('sales');
    Route::post('/sales/store', [ProductController::class, 'salesStore'])->name('sales.store');

    // Sales List
    Route::get('/sales/list', [ProductController::class, 'salesIndex'])->name('admin.sales.index');
    Route::get('/sales/list-data', [ProductController::class, 'salesData'])->name('admin.sales.data');

    // Sale Details
    Route::get('/sales/{id}/details', [ProductController::class, 'salesShow'])->name('admin.sales.show');

    Route::prefix('inventory')->name('admin.inventory.')->group(function () {

        // Add Products / Parts / Devices
        Route::get('/add', [ProductController::class, 'inventoryCreate'])->name('create');

        // Store Inventory
        Route::post('/store', [ProductController::class, 'inventoryStore'])->name('store');

        // Index Inventory
        Route::get('/list', [ProductController::class, 'inventoryIndex'])->name('index');

        // List Data Inventory
        Route::get('/list-data', [ProductController::class, 'inventoryData'])->name('data');
    });

    Route::prefix('sales')->group(function () {

        Route::get('/products', [ProductController::class, 'getProducts']);
        Route::get('/parts', [ProductController::class, 'getParts']);

        Route::get('/device-models', [ProductController::class, 'getDeviceModels']);
        Route::get('/device-imeis/{modelId}', [ProductController::class, 'getDeviceImeis']);
    });

    Route::get('/passbook-configuration', [PassBookController::class, 'index'])->name('admin.passbook.create');
    Route::post('/passbook-configuration/store', [PassBookController::class, 'configStore'])->name('admin.passbook.store');

    Route::get('/passbook', [PassBookController::class, 'passbook'])->name('admin.passbook.data');
});

require __DIR__.'/auth.php';
