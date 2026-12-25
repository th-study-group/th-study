<?php

use App\Http\Controllers\Mcp\McpApiController;
use App\Http\Controllers\Mcp\McpJwtAuthController;
use App\Http\Controllers\Mcp\McpOAuthController;
use App\Http\Controllers\Mcp\Tools\NoteCategoriesController;
use App\Http\Controllers\Mcp\Tools\NoteController;
use App\Http\Controllers\Mcp\Tools\NoteGroupController;
use App\Http\Controllers\Mcp\Tools\NoteTagController;
use App\Http\Controllers\Mcp\Tools\NoteTopicController;
use App\Http\Controllers\Mcp\Tools\TrafficLogController;
use App\Http\Controllers\Mcp\Tools\UserController;
use App\Http\Controllers\Mcp\Tools\DogDictionaryController;
use App\Http\Controllers\Mcp\Tools\AiDiaryController;
use App\Http\Controllers\Mcp\Tools\TrendingKeywordController;
use App\Http\Controllers\Mcp\Tools\BlogPublicationController;
use Illuminate\Support\Facades\Route;

Route::post('/oauth/token', [McpOAuthController::class, 'token'])
    ->name('mcp.oauth.token');

Route::post('/login', [McpJwtAuthController::class, 'login'])
     ->name('mcp.jwt.login');

Route::post('/refresh', [McpJwtAuthController::class, 'refresh'])
     ->name('mcp.jwt.refresh');

Route::middleware([
    'auth.mcp.jwt',
    'api.access.approved',
])->group(function () {
    Route::match(['GET', 'POST'], '/', [McpApiController::class, 'handle'])
        ->name('mcp.handle');
    
    Route::post('/tools/notes', [NoteController::class, 'index'])
        ->name('mcp.tools.note.index');
        
    Route::post('/tools/note-groups', [NoteGroupController::class, 'index'])
        ->name('mcp.tools.note-group.index');

    Route::post('/tools/note-categories', [NoteCategoriesController::class, 'index'])
        ->name('mcp.tools.note-category.index');

    Route::post('/tools/note-topics', [NoteTopicController::class, 'index'])
        ->name('mcp.tools.note-topic.index');

    Route::post('/tools/note-tags', [NoteTagController::class, 'index'])
        ->name('mcp.tools.note-tag.index');

    Route::post('/tools/users', [UserController::class, 'index'])
        ->name('mcp.tools.user.index');

    Route::post('/tools/access-logs', [TrafficLogController::class, 'getAccessLogs'])
        ->name('mcp.tools.traffic.access-log');

    Route::post('/tools/bot-access-logs', [TrafficLogController::class, 'getBotAccessLogs'])
        ->name('mcp.tools.traffic.bot-access-log');

    Route::post('tools/conversion-logs', [TrafficLogController::class, 'getConversionLogs'])
        ->name('mcp.tools.traffic.conversion-log');

    Route::post('tools/daily-page-stat-logs', [TrafficLogController::class, 'getDailyPageStatLogs'])
        ->name('mcp.tools.traffic.daily-page-stat-log');

    Route::post('/tools/dog-dictionaries', [DogDictionaryController::class, 'index'])
        ->name('mcp.tools.dog-dictionary.index');

    Route::post('/tools/dog-dictionaries/show/{idx}', [DogDictionaryController::class, 'show'])
        ->name('mcp.tools.dog-dictionary.show');

    Route::post('/tools/dog-dictionaries/store', [DogDictionaryController::class, 'store'])
        ->name('mcp.tools.dog-dictionary.store');

    Route::post('/tools/dog-dictionaries/bulk-store', [DogDictionaryController::class, 'bulkStore'])
        ->name('mcp.tools.dog-dictionary.bulk-store');

    Route::post('/tools/dog-dictionaries/update', [DogDictionaryController::class, 'update'])
        ->name('mcp.tools.dog-dictionary.update');

    Route::post('/tools/dog-dictionaries/destroy', [DogDictionaryController::class, 'destroy'])
        ->name('mcp.tools.dog-dictionary.destroy');

    Route::post('/tools/dog-dictionaries/link-note', [DogDictionaryController::class, 'linkNote'])
        ->name('mcp.tools.dog-dictionary.link-note');

    Route::post('/tools/dog-dictionaries/unlink-note', [DogDictionaryController::class, 'unlinkNote'])
        ->name('mcp.tools.dog-dictionary.unlink-note');

    Route::post('/tools/dog-dictionaries/history', [DogDictionaryController::class, 'history'])
        ->name('mcp.tools.dog-dictionary.history');

    Route::post('/tools/dog-dictionaries/notes', [DogDictionaryController::class, 'notes'])
        ->name('mcp.tools.dog-dictionary.notes');

    Route::post('/tools/dog-dictionaries/by-note', [DogDictionaryController::class, 'byNote'])
        ->name('mcp.tools.dog-dictionary.by-note');

    Route::post('/tools/ai-diaries', [AiDiaryController::class, 'index'])
        ->name('mcp.tools.ai-diary.index');

    Route::post('/tools/ai-diary-details', [AiDiaryController::class, 'details'])
        ->name('mcp.tools.ai-diary.detail.index');
    Route::post('/tools/ai-diaries/store', [AiDiaryController::class, 'store']);
    Route::post('/tools/ai-diaries/update', [AiDiaryController::class, 'update']);
    Route::post('/tools/ai-diaries/destroy', [AiDiaryController::class, 'destroy']);
    Route::post('/tools/ai-diary-details/store', [AiDiaryController::class, 'storeDetail']);
    Route::post('/tools/ai-diary-details/update', [AiDiaryController::class, 'updateDetail']);
    Route::post('/tools/ai-diary-details/destroy', [AiDiaryController::class, 'destroyDetail']);
    Route::post('/tools/ai-diary-details/map', [AiDiaryController::class, 'map']);
    Route::post('/tools/ai-diary-details/unmap', [AiDiaryController::class, 'unmap']);
    Route::post('/tools/ai-diary-history', [AiDiaryController::class, 'history']);

    Route::post('/tools/trending-keyword-groups', [TrendingKeywordController::class, 'groups'])
        ->name('mcp.tools.trending-keyword.group.index');
    Route::post('/tools/trending-keyword-groups/store', [TrendingKeywordController::class, 'storeGroup']);
    Route::post('/tools/trending-keyword-groups/update', [TrendingKeywordController::class, 'updateGroup']);
    Route::post('/tools/trending-keyword-groups/destroy', [TrendingKeywordController::class, 'destroyGroup']);

    Route::post('/tools/trending-keywords', [TrendingKeywordController::class, 'keywords'])
        ->name('mcp.tools.trending-keyword.index');
    Route::post('/tools/trending-keywords/store', [TrendingKeywordController::class, 'storeKeyword']);
    Route::post('/tools/trending-keywords/bulk-store', [TrendingKeywordController::class, 'bulkStoreKeyword']);
    Route::post('/tools/trending-keywords/update', [TrendingKeywordController::class, 'updateKeyword']);
    Route::post('/tools/trending-keywords/destroy', [TrendingKeywordController::class, 'destroyKeyword']);

    Route::post('/tools/blog-publications', [BlogPublicationController::class, 'index'])
        ->name('mcp.tools.blog-publication.index');
    Route::post('/tools/blog-publications/store', [BlogPublicationController::class, 'store']);
    Route::post('/tools/blog-publications/update', [BlogPublicationController::class, 'update']);
    Route::post('/tools/blog-publications/destroy', [BlogPublicationController::class, 'destroy']);
});
