<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\Institute;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\SupportChatController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public website
|--------------------------------------------------------------------------
*/
Route::controller(PublicController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/sports', 'games')->name('games.index');
    Route::get('/sports/{game}', 'game')->name('games.show');
    Route::get('/notifications', 'notices')->name('notices.index');
    Route::get('/news', 'news')->name('news.index');
    Route::get('/news/{news}', 'newsShow')->name('news.show');
    Route::get('/gallery', 'gallery')->name('gallery.index');
    Route::get('/gallery/{album}', 'album')->name('gallery.show');
    Route::get('/faqs', 'faqs')->name('faqs');
    Route::get('/spotlight', 'spotlight')->name('spotlight.index');
    Route::get('/spotlight/{athlete}', 'athlete')->name('spotlight.show');
    Route::get('/events', 'events')->name('events.index');
    Route::get('/ticker.json', 'ticker')->name('ticker');
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'contactStore')->middleware('throttle:5,1')->name('contact.store');
});

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
// Support chat widget (public, rate limited)
Route::prefix('support')->name('support.')->group(function () {
    Route::get('faq', [SupportChatController::class, 'faq'])->middleware('throttle:60,1')->name('faq');
    Route::post('chat', [SupportChatController::class, 'start'])->middleware('throttle:5,10')->name('start');
    Route::get('chat/{token}', [SupportChatController::class, 'messages'])->middleware('throttle:120,1')->name('messages');
    Route::post('chat/{token}', [SupportChatController::class, 'send'])->middleware('throttle:20,1')->name('send');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:30,1');
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:5,1');
    Route::get('/forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'email'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'reset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Shared (any signed-in user)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => redirect()->route(auth()->user()->dashboardRoute()))->name('dashboard');
    Route::get('/account', [ProfileController::class, 'edit'])->name('account.edit');
    Route::put('/account', [ProfileController::class, 'update'])->name('account.update');
    Route::put('/account/password', [ProfileController::class, 'password'])->name('account.password');

    Route::get('/inbox/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/inbox/notifications/{id}', [NotificationController::class, 'open'])->name('notifications.open');
    Route::post('/inbox/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');

    Route::get('/files/invitations/{invitation}/letter', [FileController::class, 'letter'])->name('files.letter');
    Route::get('/files/attachments/{attachment}', [FileController::class, 'attachment'])->name('files.attachment');
    Route::get('/files/reply-documents/{document}', [FileController::class, 'replyDocument'])->name('files.reply-document');
    Route::get('/files/players/{player}/photo', [FileController::class, 'playerPhoto'])->name('files.player-photo');
});

