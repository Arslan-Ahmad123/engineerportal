<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Providers\RouteServiceProvider;
use App\Http\Controllers\engineerController;


// ============Routes for all engineer panels=================
Route::middleware(['isEngineer'])->prefix('engineer')->group(function () {
    // Route::get('/engineerportal',[engineerController::class,'showengineerpanel'])->name('engineerpanel');
    Route::post('/logout', [engineerController::class, 'destroy'])->name('engineerlogout');
    Route::get('/newengineerpanel', [engineerController::class, 'newengineerpanel'])->name('newengineerpanel');
    Route::get('/engappointment', [engineerController::class, 'engappointment'])->name('engappointment');
    Route::get('/engschedule', [engineerController::class, 'engschedule'])->name('engschedule');
    Route::get('/engclient', [engineerController::class, 'engclient'])->name('engclient');
    Route::get('/engclientprofile', [engineerController::class, 'engclientprofile'])->name('engclientprofile');
    Route::get('/enginvoice', [engineerController::class, 'enginvoice'])->name('enginvoice');
    Route::get('/engprofilesetting', [engineerController::class, 'engprofilesetting'])->name('engprofilesetting');
    Route::get('/engreviews', [engineerController::class, 'engreviews'])->name('engreviews');
    Route::get('/engrpackages', [engineerController::class, 'engrpackages'])->name('engrpackages');
    Route::get('replyengrcmt', [engineerController::class, 'replyengrcmt'])->name('replyengrcmt');
    // Route::get('/engehomepage',[engineerController::class,'engehomepage'])->name('engehomepage');
    Route::get('/engeconformemailpage', [engineerController::class, 'engeconformemailpage'])->name('engeconformemailpage');
    Route::get('/engerequest', [engineerController::class, 'engerequest'])->name('engerequest');
    Route::get('/getcomments', [engineerController::class, 'getcomments'])->name('getcomments');
    Route::get('/getchatuser', [engineerController::class, 'getchatuser'])->name('getchatuser');
    Route::get('/engrvideoconsult', [engineerController::class, 'engrvideores'])->name('engrvideoconsult');
    Route::post('/engineerreplyvideo', [engineerController::class, 'engineerreplyvideo'])->name('engineerreplyvideo');

    Route::view('engr_changepassword', 'engr_password.engrpasswordpage')->name('engr_changepassword');
    Route::post('engr_changepassword', [engineerController::class, 'engr_change_password']);
    Route::view('engr_profilesetting', 'engr_password.engrpasswordpage')->name('engr_profilesetting');
    Route::view('engrchat', 'engineerpage.engrchat.engrchatpage')->name('engrchat');
    Route::get('/fetchorderinfo/{id}', [engineerController::class, 'fetchorderinfo'])->name('fetchorderinfo');
    Route::get('/acceptappointment/{id}', [engineerController::class, 'acceptappointment'])->name('acceptappointment');
    Route::get('/cancelappointment/{id}', [engineerController::class, 'cancelappointment'])->name('cancelappointment');
    Route::post('/engrprofilesetting/{id?}', [engineerController::class, 'engrprofileupdate'])->name('engrprofileupdate');
    Route::view('engrbankdetail','userbankdetail.userbankdetail')->name("engrbankdetail");
    Route::post('engrbankdetail',[engineerController::class,'engrbankdetail1'])->name("engrbankdetail1");
    Route::post('purchasepackage',[engineerController::class,'purchasepackage'])->name("purchasepackage");
    Route::post('engrorderdetail',[engineerController::class,'engrorderdetail'])->name("engrorderdetail");
    Route::post('order_engr_confirm',[engineerController::class,'order_engr_confirm'])->name("order_engr_confirm");
    Route::post('order_engr_reject',[engineerController::class,'order_engr_reject'])->name("order_engr_reject");
    Route::post('engr_offer',[engineerController::class,'engr_offer'])->name("engr_offer");
    Route::get('engr_chat',[engineerController::class,'engr_chat'])->name("engrchat1");
    Route::post('get_chat_messages1',[engineerController::class,'get_chat_messages1'])->name("getchatmessages1");
    Route::post('engr_message',[engineerController::class,'engr_message'])->name("engrmessage");
    Route::post('engr_delete_chat_message',[engineerController::class,'engr_delete_chat_message'])->name("engrdeletechatmessage");
    Route::post('get_edit_chat_message1',[engineerController::class,'get_edit_chat_message1'])->name("geteditchatmessage1");
    Route::post('edit_engr_chat_message1',[engineerController::class,'edit_chat_message1'])->name("editchatmessage1");
});
// Route::view('engrdocs','conformdocs.conformdocs')->name('engrdocs');
Route::get('engrdocs', function () {
    if (Auth::check() && Auth::user()->role == 'enge') {
        if (Auth::user()->docsstatus ==  1) {
            if (Auth::user()->status == 0) {
                return redirect(RouteServiceProvider::ADMINSTATUS);
            } else {
                return redirect(RouteServiceProvider::ENGE);
            }
        } else {
            return view('conformdocs.conformdocs');
        }
    } else {
        return redirect()->back();
    }
})->name('engrdocs');
Route::post('/engrfetchmessage', [engineerController::class, 'engrfetchmessage'])->name('engrfetchmessage')->middleware('auth');
Route::post('/engrdocsmentation', [engineerController::class, 'engrdocsmentation'])->name('engrdocsmentation')->middleware('auth');
Route::get('/engregister', [engineerController::class, 'engregister'])->name('engregister')->middleware('Preventpage');
Route::get('/getallgroup', [engineerController::class, 'getallgroup'])->name('getallgroup')->middleware('auth');
Route::get('/getallgroupengr', [engineerController::class, 'getallgroupengr'])->name('getallgroupengr')->middleware('auth');

Route::get('/engrlogin', [engineerController::class, 'engrlogin'])->name('engrlogin');
Route::post('/conformemailenge', [engineerController::class, 'conformemailenge'])->name('conformemailenge');
Route::post('engrfetchmessagegroup', [engineerController::class, 'engrfetchmessagegroup'])->name('engrfetchmessagegroup')->middleware('auth');
// ============Routes for all engineer panels=================