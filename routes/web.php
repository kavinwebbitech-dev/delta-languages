<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ChangePasswordController;
use App\Http\Controllers\Admin\ImageController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\CareerController;
use App\Http\Controllers\Frontend\HomeController;

use Stichoza\GoogleTranslate\GoogleTranslate;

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




Route::group(['prefix' => LaravelLocalization::setLocale()], function () {
    Route::get('/', function () {
        return view('frontend.index');
    })->name('home');


    Route::get('/about-us', function () {
        return view('frontend.about');
    })->name('about');


    Route::get('/customer', function () {
        return view('frontend.customer');
    })->name('customer');

    Route::get('/why-us', function () {
        return view('frontend.why-us');
    })->name('why-us');

    Route::get('/supplier', function () {
        return view('frontend.supplier');
    })->name('supplier');

    

    Route::controller(HomeController::class)->group(function () {
      
        Route::get('/contact', 'contact')->name('contact');
        Route::post('/contact-submit', 'submit')->name('contact.submit');
        Route::post('/contact-submit2', 'submit2')->name('contact.submit2');

    });



    Route::get('/admin', function () {
        return view('admin.login');
    })->name('admin');


    Route::controller(AdminController::class)->group(function () {
        Route::post('admin/login', 'admin_login')->name('admin.login');
        Route::get('admin/logout', 'admin_logout')->name('admin.logout');
    });


    Route::middleware(['admin.auth'])->group(function () {


        Route::resource('/imageGallery', ImageController::class)->only([
            'index',
            'store',
            'create',
            'show',
            'edit',
            'update'
        ]);
        Route::controller(ImageController::class)->group(function () {
            Route::get('/imageGallery/destroy/{id}', 'destroy')->name('imageGallery.destroy');
        });


        Route::resource('/videoGallery', VideoController::class)->only([
            'index',
            'store',
            'create',
            'show',
            'edit',
            'update'
        ]);
        Route::controller(VideoController::class)->group(function () {
            Route::get('/videoGallery/destroy/{id}', 'destroy')->name('videoGallery.destroy');
        });


        Route::resource('/jobs', CareerController::class)->only([
            'index',
            'store',
            'create',
            'show',
            'edit',
            'update'
        ]);
        Route::controller(CareerController::class)->group(function () {
            Route::get('/jobs/destroy/{id}', 'destroy')->name('jobs.destroy');
        });



        Route::resource('/news', NewsController::class)->only([
            'index',
            'store',
            'create',
            'show',
            'edit',
            'update'
        ]);
        Route::controller(NewsController::class)->group(function () {
            Route::get('/news/destroy/{id}', 'destroy')->name('news.destroy');
            Route::post('/admin-news-image-delete', 'deleteImage')->name('admin.news.image.delete');
        });


        Route::controller(AdminController::class)->group(function () {
            Route::get('admin/dashboard', 'index')->name('admin.dashboard');
        });






        Route::controller(ChangePasswordController::class)->group(function () {
            Route::get('/admin-change-password', 'showChangePasswordForm')->name('password.change');
            Route::post('/change-password', 'changePassword')->name('password.update');
        });
    });
});
