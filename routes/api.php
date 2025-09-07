<?php

use App\Http\Controllers\Api\PlanController;
use App\Http\Controllers\Api\PujaController;
use App\Http\Controllers\Api\TempleController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PujariController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\UsersController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SadhuController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
//******************/ Users



Route::prefix('user')->group(function () {
    // Common
    Route::post('registerUser', [UsersController::class, 'registerUser'])->middleware('checkHeader');
    Route::post('fetchBanners', [UsersController::class, 'fetchBanners'])->middleware('checkHeader');
    Route::post('fetchServicesByCategory', [UsersController::class, 'fetchServicesByCategory'])->middleware('checkHeader');
    
    Route::post('updateUserDetails', [UsersController::class, 'updateUserDetails'])->middleware('checkHeader');
    Route::post('deleteUserAccount', [UsersController::class, 'deleteUserAccount'])->middleware('checkHeader');
    Route::post('fetchMyUserDetails', [UsersController::class, 'fetchMyUserDetails'])->middleware('checkHeader');
    Route::post('addPatient', [UsersController::class, 'addPatient'])->middleware('checkHeader');
    Route::post('editPatient', [UsersController::class, 'editPatient'])->middleware('checkHeader');
    Route::post('deletePatient', [UsersController::class, 'deletePatient'])->middleware('checkHeader');
    Route::post('fetchPatients', [UsersController::class, 'fetchPatients'])->middleware('checkHeader');
    Route::post('fetchFavoriteDoctors', [UsersController::class, 'fetchFavoriteDoctors'])->middleware('checkHeader');
    Route::post('fetchHomePageData', [UsersController::class, 'fetchHomePageData']);
    Route::post('searchDoctor', [DoctorController::class, 'searchDoctor'])->middleware('checkHeader');
    Route::post('fetchDoctorProfile', [DoctorController::class, 'fetchDoctorProfile']);
    Route::post('fetchDoctorReviews', [DoctorController::class, 'fetchDoctorReviews'])->middleware('checkHeader');
    Route::post('logOut', [UsersController::class, 'logOut'])->middleware('checkHeader');

    // Wallet
    Route::post('addMoneyToUserWallet', [UsersController::class, 'addMoneyToUserWallet'])->middleware('checkHeader');
    Route::post('fetchWalletStatement', [UsersController::class, 'fetchWalletStatement'])->middleware('checkHeader');
    Route::post('submitUserWithdrawRequest', [UsersController::class, 'submitUserWithdrawRequest'])->middleware('checkHeader');
    Route::post('fetchUserWithdrawRequests', [UsersController::class, 'fetchUserWithdrawRequests'])->middleware('checkHeader');

    // Appointments
    Route::post('fetchAcceptedPendingAppointmentsOfDoctorByDate', [AppointmentController::class, 'fetchAcceptedPendingAppointmentsOfDoctorByDate'])->middleware('checkHeader');
    Route::post('fetchCoupons', [AppointmentController::class, 'fetchCoupons'])->middleware('checkHeader');
    Route::post('addAppointment', [AppointmentController::class, 'addAppointment'])->middleware('checkHeader');
    Route::post('processPayment', [AppointmentController::class, 'processPayment'])->middleware('checkHeader');
    Route::post('addPayment', [AppointmentController::class, 'addPayment'])->middleware('checkHeader');
    Route::post('rescheduleAppointment', [AppointmentController::class, 'rescheduleAppointment'])->middleware('checkHeader');
    Route::post('cancelAppointment', [AppointmentController::class, 'cancelAppointment'])->middleware('checkHeader');
    Route::post('fetchAppointmentDetails', [AppointmentController::class, 'fetchAppointmentDetails'])->middleware('checkHeader');
    Route::post('addRating', [AppointmentController::class, 'addRating'])->middleware('checkHeader');
    Route::post('fetchMyPrescriptions', [AppointmentController::class, 'fetchMyPrescriptions'])->middleware('checkHeader');
    Route::post('fetchMyAppointments', [AppointmentController::class, 'fetchMyAppointments'])->middleware('checkHeader');

    // Notification
    Route::post('fetchNotification', [UsersController::class, 'fetchNotification'])->middleware('checkHeader');
    Route::get('TEST_sendNotificationToUser', [UsersController::class, 'TEST_sendNotificationToUser']);
});


//******************/ Doctor


Route::post('experience-details', [PujariController::class,'savePujariWorkExperience']);

// Route::post('userdashboarddata', [DoctorController::class, 'userdashboarddata']);