/*
|--------------------------------------------------------------------------
| FBISE Admin dashboard
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    // Institutes
    Route::get('institutes/import', [Admin\InstituteController::class, 'importForm'])->name('institutes.import');
    Route::post('institutes/import', [Admin\InstituteController::class, 'import'])->name('institutes.import.store');
    Route::get('institutes/import/template', [Admin\InstituteController::class, 'template'])->name('institutes.template');
    Route::get('institutes/export', [Admin\InstituteController::class, 'export'])->name('institutes.export');
    Route::post('institutes/{institute}/approve', [Admin\InstituteController::class, 'approve'])->name('institutes.approve');
    Route::post('institutes/{institute}/reject', [Admin\InstituteController::class, 'reject'])->name('institutes.reject');
    Route::post('institutes/{institute}/toggle', [Admin\InstituteController::class, 'toggle'])->name('institutes.toggle');
    Route::post('institutes/{institute}/login-link', [Admin\InstituteController::class, 'sendLoginLink'])->name('institutes.login-link');
    Route::resource('institutes', Admin\InstituteController::class)->except('destroy');

    // Games
    Route::post('games/{game}/running', [Admin\GameController::class, 'toggleRunning'])->name('games.running');
    Route::resource('games', Admin\GameController::class)->except('destroy');

    // Invitations
    Route::get('invitations/recipient-count', [Admin\InvitationController::class, 'recipientCount'])->name('invitations.recipient-count');
    Route::post('invitations/{invitation}/publish', [Admin\InvitationController::class, 'publish'])->name('invitations.publish');
    Route::post('invitations/{invitation}/extend', [Admin\InvitationController::class, 'extend'])->name('invitations.extend');
    Route::get('invitations/{invitation}/tracking', [Admin\InvitationController::class, 'tracking'])->name('invitations.tracking');
    Route::post('invitations/{invitation}/remind', [Admin\InvitationController::class, 'remind'])->name('invitations.remind');
    Route::get('invitations/{invitation}/pdf', [Admin\InvitationController::class, 'pdf'])->name('invitations.pdf');
    Route::get('invitations/{invitation}/selections', [Admin\ReplyController::class, 'selections'])->name('invitations.selections');
    Route::get('invitations/{invitation}/selections/export', [Admin\ReplyController::class, 'selectionsExport'])->name('invitations.selections.export');
    Route::resource('invitations', Admin\InvitationController::class);

    // Replies, review and team selection
    Route::get('replies', [Admin\ReplyController::class, 'index'])->name('replies.index');
    Route::get('replies/{reply}', [Admin\ReplyController::class, 'show'])->name('replies.show');
    Route::post('replies/{reply}/review', [Admin\ReplyController::class, 'review'])->name('replies.review');
    Route::post('replies/{reply}/select', [Admin\ReplyController::class, 'select'])->name('replies.select');
    Route::post('replies/{reply}/unselect', [Admin\ReplyController::class, 'unselect'])->name('replies.unselect');
    Route::get('replies/{reply}/letter', [Admin\ReplyController::class, 'letter'])->name('replies.letter');

    // Queries
    Route::get('queries', [Admin\QueryController::class, 'index'])->name('queries.index');
    Route::get('queries/{query}', [Admin\QueryController::class, 'show'])->name('queries.show');
    Route::post('queries/{query}/reply', [Admin\QueryController::class, 'reply'])->name('queries.reply');

    // Content
    Route::resource('news', Admin\NewsController::class)->except('show');
    Route::resource('faqs', Admin\FaqController::class)->except('show');
    Route::post('gallery/{gallery}/media', [Admin\GalleryController::class, 'upload'])->name('gallery.upload');
    Route::delete('gallery/media/{media}', [Admin\GalleryController::class, 'removeMedia'])->name('gallery.media.destroy');
    Route::resource('gallery', Admin\GalleryController::class);
    Route::get('contact-messages', [Admin\ContactMessageController::class, 'index'])->name('contact-messages.index');
    Route::resource('athletes', Admin\AthleteController::class)->except('show');
    Route::resource('events', Admin\SportEventController::class)->except('show');
    Route::get('support', [Admin\SupportChatController::class, 'index'])->name('support.index');
    Route::get('support/{chat}', [Admin\SupportChatController::class, 'show'])->name('support.show');
    Route::get('support/{chat}/poll', [Admin\SupportChatController::class, 'poll'])->name('support.poll');
    Route::post('support/{chat}/reply', [Admin\SupportChatController::class, 'reply'])->name('support.reply');
    Route::post('support/{chat}/close', [Admin\SupportChatController::class, 'close'])->name('support.close');
    Route::post('contact-messages/{message}/read', [Admin\ContactMessageController::class, 'read'])->name('contact-messages.read');

    // Reports, logs, settings
    Route::get('reports', [Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/export', [Admin\ReportController::class, 'export'])->name('reports.export');
    Route::get('activity-logs', [Admin\AuditLogController::class, 'index'])->name('audit.index');
    Route::get('settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');

    // Super Admin: administrator accounts
    Route::middleware('role:super_admin')->group(function () {
        Route::get('users', [Admin\AdminUserController::class, 'index'])->name('users.index');
        Route::get('users/create', [Admin\AdminUserController::class, 'create'])->name('users.create');
        Route::post('users', [Admin\AdminUserController::class, 'store'])->name('users.store');
        Route::post('users/{user}/toggle', [Admin\AdminUserController::class, 'toggle'])->name('users.toggle');
    });
});

/*
|--------------------------------------------------------------------------
| Institute dashboard
|--------------------------------------------------------------------------
*/
Route::prefix('institute')->name('institute.')->middleware(['auth', 'role:institute'])->group(function () {
    Route::get('/', Institute\DashboardController::class)->name('dashboard');
    Route::get('profile', [Institute\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [Institute\ProfileController::class, 'update'])->name('profile.update');

    Route::resource('players', Institute\PlayerController::class);
    Route::resource('teams', Institute\TeamController::class)->except('show');

    Route::get('invitations', [Institute\InvitationController::class, 'index'])->name('invitations.index');
    Route::get('invitations/{invitation}', [Institute\InvitationController::class, 'show'])->name('invitations.show');
    Route::get('invitations/{invitation}/reply', [Institute\ReplyController::class, 'show'])->name('replies.show');
    Route::post('invitations/{invitation}/reply', [Institute\ReplyController::class, 'save'])->name('replies.save');
    Route::get('invitations/{invitation}/acknowledgement', [Institute\ReplyController::class, 'acknowledgement'])->name('replies.acknowledgement');
    Route::get('submissions', [Institute\ReplyController::class, 'history'])->name('replies.history');
    Route::get('selection-letters', [Institute\ReplyController::class, 'selections'])->name('selections.index');
    Route::get('selection-letters/{reply}', [Institute\ReplyController::class, 'selectionLetter'])->name('selections.letter');

    Route::get('queries', [Institute\QueryController::class, 'index'])->name('queries.index');
    Route::get('queries/new', [Institute\QueryController::class, 'createGeneral'])->name('queries.new');
    Route::post('queries', [Institute\QueryController::class, 'storeGeneral'])->name('queries.store-general');
    Route::get('invitations/{invitation}/queries/create', [Institute\QueryController::class, 'create'])->name('queries.create');
    Route::post('invitations/{invitation}/queries', [Institute\QueryController::class, 'store'])->name('queries.store');
    Route::get('queries/{query}', [Institute\QueryController::class, 'show'])->name('queries.show');
    Route::post('queries/{query}/reply', [Institute\QueryController::class, 'reply'])->name('queries.reply');
});
