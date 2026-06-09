<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Response;

Route::get('/', [DashboardController::class, 'index']);

Route::get('/tutor-docs', function () {
    $path = base_path('LARAVEL_FINANCE_TUTOR.md');
    if (!file_exists($path)) {
        abort(404);
    }

    $content = file_get_contents($path);
    // Very simple markdown to html conversion for this demo
    $html = "<html><head><script src='https://cdn.tailwindcss.com'></script></head><body class='p-12 prose lg:prose-xl mx-auto'><a href='/' class='text-blue-500 mb-4 block'>← Back to Dashboard</a>" .
            nl2br(htmlspecialchars($content)) .
            "</body></html>";

    return Response::make($html);
});
