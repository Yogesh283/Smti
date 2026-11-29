<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemOfferController;
use App\Http\Controllers\MemberCardController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);
Route::post('/feedback', [FeedbackController::class, 'store'])->middleware(['auth', 'throttle:8,1']);
Route::put('/feedback/{feedback}', [FeedbackController::class, 'update'])->middleware(['auth', 'throttle:8,1']);
Route::get('/complaint', [ComplaintController::class, 'create']);
Route::post('/complaint', [ComplaintController::class, 'store'])->middleware('throttle:8,1');
Route::view('/about', 'website.about');
Route::view('/projects', 'website.projects');
Route::view('/activities', 'website.activities');
Route::view('/transparency', 'website.transparency');
Route::view('/news', 'website.news');
Route::view('/contact', 'website.contact');
Route::view('/info', 'website.info');
Route::view('/see-more', 'website.see-more');
Route::view('/membership', 'website.membership');
Route::get('/verify-member/{code}', [MemberCardController::class, 'verify'])
    ->where('code', '[A-Za-z0-9\\-]{4,40}');
Route::get('/verify-member/{code}/photo', [MemberCardController::class, 'verifyPhoto'])
    ->where('code', '[A-Za-z0-9\\-]{4,40}');

Route::view('/app', 'app.launch');
Route::view('/app/home', 'app.home');
Route::view('/app/membership', 'app.membership');
Route::view('/app/projects', 'app.projects');
Route::view('/app/donate', 'app.donate');
Route::view('/app/purpose', 'app.purpose');
Route::view('/app/payment', 'app.payment');
Route::view('/app/receipt', 'app.receipt');
Route::view('/app/dashboard', 'app.dashboard');
Route::redirect('/admin-panel', '/xyz/login');
Route::redirect('/admin', '/xyz/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin']);
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::post('/login/otp', [AuthController::class, 'sendLoginOtp'])->middleware('throttle:5,1');
    Route::post('/login/otp/verify', [AuthController::class, 'loginWithOtp'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register/otp', [AuthController::class, 'sendRegisterOtp'])->middleware('throttle:5,1');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::post('/profile', [ProfileController::class, 'update'])->middleware('throttle:20,1');
    Route::get('/profile/photo', [ProfileController::class, 'photo']);
    Route::post('/profile/id-card/whatsapp', [ProfileController::class, 'issueIdCardWhatsApp'])->middleware('throttle:8,1');
    Route::get('/member', [MemberCardController::class, 'show']);
    Route::get('/member/id-card/pdf', [MemberCardController::class, 'pdf']);
    Route::get('/member/id-card/print', [MemberCardController::class, 'print']);
    Route::get('/xyz/member-profiles/{profile}/id-card.pdf', [MemberCardController::class, 'adminPdf']);
    Route::post('/profile/otp', [ProfileController::class, 'sendOtp'])->middleware('throttle:5,1');
    Route::post('/profile/kyc', [ProfileController::class, 'verify'])->middleware('throttle:10,1');

    Route::get('/donate', [PaymentController::class, 'donate']);
    Route::get('/payment', [PaymentController::class, 'payment']);
    Route::post('/payments/confirm', [PaymentController::class, 'confirm'])->middleware('throttle:20,1');
    Route::get('/transactions', [PaymentController::class, 'transactions']);
    Route::get('/receipt/{payment}', [PaymentController::class, 'receipt']);
    Route::get('/receipt/{payment}/image', [PaymentController::class, 'receiptImage']);
    Route::get('/receipt/{payment}/download', [PaymentController::class, 'receiptDownload']);

    Route::get('/item-offer', [ItemOfferController::class, 'create']);
    Route::post('/item-offer', [ItemOfferController::class, 'store'])->middleware('throttle:10,1');
});

Route::fallback(function () {
    return redirect('/')
        ->with('ui_error', 'पेज नहीं मिला।');
});