Route::post('dashboardData', [DoctorController::class, 'dashboardData'])->middleware('checkHeader');
Route::post('doctorRegistration', [DoctorController::class, 'doctorRegistration'])->middleware('checkHeader');
Route::post('updateDoctorDetails', [DoctorController::class, 'updateDoctorDetails'])->middleware('checkHeader');
Route::post('deleteDoctorAccount', [DoctorController::class, 'deleteDoctorAccount'])->middleware('checkHeader');
Route::post('logOutDoctor', [DoctorController::class, 'logOutDoctor'])->middleware('checkHeader');
Route::post('fetchDoctorCategories', [DoctorController::class, 'fetchDoctorCategories'])->middleware('checkHeader');
Route::post('fetchDoctorCategory', [DoctorController::class, 'fetchDoctorCategories']);
Route::post('fetchDoctorReviews', [DoctorController::class, 'fetchDoctorReviews'])->middleware('checkHeader');
Route::post('suggestDoctorCategory', [DoctorController::class, 'suggestDoctorCategory'])->middleware('checkHeader');
Route::post('fetchDoctorNotifications', [DoctorController::class, 'fetchDoctorNotifications'])->middleware('checkHeader');
Route::post('fetchMyDoctorProfile', [DoctorController::class, 'fetchMyDoctorProfile'])->middleware('checkHeader');
Route::post('addEditService', [DoctorController::class, 'addEditService'])->middleware('checkHeader');
Route::post('addEditServiceToPujari', [ServicesController::class, 'addEditServiceToPujari'])->middleware('checkHeader');
Route::post('addEditAwards', [DoctorController::class, 'addEditAwards'])->middleware('checkHeader');
Route::post('addEditExpertise', [DoctorController::class, 'addEditExpertise'])->middleware('checkHeader');
Route::post('addEditExperience', [DoctorController::class, 'addEditExperience'])->middleware('checkHeader');
Route::post('addEditServiceLocations', [DoctorController::class, 'addEditServiceLocations'])->middleware('checkHeader');
Route::post('addAppointmentSlots', [DoctorController::class, 'addAppointmentSlots'])->middleware('checkHeader');
Route::post('manageDrBankAccount', [DoctorController::class, 'manageDrBankAccount'])->middleware('checkHeader');
Route::post('deleteAppointmentSlot', [DoctorController::class, 'deleteAppointmentSlot'])->middleware('checkHeader');
Route::post('addHoliday', [DoctorController::class, 'addHoliday'])->middleware('checkHeader');
Route::post('deleteHoliday', [DoctorController::class, 'deleteHoliday'])->middleware('checkHeader');
Route::post('fetchFaqCats', [DoctorController::class, 'fetchFaqCats'])->middleware('checkHeader');
Route::post('fetchUserDetails', [DoctorController::class, 'fetchUserDetails'])->middleware('checkHeader');
Route::post('checkMobileNumberExists', [DoctorController::class, 'checkMobileNumberExists'])->middleware('checkHeader');
Route::post('fetchServices', [ServicesController::class, 'fetchServices']);

// Appointments
Route::post('fetchAppointmentRequests', [AppointmentController::class, 'fetchAppointmentRequests'])->middleware('checkHeader');
Route::post('fetchAppointmentDetails', [AppointmentController::class, 'fetchAppointmentDetails'])->middleware('checkHeader');
Route::post('fetchAcceptedAppointsByDate', [AppointmentController::class, 'fetchAcceptedAppointsByDate'])->middleware('checkHeader');
Route::post('acceptAppointment', [AppointmentController::class, 'acceptAppointment'])->middleware('checkHeader');
Route::post('declineAppointment', [AppointmentController::class, 'declineAppointment'])->middleware('checkHeader');
Route::post('addPrescription', [AppointmentController::class, 'addPrescription'])->middleware('checkHeader');
Route::post('editPrescription', [AppointmentController::class, 'editPrescription'])->middleware('checkHeader');
Route::post('completeAppointment', [AppointmentController::class, 'completeAppointment'])->middleware('checkHeader');
Route::post('fetchAppointmentHistory', [AppointmentController::class, 'fetchAppointmentHistory'])->middleware('checkHeader');

Route::post('location-details', [PujariController::class,'savPujariLocation'])->middleware('checkHeader');
Route::post('cummunity-details', [PujariController::class,'savePujariCommunity'])->middleware('checkHeader');
Route::post('pujarilanguage-details', [PujariController::class,'savePujariLanguages'])->middleware('checkHeader');

Route::post('/bank', [PujariController::class, 'bankdetails']);
Route::post('/bio', [PujariController::class, 'bio']);
Route::post('/gallery', [PujariController::class, 'gallery']);
Route::post('/awards', [PujariController::class, 'awards']);
Route::post('user/like-pujari', [PujariController::class,'likePujari']);
Route::post('/dislike-pujari', [PujariController::class,'unlikePujari']);
Route::get('/liked-users/{id}', [PujariController::class,'getLikedUsers']);
Route::post('/cashfree/token', [SubscriptionController::class, 'generateToken']);
Route::post('/cashfree/token/test', [SubscriptionController::class, 'generateTokenForTest']);


