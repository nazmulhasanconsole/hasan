<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\SchemaController;
use App\Http\Controllers\Admin\InvestmentController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\DepositController;
use App\Http\Controllers\Admin\WithdrawalController;
use App\Http\Controllers\Admin\KycController;
use App\Http\Controllers\Admin\SupportTicketController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\PaymentGatewayController;
use App\Http\Controllers\Admin\UserRankingController;
use App\Http\Controllers\Admin\ReferralController;
use App\Http\Controllers\Admin\ReferralRankingController;
use App\Http\Controllers\Admin\CommissionSchemeController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\ThemeController;
use App\Http\Controllers\Admin\LanguageController;
use App\Http\Controllers\Admin\EmailTemplateController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\SubscriberController;
use App\Http\Controllers\Admin\LandingPageController;

use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\SchemaController as UserSchemaController;
use App\Http\Controllers\User\InvestmentController as UserInvestmentController;
use App\Http\Controllers\User\TransactionController as UserTransactionController;
use App\Http\Controllers\User\DepositController as UserDepositController;
use App\Http\Controllers\User\WithdrawalController as UserWithdrawalController;
use App\Http\Controllers\User\KycController as UserKycController;
use App\Http\Controllers\User\SupportTicketController as UserSupportTicketController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\ReferralController as UserReferralController;
use App\Http\Controllers\User\RankingController;
use App\Http\Controllers\User\WalletController;

use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\InstallerController;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\AdminLoginController;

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

// Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Installer Routes (public, without web cookie/session/CSRF middlewares)
Route::prefix('install')->name('install.')
    ->withoutMiddleware([
        EncryptCookies::class,
        AddQueuedCookiesToResponse::class,
        StartSession::class,
        ShareErrorsFromSession::class,
        VerifyCsrfToken::class,
    ])->group(function () {
    Route::get('/', [InstallerController::class, 'index'])->name('index');
    Route::get('/requirements', [InstallerController::class, 'requirements'])->name('requirements');
    Route::get('/env', [InstallerController::class, 'env'])->name('env');
    Route::post('/env', [InstallerController::class, 'saveEnv'])->name('env.save');
    Route::get('/migrate', [InstallerController::class, 'migrate'])->name('migrate');
    Route::post('/admin', [InstallerController::class, 'createAdmin'])->name('admin.save');
    Route::get('/finish', [InstallerController::class, 'finish'])->name('finish');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    
    Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/admin/login', [AdminLoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Admin Logout Route
Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout')->middleware('auth');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/statistics', [DashboardController::class, 'statistics'])->name('statistics');
    Route::get('/quick-actions', [DashboardController::class, 'quickActions'])->name('quick-actions');
    
    // Customers
    Route::resource('customers', CustomerController::class);
    Route::post('/customers/{customer}/login-as', [CustomerController::class, 'loginAs'])->name('customers.login-as');
    Route::post('/customers/{customer}/send-message', [CustomerController::class, 'sendMessage'])->name('customers.send-message');
    Route::post('/customers/{customer}/update-balance', [CustomerController::class, 'updateBalance'])->name('customers.update-balance');
    
    // Schemas
    Route::resource('schemas', SchemaController::class);
    Route::post('/schemas/{schema}/toggle-status', [SchemaController::class, 'toggleStatus'])->name('schemas.toggle-status');
    Route::post('/schemas/{schema}/toggle-featured', [SchemaController::class, 'toggleFeatured'])->name('schemas.toggle-featured');
    
    // Investments
    Route::resource('investments', InvestmentController::class);
    Route::post('/investments/{investment}/cancel', [InvestmentController::class, 'cancel'])->name('investments.cancel');
    Route::post('/investments/{investment}/pause', [InvestmentController::class, 'pause'])->name('investments.pause');
    Route::post('/investments/{investment}/resume', [InvestmentController::class, 'resume'])->name('investments.resume');
    
    // Transactions
    Route::resource('transactions', TransactionController::class);
    
    // Deposits
    Route::resource('deposits', DepositController::class);
    Route::post('/deposits/{deposit}/approve', [DepositController::class, 'approve'])->name('deposits.approve');
    Route::post('/deposits/{deposit}/reject', [DepositController::class, 'reject'])->name('deposits.reject');
    
    // Withdrawals
    Route::resource('withdrawals', WithdrawalController::class);
    Route::post('/withdrawals/{withdrawal}/approve', [WithdrawalController::class, 'approve'])->name('withdrawals.approve');
    Route::post('/withdrawals/{withdrawal}/reject', [WithdrawalController::class, 'reject'])->name('withdrawals.reject');
    Route::post('/withdrawals/{withdrawal}/complete', [WithdrawalController::class, 'complete'])->name('withdrawals.complete');
    
    // KYC Management
    Route::resource('kyc', KycController::class);
    Route::post('/kyc/{kyc}/approve', [KycController::class, 'approve'])->name('kyc.approve');
    Route::post('/kyc/{kyc}/reject', [KycController::class, 'reject'])->name('kyc.reject');
    Route::get('/kyc/{kyc}/download/{documentType}', [KycController::class, 'downloadDocument'])->name('kyc.download');
    
    // Support Tickets
    Route::resource('tickets', SupportTicketController::class);
    Route::post('/tickets/{ticket}/reply', [SupportTicketController::class, 'reply'])->name('tickets.reply');
    // Gracefully handle accidental GET to reply URL by redirecting back to the ticket page
    Route::get('/tickets/{ticket}/reply', function ($ticket) {
        return redirect()->route('admin.tickets.show', $ticket);
    });
    Route::post('/tickets/{ticket}/assign', [SupportTicketController::class, 'assign'])->name('tickets.assign');
    Route::post('/tickets/{ticket}/close', [SupportTicketController::class, 'close'])->name('tickets.close');
    
    // Staff Management
    Route::resource('staff', StaffController::class);
    Route::resource('roles', RoleController::class);
    
    // Payment Gateways
    Route::resource('gateways', PaymentGatewayController::class);
    Route::post('/gateways/{gateway}/toggle-status', [PaymentGatewayController::class, 'toggleStatus'])->name('gateways.toggle-status');
    
    // User Rankings - put specific routes BEFORE resource to avoid collision with {ranking}
    Route::get('/rankings/approvals', [UserRankingController::class, 'approvals'])->name('rankings.approvals');
    Route::post('/rankings/approvals/{requestModel}/approve', [UserRankingController::class, 'approveRequest'])->name('rankings.approvals.approve');
    Route::post('/rankings/approvals/{requestModel}/reject', [UserRankingController::class, 'rejectRequest'])->name('rankings.approvals.reject');
    Route::post('/rankings/approvals/{requestModel}/cancel', [UserRankingController::class, 'cancelRequest'])->name('rankings.approvals.cancel');
    Route::resource('rankings', UserRankingController::class);
    Route::post('/rankings/create-badge', [UserRankingController::class, 'createBadge'])->name('rankings.create-badge');
    Route::post('/rankings/{ranking}/toggle-status', [UserRankingController::class, 'toggleStatus'])->name('rankings.toggle-status');
    Route::get('/rankings/leaderboard', [UserRankingController::class, 'leaderboard'])->name('rankings.leaderboard');
    Route::get('/rankings/badges', [UserRankingController::class, 'badges'])->name('rankings.badges');
    
    // Referrals
    Route::get('/referrals/overview', [ReferralController::class, 'overview'])->name('referrals.overview');
    Route::get('/referrals/tree', [ReferralController::class, 'tree'])->name('referrals.tree');
    Route::get('/referrals/bonuses', [ReferralController::class, 'bonuses'])->name('referrals.bonuses');
    Route::get('/referrals/settings', [ReferralController::class, 'settings'])->name('referrals.settings');
    Route::post('/referrals/create-bonus', [ReferralController::class, 'createBonus'])->name('referrals.create-bonus');
    Route::post('/referrals/update-settings', [ReferralController::class, 'updateReferralSettings'])->name('referrals.update-settings');
    Route::post('/referrals/export', [ReferralController::class, 'exportReferrals'])->name('referrals.export');
    Route::post('/referrals/bonuses/export', [ReferralController::class, 'exportBonuses'])->name('referrals.bonuses.export');
    Route::resource('referrals', ReferralController::class);

    // Referral Rankings CRUD
    Route::resource('referral-rankings', ReferralRankingController::class);
    Route::post('referral-rankings/{referralRanking}/toggle', [ReferralRankingController::class, 'toggle'])->name('referral-rankings.toggle');

    // Commission Schemes CRUD
    Route::resource('commissions', CommissionSchemeController::class)->parameters([
        'commissions' => 'commission'
    ]);
    Route::post('commissions/{commission}/toggle', [CommissionSchemeController::class, 'toggle'])->name('commissions.toggle');
    
    // Notifications
    Route::resource('notifications', NotificationController::class);
    Route::post('/notifications/send-bulk', [NotificationController::class, 'sendBulk'])->name('notifications.send-bulk');
    
    // Site Settings (specific routes BEFORE resource to avoid collision)
    Route::get('/settings/global', [SiteSettingController::class, 'global'])->name('settings.global');
    Route::get('/settings/cron', function() {
        $settings = \App\Models\SiteSetting::pluck('value','key');
        return view('admin.settings.cron', compact('settings'));
    })->name('settings.cron');
    Route::get('/settings/email', [SiteSettingController::class, 'email'])->name('settings.email');
    Route::get('/settings/plugins', [SiteSettingController::class, 'plugins'])->name('settings.plugins');
    Route::post('/settings/save', [SiteSettingController::class, 'save'])->name('settings.save');
    Route::post('/cron/run', function() {
        $cmd = request('command');
        if (!is_string($cmd) || !preg_match('/^php artisan [\w:\-]+/i', $cmd)) {
            return back()->with('error','Invalid command');
        }
        try {
            \Artisan::call(str_replace('php artisan ','',$cmd));
            return back()->with('success','Command executed: '.$cmd);
        } catch (\Throwable $e) {
            return back()->with('error','Command failed: '.$e->getMessage());
        }
    })->name('admin.cron.run');
    Route::resource('settings', SiteSettingController::class);
    
    // Theme Management
    Route::resource('themes', ThemeController::class);
    Route::post('/themes/{theme}/activate', [ThemeController::class, 'activate'])->name('themes.activate');
    Route::post('/themes/upload-html', [ThemeController::class, 'uploadHtml'])->name('themes.upload-html');
    
    // Language Settings
    Route::resource('languages', LanguageController::class);
    Route::post('/languages/{language}/set-default', [LanguageController::class, 'setDefault'])->name('languages.set-default');
    
    // Email Templates
    Route::resource('email-templates', EmailTemplateController::class);
    
    // Pages
    Route::resource('pages', PageController::class);
    
    // Subscribers
    Route::resource('subscribers', SubscriberController::class);
    Route::post('/subscribers/send-newsletter', [SubscriberController::class, 'sendNewsletter'])->name('subscribers.send-newsletter');
    
    // Landing Page
    Route::resource('landing-page', LandingPageController::class);
    Route::post('/landing-page/sections/{section}/update', [LandingPageController::class, 'updateSection'])->name('landing-page.sections.update');
});

