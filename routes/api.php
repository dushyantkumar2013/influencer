<?php

use Illuminate\Support\Facades\Route;

// ==================== API v1 ====================
Route::prefix('v1')->group(function () {

    // ==================== PUBLIC ROUTES ====================

    // Pricing
    Route::get('/pricing/plans', [\App\Http\Controllers\Api\PricingApiController::class, 'getPlans']);
    Route::post('/pricing/calculate', [\App\Http\Controllers\Api\PricingApiController::class, 'calculatePrice']);
    Route::post('/pricing/custom-contact', [\App\Http\Controllers\Api\PricingApiController::class, 'contactCustomPlan']);

    // Public Influencers
    Route::get('/influencers', [\App\Http\Controllers\Api\InfluencerApiController::class, 'index']);
    Route::get('/influencers/categories', [\App\Http\Controllers\Api\InfluencerApiController::class, 'categories']);
    Route::get('/influencers/{slug}', [\App\Http\Controllers\Api\InfluencerApiController::class, 'show']);

    // Public Blog
    Route::get('/blogs', [\App\Http\Controllers\Api\BlogApiController::class, 'index']);
    Route::get('/blogs/categories', [\App\Http\Controllers\Api\BlogApiController::class, 'categories']);
    Route::get('/blogs/{slug}', [\App\Http\Controllers\Api\BlogApiController::class, 'show']);

    // Public Landing Pages
    Route::get('/landing-pages', [\App\Http\Controllers\Api\LandingPageApiController::class, 'publicIndex']);
    Route::get('/landing-pages/{slug}', [\App\Http\Controllers\Api\LandingPageApiController::class, 'show']);

    // ==================== USER AUTH ====================
    Route::prefix('auth')->group(function () {
        Route::post('/login', [\App\Http\Controllers\Api\Auth\UserAuthApiController::class, 'login']);
        Route::post('/register', [\App\Http\Controllers\Api\Auth\UserAuthApiController::class, 'register']);
        Route::post('/forgot-password', [\App\Http\Controllers\Api\Auth\UserAuthApiController::class, 'forgotPassword']);
        Route::post('/reset-password', [\App\Http\Controllers\Api\Auth\UserAuthApiController::class, 'resetPassword']);

        // Google OAuth
        Route::get('/google/redirect', [\App\Http\Controllers\Api\Auth\UserGoogleAuthApiController::class, 'redirectUrl']);
        Route::get('/google/callback', [\App\Http\Controllers\Api\Auth\UserGoogleAuthApiController::class, 'handleCallback']);
        // Google OAuth — Mobile (expo-auth-session sends access_token)
        Route::post('/google/mobile', [\App\Http\Controllers\Api\Auth\UserGoogleMobileController::class, 'handleMobileToken']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/logout', [\App\Http\Controllers\Api\Auth\UserAuthApiController::class, 'logout']);
            Route::get('/me', [\App\Http\Controllers\Api\Auth\UserAuthApiController::class, 'me']);
        });
    });

    // ==================== USER PROTECTED ====================
    Route::middleware('auth:sanctum')->prefix('user')->group(function () {
        Route::get('/profile', [\App\Http\Controllers\Api\UserApiController::class, 'profile']);
        Route::post('/profile/{id}', [\App\Http\Controllers\Api\UserApiController::class, 'updateProfile']);
        
        // Campaigns
        Route::get('/campaigns', [\App\Http\Controllers\Api\User\InfluencerCampaignController::class, 'index']);
        Route::get('/campaigns/{id}', [\App\Http\Controllers\Api\User\InfluencerCampaignController::class, 'show']);

        // Proposals
        Route::get('/proposals', [\App\Http\Controllers\Api\User\InfluencerProposalController::class, 'index']);
        Route::post('/proposals', [\App\Http\Controllers\Api\User\InfluencerProposalController::class, 'store']);

        // Chat
        Route::get('/chat/conversations', [\App\Http\Controllers\Api\ChatController::class, 'getConversations']);
        Route::get('/chat/conversations/{id}/messages', [\App\Http\Controllers\Api\ChatController::class, 'getMessages']);
        Route::post('/chat/messages', [\App\Http\Controllers\Api\ChatController::class, 'sendMessage']);

        // Contracts & Wallet
        Route::get('/contracts', [\App\Http\Controllers\Api\User\InfluencerContractController::class, 'index']);
        Route::get('/wallet', [\App\Http\Controllers\Api\User\InfluencerContractController::class, 'getWallet']);
    });

    // ==================== SUBSCRIPTION ====================
    Route::get('/subscription/plans', [\App\Http\Controllers\Api\SubscriptionApiController::class, 'getPlans']);
    Route::middleware('auth:sanctum')->prefix('subscription')->group(function () {
        Route::get('/status', [\App\Http\Controllers\Api\SubscriptionApiController::class, 'status']);
        Route::post('/create-order', [\App\Http\Controllers\Api\SubscriptionApiController::class, 'createOrder']);
        Route::post('/verify-payment', [\App\Http\Controllers\Api\SubscriptionApiController::class, 'verifyPayment']);
    });

    // ==================== BRAND AUTH ====================
    Route::prefix('brand/auth')->group(function () {
        Route::post('/login', [\App\Http\Controllers\Api\Auth\VendorAuthApiController::class, 'login']);
        Route::post('/register', [\App\Http\Controllers\Api\Auth\VendorAuthApiController::class, 'register']);

        // Google OAuth
        Route::get('/google/redirect', [\App\Http\Controllers\Api\Auth\VendorGoogleAuthApiController::class, 'redirectUrl']);
        Route::get('/google/callback', [\App\Http\Controllers\Api\Auth\VendorGoogleAuthApiController::class, 'handleCallback']);
        // Google OAuth — Mobile
        Route::post('/google/mobile', [\App\Http\Controllers\Api\Auth\VendorGoogleMobileController::class, 'handleMobileToken']);

        Route::middleware('auth:vendor_sanctum')->group(function () {
            Route::post('/logout', [\App\Http\Controllers\Api\Auth\VendorAuthApiController::class, 'logout']);
            Route::get('/me', [\App\Http\Controllers\Api\Auth\VendorAuthApiController::class, 'me']);
        });
    });

    // ==================== BRAND PROTECTED ====================
    Route::middleware('auth:vendor_sanctum')->prefix('brand')->group(function () {
        Route::get('/influencers', [\App\Http\Controllers\Api\VendorApiController::class, 'getInfluencers']);
        Route::get('/states', [\App\Http\Controllers\Api\VendorApiController::class, 'getStates']);
        Route::get('/districts/{state_id}', [\App\Http\Controllers\Api\VendorApiController::class, 'getDistricts']);

        // Campaigns
        Route::get('/campaigns', [\App\Http\Controllers\Api\Vendor\BrandCampaignController::class, 'index']);
        Route::post('/campaigns', [\App\Http\Controllers\Api\Vendor\BrandCampaignController::class, 'store']);
        Route::get('/campaigns/{id}', [\App\Http\Controllers\Api\Vendor\BrandCampaignController::class, 'show']);
        Route::put('/campaigns/{id}', [\App\Http\Controllers\Api\Vendor\BrandCampaignController::class, 'update']);

        // Proposals
        Route::get('/proposals', [\App\Http\Controllers\Api\Vendor\BrandProposalController::class, 'index']);
        Route::patch('/proposals/{id}/status', [\App\Http\Controllers\Api\Vendor\BrandProposalController::class, 'updateStatus']);

        // Chat
        Route::get('/chat/conversations', [\App\Http\Controllers\Api\ChatController::class, 'getConversations']);
        Route::get('/chat/conversations/{id}/messages', [\App\Http\Controllers\Api\ChatController::class, 'getMessages']);
        Route::post('/chat/messages', [\App\Http\Controllers\Api\ChatController::class, 'sendMessage']);

        // Contracts & Escrow
        Route::post('/contracts', [\App\Http\Controllers\Api\Vendor\BrandContractController::class, 'createContract']);
        Route::patch('/contracts/{id}/release', [\App\Http\Controllers\Api\Vendor\BrandContractController::class, 'releaseFunds']);
    });

    // ==================== ADMIN AUTH ====================
    Route::prefix('admin/auth')->group(function () {
        Route::post('/login', [\App\Http\Controllers\Api\Auth\AdminAuthApiController::class, 'login']);

        Route::middleware('auth:admin_sanctum')->group(function () {
            Route::post('/logout', [\App\Http\Controllers\Api\Auth\AdminAuthApiController::class, 'logout']);
            Route::get('/me', [\App\Http\Controllers\Api\Auth\AdminAuthApiController::class, 'me']);
        });
    });

    // ==================== ADMIN PROTECTED ====================
    Route::prefix('admin')->group(function () {
        // Vendors
        Route::get('/vendors', [\App\Http\Controllers\Api\Admin\AdminVendorApiController::class, 'index']);
        Route::post('/vendors', [\App\Http\Controllers\Api\Admin\AdminVendorApiController::class, 'store']);
        Route::put('/vendors/{id}', [\App\Http\Controllers\Api\Admin\AdminVendorApiController::class, 'update']);
        Route::delete('/vendors/{id}', [\App\Http\Controllers\Api\Admin\AdminVendorApiController::class, 'destroy']);
        Route::patch('/vendors/{id}/status', [\App\Http\Controllers\Api\Admin\AdminVendorApiController::class, 'changeStatus']);

        // Users
        Route::get('/users', [\App\Http\Controllers\Api\Admin\AdminUserApiController::class, 'index']);

        // Admins
        Route::get('/admins', [\App\Http\Controllers\Api\Admin\AdminUserApiController::class, 'admins']);

        // Categories
        Route::get('/categories', [\App\Http\Controllers\Api\Admin\AdminCategoryApiController::class, 'index']);
        Route::post('/categories', [\App\Http\Controllers\Api\Admin\AdminCategoryApiController::class, 'store']);
        Route::post('/categories/{id}', [\App\Http\Controllers\Api\Admin\AdminCategoryApiController::class, 'update']); // POST with _method=PUT for file upload
        Route::delete('/categories/{id}', [\App\Http\Controllers\Api\Admin\AdminCategoryApiController::class, 'destroy']);

        // Products
        Route::get('/products', [\App\Http\Controllers\Api\Admin\AdminProductApiController::class, 'index']);
        Route::post('/products', [\App\Http\Controllers\Api\Admin\AdminProductApiController::class, 'store']);
        Route::post('/products/{id}', [\App\Http\Controllers\Api\Admin\AdminProductApiController::class, 'update']);
        Route::delete('/products/{id}', [\App\Http\Controllers\Api\Admin\AdminProductApiController::class, 'destroy']);

        // Campaigns
        Route::get('/campaigns', [\App\Http\Controllers\Api\Admin\AdminCampaignApiController::class, 'index']);

        // Landing Pages
        Route::get('/landing-pages', [\App\Http\Controllers\Api\Admin\AdminLandingPageApiController::class, 'index']);
        Route::post('/landing-pages', [\App\Http\Controllers\Api\Admin\AdminLandingPageApiController::class, 'store']);
        Route::post('/landing-pages/{id}', [\App\Http\Controllers\Api\Admin\AdminLandingPageApiController::class, 'update']);
        Route::delete('/landing-pages/{id}', [\App\Http\Controllers\Api\Admin\AdminLandingPageApiController::class, 'destroy']);

        // Subscription Plans
        Route::get('/subscription-plans', [\App\Http\Controllers\Api\Admin\AdminSubscriptionPlanController::class, 'index']);
        Route::post('/subscription-plans', [\App\Http\Controllers\Api\Admin\AdminSubscriptionPlanController::class, 'store']);
        Route::put('/subscription-plans/{id}', [\App\Http\Controllers\Api\Admin\AdminSubscriptionPlanController::class, 'update']);
        Route::delete('/subscription-plans/{id}', [\App\Http\Controllers\Api\Admin\AdminSubscriptionPlanController::class, 'destroy']);

        // Blogs
        Route::get('/blogs', [\App\Http\Controllers\Api\Admin\AdminBlogApiController::class, 'index']);
        Route::post('/blogs', [\App\Http\Controllers\Api\Admin\AdminBlogApiController::class, 'store']);
        Route::post('/blogs/{id}', [\App\Http\Controllers\Api\Admin\AdminBlogApiController::class, 'update']);
        Route::delete('/blogs/{id}', [\App\Http\Controllers\Api\Admin\AdminBlogApiController::class, 'destroy']);
    });

    // ==================== PAYMENT ====================
    Route::middleware('auth:sanctum')->prefix('payment')->group(function () {
        Route::post('/razorpay/success', [\App\Http\Controllers\Api\PaymentApiController::class, 'razorpaySuccess']);
    });
});