Route::get('/pujaribank/{pujari_id}', [PujariController::class, 'getBankDetailsApi']);
Route::get('/pujaribio/{pujari_id}', [PujariController::class, 'getBioApi']);
Route::get('/pujarigallery/{pujari_id}', [PujariController::class, 'getGalleryApi']);
Route::get('/pujariawards/{pujari_id}', [PujariController::class, 'getAwardsApi']);

Route::get('get-communitydetails/{id}', [PujariController::class,'getPujariCommunity'])->middleware('checkHeader');
Route::get('get-pujari-location/{id}', [PujariController::class, 'getPujariLocation']);
Route::get('get-pujari-languages/{id}', [PujariController::class, 'getPujariLanguages'])->middleware('checkHeader');
Route::get('get-pujari-work-experience/{id}', [PujariController::class, 'getPujariWorkExperience']);
Route::post('save-spiritual-qualification', [PujariController::class, 'savePujariSpiritualQualification'])->middleware('checkHeader');
Route::get('get-spiritual-qualification/{id}', [PujariController::class, 'getPujariSpiritualQualification']);


Route::post('delete-award-file', [PujariController::class, 'awardfiledelete']);
Route::post('delete-image-gallery', [PujariController::class, 'galleryimagedelete']);

// Wallet
Route::post('fetchDoctorWalletStatement', [AppointmentController::class, 'fetchDoctorWalletStatement'])->middleware('checkHeader');
Route::post('fetchDoctorEarningHistory', [AppointmentController::class, 'fetchDoctorEarningHistory'])->middleware('checkHeader');
Route::post('submitDoctorWithdrawRequest', [AppointmentController::class, 'submitDoctorWithdrawRequest'])->middleware('checkHeader');
Route::post('fetchDoctorPayoutHistory', [AppointmentController::class, 'fetchDoctorPayoutHistory'])->middleware('checkHeader');

// Settings
Route::post('fetchGlobalSettings', [SettingsController::class, 'fetchGlobalSettings'])->middleware('checkHeader');
Route::post('pushNotificationToSingleUser', [SettingsController::class, 'pushNotificationToSingleUser'])->middleware('checkHeader');

Route::post('suggestServices', [ServicesController::class, 'suggestServices'])->middleware('checkHeader');
Route::post('uploadFileGivePath', [SettingsController::class, 'uploadFileGivePath'])->middleware('checkHeader');
Route::post('generateAgoraToken', [SettingsController::class, 'generateAgoraToken'])->middleware('checkHeader');


Route::post('fetchSubscriptions', [\App\Http\Controllers\DoctorSubscriptionController::class, 'fetchSubscriptions']);
Route::post('fetchDoctorSubscriptions', [\App\Http\Controllers\DoctorSubscriptionController::class, 'fetchDoctorSubscriptions'])->middleware('checkHeader');
Route::post('updateSubscriptionData', [\App\Http\Controllers\DoctorSubscriptionController::class, 'updateSubscriptionData'])->middleware('checkHeader');
Route::post('transaction-details', [\App\Http\Controllers\DoctorSubscriptionController::class, 'sendTransactionDetails']);

Route::post('subscriptions-details', [\App\Http\Controllers\SubscriptionController::class, 'subscriptiontransactions']);
Route::get('checksubscription/{user_id}', [\App\Http\Controllers\SubscriptionController::class, 'checksubscription']);
Route::get('user/sadhusinfo', [SadhuController::class, 'sadhusinfo']);

Route::post('fetchservices-bycategory', [UsersController::class, 'fetchServicesByCategory']);



// Route::post('home-page-data', [UsersController::class, 'fetchHomePageData']);


Route::apiResource('temples', TempleController::class);

Route::get('/amenities',[TempleController::class, 'amenities']);
Route::post('{templeId}/amenities', [TempleController::class, 'amenitiesStore']);
Route::put('amenities/{id}', [TempleController::class, 'amenitiesUpdate']);
Route::delete('amenities/{id}', [TempleController::class, 'amenitiesDestroy']);

Route::get('{templeId}/teams', [TempleController::class, 'listTeamsApi']);
Route::post('{templeId}/teams', [TempleController::class, 'storeTeamApi']);
Route::put('teams/{id}', [TempleController::class, 'updateTeamApi']);
Route::delete('teams/{id}', [TempleController::class, 'deleteTeamApi']);


Route::get('{templeId}/deities', [TempleController::class, 'listDeitiesApi']);
Route::post('{templeId}/deities', [TempleController::class, 'storeDeityApi']);
Route::put('deities/{id}', [TempleController::class, 'updateDeityApi']);
Route::delete('deities/{id}', [TempleController::class, 'deleteDeityApi']);

Route::apiResource('plans', PlanController::class);
Route::apiResource('pujas', PujaController::class);