// User Routes
Route::prefix('user')->name('user.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    
    // Schemas
    Route::get('/schemas', [UserSchemaController::class, 'index'])->name('schemas.index');
    Route::get('/schemas/{schema}', [UserSchemaController::class, 'show'])->name('schemas.show');
    Route::post('/schemas/{schema}/invest', [UserSchemaController::class, 'invest'])->name('schemas.invest');
    
    // Investments
    Route::resource('investments', UserInvestmentController::class);
    Route::patch('/investments/{investment}/cancel', [UserInvestmentController::class, 'cancel'])->name('investments.cancel');
    Route::patch('/investments/{investment}/pause', [UserInvestmentController::class, 'pause'])->name('investments.pause');
    Route::patch('/investments/{investment}/resume', [UserInvestmentController::class, 'resume'])->name('investments.resume');
    Route::post('/investments/{schema}', [UserInvestmentController::class, 'store'])->name('investments.store');
    
    // Transactions
    Route::get('/transactions', [UserTransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{transaction}', [UserTransactionController::class, 'show'])->name('transactions.show');
    Route::get('/transactions/export', [UserTransactionController::class, 'export'])->name('transactions.export');
    
    // Deposits
    Route::resource('deposits', UserDepositController::class);
    Route::post('/deposits/{deposit}/upload-proof', [UserDepositController::class, 'uploadProof'])->name('deposits.upload-proof');
    Route::patch('/deposits/{deposit}/cancel', [UserDepositController::class, 'cancel'])->name('deposits.cancel');
    Route::get('/deposits/{deposit}', [UserDepositController::class, 'show'])->name('deposits.show');
    
    // Withdrawals
    Route::resource('withdrawals', UserWithdrawalController::class);
    Route::post('/withdrawals/{withdrawal}/add-account', [UserWithdrawalController::class, 'addAccount'])->name('withdrawals.add-account');
    Route::patch('/withdrawals/{withdrawal}/cancel', [UserWithdrawalController::class, 'cancel'])->name('withdrawals.cancel');
    Route::get('/withdrawals/{withdrawal}', [UserWithdrawalController::class, 'show'])->name('withdrawals.show');
    
    // KYC
    Route::resource('kyc', UserKycController::class);
    Route::post('/kyc/upload-documents', [UserKycController::class, 'uploadDocuments'])->name('kyc.upload-documents');
    
    // Support Tickets
    Route::resource('tickets', UserSupportTicketController::class);
    Route::post('/tickets/{ticket}/reply', [UserSupportTicketController::class, 'reply'])->name('tickets.reply');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    
    // Referrals
    Route::get('/referrals', [UserReferralController::class, 'index'])->name('referrals.index');
    Route::get('/referrals/tree', [UserReferralController::class, 'tree'])->name('referrals.tree');
    Route::get('/referrals/earnings', [UserReferralController::class, 'earnings'])->name('referrals.earnings');
    
    // Rankings
    Route::get('/rankings', [RankingController::class, 'index'])->name('rankings.index');
    Route::get('/rankings/leaderboard', [RankingController::class, 'leaderboard'])->name('rankings.leaderboard');
    Route::get('/rankings/achievements', [RankingController::class, 'achievements'])->name('rankings.achievements');
    Route::post('/rankings/activate', [RankingController::class, 'activate'])->name('rankings.activate');
    Route::post('/rankings/request-approval', [RankingController::class, 'requestApproval'])->name('rankings.request-approval');
    
    // Wallet
    Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');
    Route::post('/wallet/exchange', [WalletController::class, 'exchange'])->name('wallet.exchange');
    Route::post('/wallet/transfer', [WalletController::class, 'transfer'])->name('wallet.transfer');
    Route::get('/wallet/history', [WalletController::class, 'history'])->name('wallet.history');
});

// Public Routes
Route::get('/about', function () {
    return view('frontend.about');
})->name('about');

Route::get('/contact', function () {
    return view('frontend.contact');
})->name('contact');

Route::get('/terms', function () {
    return view('frontend.terms');
})->name('terms');

Route::get('/privacy', function () {
    return view('frontend.privacy');
})->name('privacy');

// Newsletter Subscription
Route::post('/newsletter/subscribe', function () {
    // Newsletter subscription logic
})->name('newsletter.subscribe');
