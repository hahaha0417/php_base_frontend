<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\Index\Index_Controller as Backend_Index_Index_Controller;
use App\Http\Controllers\Backend\Table\Index_Controller as Backend_Table_Index_Controller;
use App\Http\Controllers\Backend\Permission\Index_Controller as Backend_Permission_Index_Controller;
use App\Http\Controllers\Backend\Backup\Base\Index_Controller as Backend_Backup_Base_Index_Controller;
use App\Http\Controllers\Backend\Schedule\Index_Controller as Backend_Schedule_Index_Controller;
use App\Http\Controllers\Backend\Queue\Index_Controller as Backend_Queue_Index_Controller;




// Route::get('/', function () {
//     return view('welcome');
// });

// Route::prefix('')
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

Route::prefix('backend')
    ->middleware([
        // '',
    ])->group(function () {
    Route::get('/', [Backend_Index_Index_Controller::class, "Index"]);
    Route::get('/login', [Backend_Index_Index_Controller::class, "Login"]);
    
    // -----------------------------------------------------

});

Route::prefix('backend/table')
    ->middleware([
        // '',
    ])->group(function () {
    Route::get('/base', [Backend_Table_Index_Controller::class, "Base"]);
    Route::get('/base/edit/{id}', [Backend_Table_Index_Controller::class, "Edit"]);
    // 
    Route::get('/modal', [Backend_Table_Index_Controller::class, "Modal"]);

    // -----------------------------------------------------

});

Route::prefix('backend/permission')
    ->middleware([
        // '',
    ])->group(function () {
    Route::get('/', [Backend_Permission_Index_Controller::class, "Index"]);

    // -----------------------------------------------------

});

Route::get('/backend/schedule/base', [Backend_Schedule_Index_Controller::class, 'Base']);
Route::get('/backend/schedule/base/create', [Backend_Schedule_Index_Controller::class, 'Create']);
Route::get('/backend/schedule/base/monitor', [Backend_Schedule_Index_Controller::class, 'Monitor']);
Route::get('/backend/schedule/base/monitor/data', [Backend_Schedule_Index_Controller::class, 'MonitorData']);
Route::get('/backend/schedule/base/commands', [Backend_Schedule_Index_Controller::class, 'Commands']);
Route::post('/backend/schedule/base/commands', [Backend_Schedule_Index_Controller::class, 'ImportCommands']);
Route::delete('/backend/schedule/base/commands', [Backend_Schedule_Index_Controller::class, 'ClearCommands']);
Route::post('/backend/schedule/base/check-command', [Backend_Schedule_Index_Controller::class, 'CheckCommand']);
Route::post('/backend/schedule/base', [Backend_Schedule_Index_Controller::class, 'Save']);
Route::get('/backend/schedule/base/{id}/edit', [Backend_Schedule_Index_Controller::class, 'Edit']);
Route::put('/backend/schedule/base/{id}', [Backend_Schedule_Index_Controller::class, 'Save']);
Route::delete('/backend/schedule/base/{id}', [Backend_Schedule_Index_Controller::class, 'Delete']);
Route::post('/backend/schedule/base/{id}/unlock', [Backend_Schedule_Index_Controller::class, 'Unlock']);
Route::post('/backend/schedule/base/{id}/enabled', [Backend_Schedule_Index_Controller::class, 'SetEnabled']);

Route::get('/backend/queue/base/monitor', [Backend_Queue_Index_Controller::class, 'Monitor']);
Route::get('/backend/queue/base/monitor/data', [Backend_Queue_Index_Controller::class, 'MonitorData']);
Route::get('/backend/queue/base/lock', [Backend_Queue_Index_Controller::class, 'LockMonitor']);
Route::get('/backend/queue/base/lock/data', [Backend_Queue_Index_Controller::class, 'LockMonitorData']);
Route::post('/backend/queue/base/lock/unlock', [Backend_Queue_Index_Controller::class, 'UnlockCacheLock']);
Route::post('/backend/queue/base/lock/database/unlock', [Backend_Queue_Index_Controller::class, 'UnlockDatabaseLock']);

Route::prefix('backend/backup')
    ->middleware([
        // '',
    ])->group(function () {
    Route::get('/base', [Backend_Backup_Base_Index_Controller::class, "Index"]);

    // -----------------------------------------------------

});
