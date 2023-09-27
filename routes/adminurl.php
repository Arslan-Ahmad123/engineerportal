<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\adminController;

// ============Routes for all admin panels=================
Route::middleware(['isAdmin'])->prefix('admin')->group(function () {
    Route::get('/adminconformenge', [adminController::class, 'adminconformenge'])->name('adminconformenge');
    Route::get('/adminportal', [adminController::class, 'newadminportal'])->name('newadminportal');
    Route::get('/adminunregisenge', [adminController::class, 'adminunregisenge'])->name('adminunregisenge');
    Route::post('/aproveenge/{id}', [adminController::class, 'particularEngineer'])->name('aproveenge');
    Route::get('/clientpage', [adminController::class, 'clientpage'])->name('clientpage');
    Route::delete('/deletedata_category/{id}', [adminController::class, 'deletedata_category'])->name('deletedata_category');
    Route::delete('/deletedata_level/{id}', [adminController::class, 'deletedata_level'])->name('deletedata_level');
    Route::get('/fetch_categorydata/{id}', [adminController::class, 'fetch_categorydata'])->name('fetch_categorydata');
    Route::get('/fetch_leveldata/{id}', [adminController::class, 'fetch_leveldata'])->name('fetch_leveldata');
    Route::get('/fetch_packagedata/{id}', [adminController::class, 'fetch_packagedata'])->name('fetch_packagedata');
    // Route::get('/homepage',[adminController::class,'homepage'])->name('homepage');
    Route::post('/logout', [adminController::class, 'destroy'])->name('adminlogout');
    // Route::get('/adminportal',[adminController::class,'showadminpanel'])->name('adminpanel');
    Route::get('/registerengineerview', [adminController::class, 'registerengineer'])->name('registerengineerview');
    Route::get('/regisenge/{id}', [adminController::class, 'regisenge'])->name('regisenge');
    Route::post('/engrchangestatus/{id}', [adminController::class, 'engrChangeStatus'])->name('engrChangeStatus');
    Route::get('/registercategory', [adminController::class, 'registercategory'])->name('registercategory');
    Route::post('/saveengineercategory', [adminController::class, 'saveengineercategory'])->name('saveengineercategory');
    Route::post('/updatedata_category', [adminController::class, 'updatedata_category'])->name('updatedata_category');
    Route::post('/updatedata_level', [adminController::class, 'updatedata_level'])->name('updatedata_level');
    Route::get('/viewcategory', [adminController::class, 'viewcategory'])->name('viewcategory');
    Route::get('/createpackage', [adminController::class, 'createpackage'])->name('createpackage');
    Route::get('/createtask', [adminController::class, 'createtask'])->name('createtask');
    Route::get('/viewtasks', [adminController::class, 'viewtasks'])->name('viewtasks');
    Route::post('/newTask', [adminController::class, 'newTask'])->name('newTask');
    Route::post('/fetch_taskdata/{id}', [adminController::class, 'fetch_taskdata'])->name('fetch_taskdata');
    Route::post('/edit_task', [adminController::class, 'edit_task'])->name('edit_task');
    Route::get('/deltask/{id}', [adminController::class, 'del_task'])->name('del_task');
    Route::post('/deleteTask/{id}', [adminController::class, 'deleteTask'])->name('deleteTask');
    Route::get('/viewpackage', [adminController::class, 'viewpackage'])->name('viewpackage');
    Route::post('/savepackage', [adminController::class, 'savepackage'])->name('savepackage');
    Route::get('/viewsavepackage', [adminController::class, 'viewsavepackage'])->name('viewsavepackage');
    Route::post('/updatedata_package', [adminController::class, 'updatedata_package'])->name('updatedata_package');
    Route::delete('/deletedata_package/{id}', [adminController::class, 'deletedata_package'])->name('deletedata_package');
    Route::view('/createengr', 'adminpages.createengineer.createengrview')->name('createengr');
    Route::view('/viewallengineer', 'adminpages.viewallengr.viewallengr')->name('viewallengineer');
    Route::post('/admincreateengr', [adminController::class, 'admincreateengr'])->name('admincreateengr');
    Route::post('/editengrinfo/{id}', [adminController::class, 'editengrinfo'])->name('editengrinfo');
    Route::post('/deleteengr/{id}', [adminController::class, 'deleteengr'])->name('deleteengr');
    Route::post('/updateengrinfo', [adminController::class, 'updateengrinfo'])->name('updateengrinfo');
    Route::get('/getchatuseradmin', [adminController::class, 'getchatuseradmin'])->name('getchatuseradmin');
    Route::view('/adminchat', 'adminpages.adminchat.adminchatpage')->name('adminchat');
    Route::view('/levels/create', 'adminpages.engrlevel.level')->name('engr_level.create');
    Route::view('/levels', 'adminpages.engrlevelshow.level')->name('engr_level.show');
    Route::post('/level/store', [adminController::class, 'storeengrlevel'])->name('engr_level.store');
});
Route::get('/set_session_groupid', [adminController::class, 'set_session_groupid'])->name('set_session_groupid')->middleware('auth');
Route::get('/del_session_groupid', [adminController::class, 'del_session_groupid'])->name('del_session_groupid')->middleware('auth');
Route::get('/storemessage', [adminController::class, 'storemessage'])->name('storemessage')->middleware('auth');
// ============Routes for all admin panels=================