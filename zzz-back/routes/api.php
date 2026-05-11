<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\FieldofWorkController;
use App\Http\Controllers\SideMenuBarController;
use App\Http\Controllers\BookingRecordsController;
use App\Http\Controllers\EspecializationController;
use App\Http\Controllers\InterestedController;
use App\Http\Controllers\PostingRecordsController;
use App\Http\Controllers\PriceRateController;
use App\Http\Controllers\RatingRecordsController;
use App\Http\Controllers\RatingTemplateController;
use App\Http\Controllers\ReportsTemplateController;
use App\Http\Controllers\RegisteredBookerUsersController;
use App\Http\Controllers\RegisteredWorkerUsersController;
use App\Http\Controllers\ReportRecordsController;
use App\Http\Controllers\SkillsController;
use App\Http\Controllers\WorkerProfileImagesController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:api')->group(function () {
    Route::get('/authenticated', function () {
        return true;
    });
});


Route::post('/login', [LoginController::class, 'login']);
Route::post('/registerWorker', [RegisteredWorkerUsersController::class, 'registerWorker']);
Route::post('/registerBooker', [RegisteredBookerUsersController::class, 'registerBooker']);

Route::get('/getallwork', [FieldofWorkController::class, 'getallwork']); // Needs to be outside because of registration

