<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CategoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/requests', [RequestController::class, 'index'])->name('requests.index');
Route::get('/requests/create', [RequestController::class, 'create'])->name('requests.create');
Route::post('/requests', [RequestController::class, 'store'])->name('requests.store');
Route::get('/requests/{citizenRequest}', [RequestController::class, 'show'])->name('requests.show');

/*
|--------------------------------------------------------------------------
| API Routes (for AJAX)
|--------------------------------------------------------------------------
*/

Route::prefix('api')->group(function () {
    // Categories
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{category}', [CategoryController::class, 'show']);

    // Requests
    Route::get('/requests', [RequestController::class, 'apiIndex']);
    Route::get('/statistics', [RequestController::class, 'statistics']);

    // Chat
    Route::post('/chat', [ChatController::class, 'send']);
    Route::get('/chat/history', [ChatController::class, 'history']);
    Route::get('/chat/quick-replies', [ChatController::class, 'quickReplies']);
});

// Auth Routes
Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/my-requests', [RequestController::class, 'myRequests'])->name('requests.my');
});

Route::get('/map', [HomeController::class, 'map'])->name('map');

// DEBUG ROUTE
Route::get('/debug-test', function () {
    try {
        echo "Testing Cache...\n";
        \Illuminate\Support\Facades\Cache::put('foo', 'bar', 10);
        echo "Cache Put: OK\n";
        echo "Cache Get: " . \Illuminate\Support\Facades\Cache::get('foo') . "\n";

        echo "Testing DB...\n";
        $msg = \App\Models\ChatMessage::create([
            'session_id' => 'debug-test',
            'message' => 'test',
            'is_bot' => true
        ]);
        echo "DB Create: OK (ID: {$msg->id})\n";

        echo "Testing Resource...\n";
        $resource = new \App\Http\Resources\ChatMessageResource($msg);
        $json = json_encode($resource->resolve());
        echo "Resource JSON: " . substr($json, 0, 50) . "...\n";

    } catch (\Exception $e) {
        echo "ERROR: " . $e->getMessage() . "\n";
        echo $e->getTraceAsString();
    }
});

// Admin Routes
Route::middleware([App\Http\Middleware\AdminMiddleware::class])->group(function () {
    Route::get('/admin/dashboard', [App\Http\Controllers\AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::put('/admin/requests/{citizenRequest}/status', [App\Http\Controllers\AdminController::class, 'updateStatus'])->name('admin.requests.status');
    Route::put('/admin/requests/{citizenRequest}/approve', [App\Http\Controllers\AdminController::class, 'toggleApproval'])->name('admin.requests.approve');
});
