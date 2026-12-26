<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\Index\Index_Controller as Frontend_Index_Index_Controller;
use App\Http\Controllers\Frontend\Coupon\HahaController;
use App\Http\Controllers\Frontend\Member\MemberController;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::prefix('')
//     ->namespace('\App\Http\Controllers\Frontend\Index')
//     ->middleware([
//         // '',
//     ])->group(function () {
//     Route::get('/deal', function () {
//         $front_end_index_controller = new Frontend_Index_Index_Controller();
//         $front_end_index_controller->Index();
        
//         echo "全部產生完成";
//     });
//     // -----------------------------------------------------

// });

Route::prefix('')
    ->middleware([
        // '',
    ])->group(function () {
    Route::get('/', [Frontend_Index_Index_Controller::class, "Index"]);
    Route::get('/home', [Frontend_Index_Index_Controller::class, "Home"]);
    Route::get('/ticket', [Frontend_Index_Index_Controller::class, 'Ticket']);
    Route::get('/ticket/shopcart', [Frontend_Index_Index_Controller::class, 'TicketShopcart']);
    Route::get('/product', [Frontend_Index_Index_Controller::class, 'Product']);
    Route::get('/product/class1', [Frontend_Index_Index_Controller::class, 'ProductClass1']);
    Route::get('/product/class1/class2', [Frontend_Index_Index_Controller::class, 'ProductClass2']);
    Route::get('/product/class1/class2/product', [Frontend_Index_Index_Controller::class, 'ProductDetail']);
    Route::get('/product/class1/class2/product/media', [Frontend_Index_Index_Controller::class, 'ProductMedia']);
    Route::get('/home/av', [Frontend_Index_Index_Controller::class, "Av"]);
    Route::get('/home/av/girl', [Frontend_Index_Index_Controller::class, "AvGirl"]);
    Route::get('/av/girl/detail', [Frontend_Index_Index_Controller::class, 'AvGirlDetail']);
    Route::get('/av/girl/nav', [Frontend_Index_Index_Controller::class, 'AvGirlGallery']);
    Route::get('/member', [MemberController::class, 'index'])->name('member.index');
    Route::get('/member/base', [MemberController::class, 'base'])->name('member.base');
    Route::get('/member/password/modify', [MemberController::class, 'modifyPassword'])->name('member.password.modify');
    Route::post('/member/profile', [MemberController::class, 'profile'])->name('member.profile');
    Route::post('/member/password', [MemberController::class, 'password'])->name('member.password');
    Route::get('/member/coupon', [HahaController::class, 'memberCoupons'])->name('member.coupon');
    Route::get('/coupon/haha', [HahaController::class, 'index'])->name('coupon.haha.index');
    Route::post('/coupon/haha/claim', [HahaController::class, 'claim'])->name('coupon.haha.claim');
    Route::get('/coupon/haha/detail', [HahaController::class, 'detail'])->name('coupon.haha.detail');
    Route::get('/coupon/haha/{id}', [HahaController::class, 'show'])->whereIn('id', ['1', '2'])->name('coupon.haha.show');
    Route::get('/login', [Frontend_Index_Index_Controller::class, "Login"]);
    Route::get('/about', [Frontend_Index_Index_Controller::class, "About"]);
    Route::get('/contact', [Frontend_Index_Index_Controller::class, "Contact"]);
    // -----------------------------------------------------

});