Route::middleware('auth:api')->group(function () {
    // Route::post('/authenticate', [LoginController::class, 'authenticate']);
    Route::post('/logout', [LoginController::class, 'logout']);
    // Route::post('/pusher/auth', [LoginController::class, 'auth']);

    Route::get('/getsidenav', [SideMenuBarController::class, 'getSideNav']);
    Route::post('/addfieldofwork', [FieldofWorkController::class, 'addfieldofwork']);
    Route::get('/getworkbyid', [FieldofWorkController::class, 'getworkbyid']);
    Route::put('/updatework', [FieldofWorkController::class, 'updatework']);
    Route::delete('/deletework', [FieldofWorkController::class, 'deletework']);

    // Worker's Image = I separated them but the query is still the same 
    Route::post('/uploadWorkerImage', [RegisteredWorkerUsersController::class, 'uploadWorkerImage']);
    Route::get('/getWorkerImage', [RegisteredWorkerUsersController::class, 'getWorkerImage']);
    Route::post('/editWorkerImage', [RegisteredWorkerUsersController::class, 'editWorkerImage']);
    // Booker's Image APIs
    Route::post('/uploadBookerImage', [RegisteredBookerUsersController::class, 'uploadBookerImage']);
    Route::get('/getBookerDetails', [RegisteredBookerUsersController::class, 'getBookerDetails']);
    // No need for get methods in the booker image, because the other controller fetch it 

    // Worker's Especialization APIs
    Route::post('/storeEspecialization', [EspecializationController::class, 'storeEspecialization']);
    Route::get('/getEspecialization', [EspecializationController::class, 'getEspecialization']);
    Route::post('/updateEspecialization', [EspecializationController::class, 'updateEspecialization']);
    Route::delete('/removeEspecialization', [EspecializationController::class, 'removeEspecialization']);

    // Booking APIs
    Route::get('/getOnlineWorkers', [BookingController::class, 'getOnlineWorkers']);
    Route::post('/updateLongLat', [RegisteredWorkerUsersController::class, 'updateLongLat']);

    Route::post('/initialBooking', [BookingRecordsController::class, 'initialBooking']); // Status 1 - Booking : Deprecated
    Route::get('/getBookerRecord', [BookingRecordsController::class, 'getBookerRecord']); // : Deprecated
    Route::get('/getWorkerRecord', [BookingRecordsController::class, 'getWorkerRecord']);

    Route::put('/updatePrice', [BookingRecordsController::class, 'updatePrice']); // : Deprecated
    Route::delete('/cancelBooking', [BookingRecordsController::class, 'cancelBooking']); // Status 4 and 5 - Cancellation of Booker and Decline of Worker : Deprecated
    Route::put('/acceptBooking', [BookingRecordsController::class, 'acceptBooking']); // Status 2 - Booking : Deprecated

    Route::put('/cancelBookingWorker', [BookingRecordsController::class, 'cancelBookingWorker']); // Status 6 - Booking : Deprecated
    Route::put('/doneBooking', [BookingRecordsController::class, 'doneBooking']); // Status 3 - Booking : Deprecated

    Route::post('/changeStatus', [BookingRecordsController::class, 'changeStatus']);

    // Report Templates APIs
    Route::post('/addReport', [ReportsTemplateController::class, 'addReport']);
    Route::get('/getAllReportTemplate', [ReportsTemplateController::class, 'getAllReportTemplate']);
    Route::put('/updateReport', [ReportsTemplateController::class, 'updateReport']);
    Route::delete('/deleteReport', [ReportsTemplateController::class, 'deleteReport']);

    // Rating Templates APIs
    Route::post('/addRating', [RatingTemplateController::class, 'addRating']);
    Route::get('/getAllRatingTemplate', [RatingTemplateController::class, 'getAllRatingTemplate']);
    Route::put('/updateRating', [RatingTemplateController::class, 'updateRating']);
    Route::delete('/deleteRating', [RatingTemplateController::class, 'deleteRating']);
    Route::post('/rateWorker', [RatingRecordsController::class, 'rateWorker']);

    // Rating Record APIs
    Route::get('/getRatingsAdmin', [RatingRecordsController::class, 'getRatingsAdmin']);
    Route::post('/searchbyRN', [RatingRecordsController::class, 'searchbyRN']); // not done yet
    Route::get('/getworkerRating', [RatingRecordsController::class, 'getworkerRating']); // not tested yet

    // Booking History APIs 
    Route::get('/workerHistory', [BookingController::class, 'workerHistory']);
    Route::get('/bookerHistory', [BookingController::class, 'bookerHistory']);

    // User Details
    Route::get('/getWorkerDetails', [RegisteredWorkerUsersController::class, 'getWorkerDetails']);
    Route::get('/getBookerDetails', [RegisteredBookerUsersController::class, 'getBookerDetails']);

    // Report User APIs
    Route::post('/fileReport', [ReportRecordsController::class, 'fileReport']);
    Route::get('/getAllReports', [ReportRecordsController::class, 'getAllReports']);

    // Job Posting APIs
    Route::post('/postAjob', [PostingRecordsController::class, 'postAjob']);
    Route::get('/getpostedJobs', [PostingRecordsController::class, 'getpostedJobs']);
    Route::delete('/deletepostedjob', [PostingRecordsController::class, 'deletepostedjob']);
    Route::post('/interested', [InterestedController::class, 'interested']);
    Route::get('/getInterested', [InterestedController::class, 'getInterested']);

    Route::post('/assignWorker', [PostingRecordsController::class, 'assignWorker']);
    Route::get('/getAssignedWorks', [PostingRecordsController::class, 'getAssignedWorks']);

    // Skills APIs
    Route::post('/addSkills', [SkillsController::class, 'addSkills']);
    Route::get('/getSkills', [SkillsController::class, 'getSkills']);
    Route::delete('/deleteSkill', [SkillsController::class, 'deleteSkill']);

    // Worker Especialization Profile
    Route::post('/createprofile', [WorkerProfileImagesController::class, 'createprofile']);
    Route::get('/getprofiles', [WorkerProfileImagesController::class, 'getprofiles']);
    Route::delete('/deleteimage', [WorkerProfileImagesController::class, 'deleteimage']);
    Route::get('/getWorkersProfile', [WorkerProfileImagesController::class, 'getWorkersProfile']);

    // Personal Info APIs
    Route::get('getpersonalinfo', [LoginController::class, 'getpersonalinfo']);

    // RatePrice of Workers
    Route::post('/insertRatePrice', [PriceRateController::class, 'insertRatePrice']);
    Route::get('/getRatePrice', [PriceRateController::class, 'getRatePrice']);
});
