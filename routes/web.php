<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\PujaController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\PujariController;
use App\Http\Controllers\SadhuController;
use App\Http\Controllers\TempleController;
use App\Http\Controllers\TempleServiceController;
use App\Models\TempleService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/linkstorage', function () {
    Artisan::call('storage:link');
});

Route::get('/clear-cache', function() {
     Artisan::call('optimize:clear');
     Artisan::call('view:clear');
    // return what you want
});

Route::get('/', [LoginController::class, 'login'])->name('/');
Route::post('login', [LoginController::class, 'checklogin'])->middleware(['checkLogin'])->name('login');
Route::get('index', [SettingsController::class, 'index'])->middleware(['checkLogin'])->name('index');
Route::get('logout', [LoginController::class, 'logout'])->middleware(['checkLogin'])->name('logout');

// Users
Route::get('users', [UsersController::class, 'users'])->middleware(['checkLogin'])->name('users');
Route::post('fetchUsersList', [UsersController::class, 'fetchUsersList'])->middleware(['checkLogin'])->name('fetchUsersList');
Route::get('blockUserFromAdmin/{id}', [UsersController::class, 'blockUserFromAdmin'])->middleware(['checkLogin'])->name('blockUserFromAdmin');
Route::get('unblockUserFromAdmin/{id}', [UsersController::class, 'unblockUserFromAdmin'])->middleware(['checkLogin'])->name('unblockUserFromAdmin');

// Doctors
Route::get('pujaris', [DoctorController::class, 'doctors'])->middleware(['checkLogin'])->name('doctors');
Route::post('fetchAllDoctorsList', [DoctorController::class, 'fetchAllDoctorsList'])->middleware(['checkLogin'])->name('fetchAllDoctorsList');
Route::post('fetchApprovedDoctorsList', [DoctorController::class, 'fetchApprovedDoctorsList'])->middleware(['checkLogin'])->name('fetchApprovedDoctorsList');
Route::post('fetchPendingDoctorsList', [DoctorController::class, 'fetchPendingDoctorsList'])->middleware(['checkLogin'])->name('fetchPendingDoctorsList');
Route::post('fetchBannedDoctorsList', [DoctorController::class, 'fetchBannedDoctorsList'])->middleware(['checkLogin'])->name('fetchBannedDoctorsList');

// Appointments
Route::get('appointments', [AppointmentController::class, 'appointments'])->middleware(['checkLogin'])->name('appointments');
Route::post('fetchAllAppointmentsList', [AppointmentController::class, 'fetchAllAppointmentsList'])->middleware(['checkLogin'])->name('fetchAllAppointmentsList');
Route::post('fetchPendingAppointmentsList', [AppointmentController::class, 'fetchPendingAppointmentsList'])->middleware(['checkLogin'])->name('fetchPendingAppointmentsList');
Route::post('fetchAcceptedAppointmentsList', [AppointmentController::class, 'fetchAcceptedAppointmentsList'])->middleware(['checkLogin'])->name('fetchAcceptedAppointmentsList');
Route::post('fetchCompletedAppointmentsList', [AppointmentController::class, 'fetchCompletedAppointmentsList'])->middleware(['checkLogin'])->name('fetchCompletedAppointmentsList');
Route::post('fetchCancelledAppointmentsList', [AppointmentController::class, 'fetchCancelledAppointmentsList'])->middleware(['checkLogin'])->name('fetchCancelledAppointmentsList');
Route::post('fetchDeclinedAppointmentsList', [AppointmentController::class, 'fetchDeclinedAppointmentsList'])->middleware(['checkLogin'])->name('fetchDeclinedAppointmentsList');

// View Appointment
Route::get('viewAppointment/{id}', [AppointmentController::class, 'viewAppointment'])->middleware(['checkLogin'])->name('viewAppointment');

// View Doctor
Route::get('viewPujariProfile/{id}', [DoctorController::class, 'viewDoctorProfile'])->middleware(['checkLogin'])->name('viewDoctorProfile');
Route::post('pujari-service-add', [DoctorController::class, 'pujariserviceadd'])->middleware(['checkLogin'])->name('pujari-service-add');


Route::get('banDoctor/{id}', [DoctorController::class, 'banDoctor'])->middleware(['checkLogin'])->name('banDoctor');

// pujiari 
//  Route::get('profileupdate/{id?}', [PujariController::class, 'form'])->name('profileupdate.form');
Route::post('profileupdate/store', [PujariController::class, 'pujariinfostore'])->name('profileupdate.store');
Route::post('profileupdate/update/{id}', [PujariController::class, 'upujariinfoupdate'])->name('profileupdate.update');

// Temples
Route::get('temples', [TempleController::class, 'temple'])->middleware(['checkLogin'])->name('temples');
Route::post('/fetchAllTemplesList', [TempleController::class, 'fetchAllTemplesList'])->middleware(['checkLogin'])->name('fetchAllTemplesList');
Route::post('/fetchApprovedTemplesList', [TempleController::class, 'fetchApprovedTemplesList'])->middleware(['checkLogin'])->name('fetchApprovedTemplesList');
Route::post('/fetchPendingTemplesList', [TempleController::class, 'fetchPendingTemplesList'])->middleware(['checkLogin'])->name('fetchPendingTemplesList');
Route::post('/fetchBannedTemplesList', [TempleController::class, 'fetchBannedTemplesList'])->middleware(['checkLogin'])->name('fetchBannedTemplesList');

Route::get('add-temples', [TempleController::class, 'add'])->middleware(['checkLogin'])->name('add-temple');

Route::post('/store-temple', [TempleController::class, 'store'])->middleware(['checkLogin'])->name('temple.store');

Route::get('/temples/{id}', [TempleController::class, 'show'])->middleware(['checkLogin'])->name('temples.show');

Route::get('/temples/{id}/edit', [TempleController::class, 'edit'])->middleware(['checkLogin'])->name('temples.edit');


Route::put('/temples/{id}', [TempleController::class, 'update'])->middleware(['checkLogin'])->name('temples.update');

Route::delete('/temples/{id}', [TempleController::class, 'destroy'])->middleware(['checkLogin'])->name('temples.destroy');

Route::post('/temple/{id}/status', [TempleController::class, 'changeStatus'])->name('temple.changeStatus');



// plan routes
Route::get('plans', [PlanController::class, 'index'])->middleware(['checkLogin'])->name('plans');
Route::get('add-plans', [PlanController::class, 'add'])->middleware(['checkLogin'])->name('add-plan');

Route::post('/store-paln', [PlanController::class, 'store'])->middleware(['checkLogin'])->name('plans.store');

Route::get('/plans/{id}', [PlanController::class, 'show'])->middleware(['checkLogin'])->name('plans.show');

Route::get('/plans/{plan}/edit', [PlanController::class, 'edit'])->middleware(['checkLogin'])->name('plans.edit');


Route::put('/plans/{plan}', [PlanController::class, 'update'])->middleware(['checkLogin'])->name('plans.update');

Route::delete('/plans/{plan}', [PlanController::class, 'destroy'])->middleware(['checkLogin'])->name('plans.destroy');


//donations

Route::get('donations', [DonationController::class, 'index'])->middleware(['checkLogin'])->name('donations');
Route::get('add-donations', [DonationController::class, 'add'])->middleware(['checkLogin'])->name('add-donation');
Route::post('/store-donation', [DonationController::class, 'store'])->middleware(['checkLogin'])->name('donations.store');
Route::get('/donation/{donation}/edit', [DonationController::class, 'edit'])->middleware(['checkLogin'])->name('donations.edit');
Route::put('/donation/{donation}', [DonationController::class, 'update'])->middleware(['checkLogin'])->name('donations.update');
Route::delete('/donation/{donation}', [PlanController::class, 'destroy'])->middleware(['checkLogin'])->name('donations.destroy');


//puja routes


Route::get('puja', [PujaController::class, 'index'])->middleware(['checkLogin'])->name('puja');
Route::get('add-puja', [PujaController::class, 'add'])->middleware(['checkLogin'])->name('add-puja');
Route::post('/store-puja', [PujaController::class, 'store'])->middleware(['checkLogin'])->name('puja.store');
Route::get('/puja/{puja}/edit', [PujaController::class, 'edit'])->middleware(['checkLogin'])->name('puja.edit');
Route::put('/puja/{puja}', [PujaController::class, 'update'])->middleware(['checkLogin'])->name('puja.update');
Route::delete('/puja/{puja}', [PujaController::class, 'destroy'])->middleware(['checkLogin'])->name('puja.destroy');
Route::get('{temple}/add-puja', [PujaController::class, 'addViaTemple'])->middleware(['checkLogin'])->name('add-puja-from-temple');

//temple services

Route::get('temple-services', [TempleServiceController::class, 'index'])->middleware(['checkLogin'])->name('temple-services');
Route::get('add-temple-service', [TempleServiceController::class, 'add'])->middleware(['checkLogin'])->name('add-temple-service');
Route::post('/store-temple-service', [TempleServiceController::class, 'store'])->middleware(['checkLogin'])->name('temple-service.store');
Route::get('/temple-service/{templeService}/edit', [TempleServiceController::class, 'edit'])->middleware(['checkLogin'])->name('temple-service.edit');
Route::put('/temple-service/{templeService}', [TempleServiceController::class, 'update'])->middleware(['checkLogin'])->name('temple-service.update');
Route::delete('/temple-service/{templeService}', [TempleServiceController::class, 'destroy'])->middleware(['checkLogin'])->name('temple-service.destroy');

// Deity routes
Route::get('{temple}/deities', [TempleController::class, 'showDeities'])->name('deities');
Route::get('{temple}/deities/add', [TempleController::class, 'addDeityForm'])->name('deities.add');
Route::post('{temple}/deities/store', [TempleController::class, 'storeDeity'])->name('deities.store');
Route::get('deities/{id}/edit', [TempleController::class, 'editDeity'])->name('deities.edit');
Route::put('deities/{id}', [TempleController::class, 'updateDeity'])->name('deities.update');
Route::delete('deities/{id}', [TempleController::class, 'deleteDeity'])->name('deities.delete');

//amenities


// Amenities Routes (inside TempleController)
Route::post('/temples/{temple}/amenities/store', [TempleController::class, 'amenitiesStore'])->name('amenities.store');

Route::get('/amenities/{TempleAmenities}/edit', [TempleController::class, 'amenitiesEdit'])->name('amenities.edit');

Route::put('/amenities/{TempleAmenities}', [TempleController::class, 'amenitiesUpdate'])->name('amenities.update');

Route::delete('/amenities/{TempleAmenities}', [TempleController::class, 'amenitiesDestroy'])->name('amenities.destroy');



//adminstration team routes

Route::get('/temples/{temple}/teams/add', [TempleController::class, 'addTeam'])->name('temples.teams.add');
Route::post('/temples/{temple}/teams', [TempleController::class, 'storeTeam'])->name('temples.teams.store');
Route::get('/teams/{id}/edit', [TempleController::class, 'editTeam'])->name('temples.teams.edit');
Route::put('/teams/{id}', [TempleController::class, 'updateTeam'])->name('temples.teams.update');
Route::delete('/teams/{id}', [TempleController::class, 'deleteTeam'])->name('temples.teams.delete');
// sadhu

Route::resource('sadhus', SadhuController::class);





Route::post('/pujarilocations/store', [PujariController::class, 'pujarilocationstore'])->name('pujarilocations.store');
Route::post('/pujarilocations/update', [PujariController::class, 'pujarilocationupdate'])->name('pujarilocations.update');

Route::post('admin/delete-gallery-image', [PujariController::class, 'deleteGalleryImage'])->name('admin.gallery.delete');


// Route::resource('pujarilocations', '\App\Http\Controllers\PujariLocationController');
Route::post('/community/store', [PujariController::class, 'pujaristore'])->name('community.store');

Route::put('/community/update/{id}', [PujariController::class, 'pujariupdate'])->name('community.update');

Route::post('/pujari-work-experience', [PujariController::class, 'storeWorkExperience'])->name('pujari.work_experience.store');
Route::put('/pujari-work-experience/{id}', [PujariController::class, 'updateWorkExperience'])->name('pujari.work_experience.update');

Route::post('/pujari/training/store', [PujariController::class, 'pujaritrainingstore'])->name('spiritual-training.store');
Route::put('/pujari/training/update/{id}', [PujariController::class, 'pujaritrainingupdate'])->name('spiritual-training.update');

Route::post('/languages/store', [PujariController::class, 'languagestore'])->name('languages.store');
Route::put('/languages/update/{id}', [PujariController::class, 'languageupdate'])->name('languages.update');

// web.php
Route::post('/pujari/awards/store', [PujariController::class, 'pujariawardstore'])->name('pujari.awards.store');
Route::post('/pujari/awards/update/{id}', [PujariController::class, 'pujariawardupdate'])->name('pujari.awards.update');

Route::post('/pujari/awards/delete-file', [PujariController::class, 'deleteAwardFile'])->name('pujari.awards.deleteFile');

Route::post('/pujari/address-proof/store', [PujariController::class, 'storeAddressProof'])->name('pujari.address.store');
Route::post('/pujari/address-proof/update/{id}', [PujariController::class, 'updateAddressProof'])->name('pujari.address.update');

Route::post('/pujari/bank/store', [PujariController::class, 'storeBankDetails'])->name('pujari.bank.store');
Route::post('/pujari/bank/update/{id}', [PujariController::class, 'updateBankDetails'])->name('pujari.bank.update');

Route::post('/pujari/bio/store', [PujariController::class, 'storeBio'])->name('pujari.bio.store');
Route::post('/pujari/bio/update/{id}', [PujariController::class, 'updateBio'])->name('pujari.bio.update');

Route::post('/pujari/gallery/store', [PujariController::class, 'storeGallery'])->name('pujari.gallery.store');
Route::post('/pujari/gallery/update/{id}', [PujariController::class, 'updateGallery'])->name('pujari.gallery.update');

Route::post('rejectDoctor/{id}', [DoctorController::class, 'rejectDoctor'])->middleware(['checkLogin'])->name('rejectDoctor');
Route::get('activateDoctor/{id}', [DoctorController::class, 'activateDoctor'])->middleware(['checkLogin'])->name('activateDoctor');
Route::post('updateDoctorDetails_Admin', [DoctorController::class, 'updateDoctorDetails_Admin'])->middleware(['checkLogin'])->name('updateDoctorDetails_Admin');
Route::post('fetchDoctorAppointmentsList', [DoctorController::class, 'fetchDoctorAppointmentsList'])->middleware(['checkLogin'])->name('fetchDoctorAppointmentsList');
Route::post('fetchDoctorReviewsList', [DoctorController::class, 'fetchDoctorReviewsList'])->middleware(['checkLogin'])->name('fetchDoctorReviewsList');
Route::post('fetchDoctorWalletStatement', [DoctorController::class, 'fetchDoctorWalletStatement'])->middleware(['checkLogin'])->name('fetchDoctorWalletStatement');
Route::post('fetchDoctorPayoutRequestsList', [DoctorController::class, 'fetchDoctorPayoutRequestsList'])->middleware(['checkLogin'])->name('fetchDoctorPayoutRequestsList');
Route::post('fetchDoctorEarningsList', [DoctorController::class, 'fetchDoctorEarningsList'])->middleware(['checkLogin'])->name('fetchDoctorEarningsList');
Route::post('fetchDoctorServicesList', [DoctorController::class, 'fetchDoctorServicesList'])->middleware(['checkLogin'])->name('fetchDoctorServicesList');
Route::get('deleteService/{id}', [DoctorController::class, 'deleteService'])->middleware(['checkLogin'])->name('deleteService');
Route::post('fetchDoctorExpertiseList', [DoctorController::class, 'fetchDoctorExpertiseList'])->middleware(['checkLogin'])->name('fetchDoctorExpertiseList');
Route::get('deleteExpertise/{id}', [DoctorController::class, 'deleteExpertise'])->middleware(['checkLogin'])->name('deleteExpertise');
Route::post('fetchDoctorServiceLocationList', [DoctorController::class, 'fetchDoctorServiceLocationList'])->middleware(['checkLogin'])->name('fetchDoctorServiceLocationList');
Route::get('deleteServiceLocation/{id}', [DoctorController::class, 'deleteServiceLocation'])->middleware(['checkLogin'])->name('deleteServiceLocation');
Route::post('fetchDoctorExperienceList', [DoctorController::class, 'fetchDoctorExperienceList'])->middleware(['checkLogin'])->name('fetchDoctorExperienceList');
Route::get('deleteExperience/{id}', [DoctorController::class, 'deleteExperience'])->middleware(['checkLogin'])->name('deleteExperience');
Route::post('fetchDoctorAwardsList', [DoctorController::class, 'fetchDoctorAwardsList'])->middleware(['checkLogin'])->name('fetchDoctorAwardsList');
Route::get('deleteAwards/{id}', [DoctorController::class, 'deleteAwards'])->middleware(['checkLogin'])->name('deleteAwards');
Route::post('fetchDoctorHolidaysList', [DoctorController::class, 'fetchDoctorHolidaysList'])->middleware(['checkLogin'])->name('fetchDoctorHolidaysList');
Route::get('deleteDoctorHoliday/{id}', [DoctorController::class, 'deleteDoctorHoliday'])->middleware(['checkLogin'])->name('deleteDoctorHoliday');

// View Appointment
Route::get('viewAppointment/{id}', [AppointmentController::class, 'viewAppointment'])->middleware(['checkLogin'])->name('viewAppointment');

// View User
Route::get('viewUserProfile/{id}', [UsersController::class, 'viewUserProfile'])->middleware(['checkLogin'])->name('viewUserProfile');
Route::post('fetchUserAppointmentsList', [UsersController::class, 'fetchUserAppointmentsList'])->middleware(['checkLogin'])->name('fetchUserAppointmentsList');
Route::post('fetchUserWalletStatementList', [UsersController::class, 'fetchUserWalletStatementList'])->middleware(['checkLogin'])->name('fetchUserWalletStatementList');
Route::post('fetchUserWithdrawRequestsList', [UsersController::class, 'fetchUserWithdrawRequestsList'])->middleware(['checkLogin'])->name('fetchUserWithdrawRequestsList');
Route::post('fetchUserWalletRechargeLogsList', [UsersController::class, 'fetchUserWalletRechargeLogsList'])->middleware(['checkLogin'])->name('fetchUserWalletRechargeLogsList');
Route::post('fetchUserPatientsList', [UsersController::class, 'fetchUserPatientsList'])->middleware(['checkLogin'])->name('fetchUserPatientsList');
Route::post('rechargeWalletFromAdmin', [UsersController::class, 'addMoneyToUserWallet'])->middleware(['checkLogin'])->name('rechargeWalletFromAdmin');


// Coupons
Route::get('coupons', [SettingsController::class, 'coupons'])->middleware(['checkLogin'])->name('coupons');
Route::post('fetchAllCouponsList', [SettingsController::class, 'fetchAllCouponsList'])->middleware(['checkLogin'])->name('fetchAllCouponsList');
Route::post('addCouponItem', [SettingsController::class, 'addCouponItem'])->middleware(['checkLogin'])->name('addCouponItem');
Route::post('editCouponItem', [SettingsController::class, 'editCouponItem'])->middleware(['checkLogin'])->name('editCouponItem');
Route::get('deleteCoupon/{id}', [SettingsController::class, 'deleteCoupon'])->middleware(['checkLogin'])->name('deleteCoupon');

// Reviews
Route::get('reviews', [SettingsController::class, 'reviews'])->middleware(['checkLogin'])->name('reviews');
Route::post('fetchAllReviewsList', [SettingsController::class, 'fetchAllReviewsList'])->middleware(['checkLogin'])->name('fetchAllReviewsList');
Route::get('deleteReview/{id}', [SettingsController::class, 'deleteReview'])->middleware(['checkLogin'])->name('deleteReview');

// Faqs
Route::get('faqs', [SettingsController::class, 'faqs'])->middleware(['checkLogin'])->name('faqs');
Route::post('fetchFaqCatsList', [SettingsController::class, 'fetchFaqCatsList'])->middleware(['checkLogin'])->name('fetchFaqCatsList');
Route::post('addFaqCategory', [SettingsController::class, 'addFaqCategory'])->middleware(['checkLogin'])->name('addFaqCategory');
Route::post('editFaqCategory', [SettingsController::class, 'editFaqCategory'])->middleware(['checkLogin'])->name('editFaqCategory');
Route::get('deleteFaqCat/{id}', [SettingsController::class, 'deleteFaqCat'])->middleware(['checkLogin'])->name('deleteFaqCat');
Route::post('addFaq', [SettingsController::class, 'addFaq'])->middleware(['checkLogin'])->name('addFaq');
Route::post('fetchFaqList', [SettingsController::class, 'fetchFaqList'])->middleware(['checkLogin'])->name('fetchFaqList');
Route::get('deleteFaq/{id}', [SettingsController::class, 'deleteFaq'])->middleware(['checkLogin'])->name('deleteFaq');
Route::get('getFaqCats', [SettingsController::class, 'getFaqCats'])->middleware(['checkLogin'])->name('getFaqCats');
Route::post('editFaq', [SettingsController::class, 'editFaq'])->middleware(['checkLogin'])->name('editFaq');

// Platform Earning History
Route::get('platformEarnings', [SettingsController::class, 'platformEarnings'])->middleware(['checkLogin'])->name('platformEarnings');
Route::post('fetchPlatformEarningsList', [SettingsController::class, 'fetchPlatformEarningsList'])->middleware(['checkLogin'])->name('fetchPlatformEarningsList');
Route::get('deletePlatformEarningItem/{id}', [SettingsController::class, 'deletePlatformEarningItem'])->middleware(['checkLogin'])->name('deletePlatformEarningItem');

// Wallet recharge (user)
Route::get('userWalletRecharge', [SettingsController::class, 'userWalletRecharge'])->middleware(['checkLogin'])->name('userWalletRecharge');
Route::post('fetchWalletRechargeList', [SettingsController::class, 'fetchWalletRechargeList'])->middleware(['checkLogin'])->name('fetchWalletRechargeList');


// Banners
Route::get('banners', [SettingsController::class, 'banners'])->middleware(['checkLogin'])->name('banners');
Route::post('fetchBannersList', [SettingsController::class, 'fetchBannersList'])->middleware(['checkLogin'])->name('fetchBannersList');
Route::post('addBanner', [SettingsController::class, 'addBanner'])->middleware(['checkLogin'])->name('addBanner');
Route::get('deleteBanner/{id}', [SettingsController::class, 'deleteBanner'])->middleware(['checkLogin'])->name('deleteBanner');

// Notifications
Route::get('notifications', [SettingsController::class, 'notifications'])->middleware(['checkLogin'])->name('notifications');
Route::post('fetchUserNotificationList', [SettingsController::class, 'fetchUserNotificationList'])->middleware(['checkLogin'])->name('fetchUserNotificationList');
Route::get('deleteUserNotification/{id}', [SettingsController::class, 'deleteUserNotification'])->middleware(['checkLogin'])->name('deleteUserNotification');
Route::post('addUserNotification', [SettingsController::class, 'addUserNotification'])->middleware(['checkLogin'])->name('addUserNotification');
Route::post('editUserNotification', [SettingsController::class, 'editUserNotification'])->middleware(['checkLogin'])->name('editUserNotification');

Route::post('addDoctorNotification', [SettingsController::class, 'addDoctorNotification'])->middleware(['checkLogin'])->name('addDoctorNotification');
Route::post('fetchDoctorNotificationList', [SettingsController::class, 'fetchDoctorNotificationList'])->middleware(['checkLogin'])->name('fetchDoctorNotificationList');
Route::get('deleteDoctorNotification/{id}', [SettingsController::class, 'deleteDoctorNotification'])->middleware(['checkLogin'])->name('deleteDoctorNotification');
Route::post('editDoctorNotification', [SettingsController::class, 'editDoctorNotification'])->middleware(['checkLogin'])->name('editDoctorNotification');

// User Withdrawals
Route::get('userWithdraws', [UsersController::class, 'userWithdraws'])->middleware(['checkLogin'])->name('userWithdraws');
Route::post('fetchUserPendingWithdrawalsList', [UsersController::class, 'fetchUserPendingWithdrawalsList'])->middleware(['checkLogin'])->name('fetchUserPendingWithdrawalsList');
Route::post('fetchUserCompletedWithdrawalsList', [UsersController::class, 'fetchUserCompletedWithdrawalsList'])->middleware(['checkLogin'])->name('fetchUserCompletedWithdrawalsList');
Route::post('fetchUserRejectedWithdrawalsList', [UsersController::class, 'fetchUserRejectedWithdrawalsList'])->middleware(['checkLogin'])->name('fetchUserRejectedWithdrawalsList');
Route::post('completeUserWithdrawal', [UsersController::class, 'completeUserWithdrawal'])->middleware(['checkLogin'])->name('completeUserWithdrawal');
Route::post('rejectUserWithdrawal', [UsersController::class, 'rejectUserWithdrawal'])->middleware(['checkLogin'])->name('rejectUserWithdrawal');

// Doctor Withdrawal
Route::get('doctorWithdraws', [DoctorController::class, 'doctorWithdraws'])->middleware(['checkLogin'])->name('doctorWithdraws');
Route::post('fetchDoctorPendingWithdrawalsList', [DoctorController::class, 'fetchDoctorPendingWithdrawalsList'])->middleware(['checkLogin'])->name('fetchDoctorPendingWithdrawalsList');
Route::post('fetchDoctorCompletedWithdrawalsList', [DoctorController::class, 'fetchDoctorCompletedWithdrawalsList'])->middleware(['checkLogin'])->name('fetchDoctorCompletedWithdrawalsList');
Route::post('fetchDoctorRejectedWithdrawalsList', [DoctorController::class, 'fetchDoctorRejectedWithdrawalsList'])->middleware(['checkLogin'])->name('fetchDoctorRejectedWithdrawalsList');
Route::post('completeDoctorWithdrawal', [DoctorController::class, 'completeDoctorWithdrawal'])->middleware(['checkLogin'])->name('completeDoctorWithdrawal');
Route::post('rejectDoctorWithdrawal', [DoctorController::class, 'rejectDoctorWithdrawal'])->middleware(['checkLogin'])->name('rejectDoctorWithdrawal');

// Pujari Services
Route::get('pujariservices', [SettingsController::class, 'pujariservices'])->middleware(['checkLogin'])->name('pujariservices');
Route::post('addPujariService', [SettingsController::class, 'addPujariService'])->middleware(['checkLogin'])->name('addPujariService');
Route::get('deletePujariService/{id}', [SettingsController::class, 'deletePujariService'])->middleware(['checkLogin'])->name('deletePujariService');
Route::get('deletePujariServiceSuggestion/{id}', [SettingsController::class, 'deletePujariServiceSuggestion'])->middleware(['checkLogin'])->name('deletePujariServiceSuggestion');

Route::post('fetchpujariSuggestionsList', [SettingsController::class, 'fetchpujariSuggestionsList'])->middleware(['checkLogin'])->name('fetchpujariSuggestionsList');

Route::post('editPujariService', [SettingsController::class, 'editPujariService'])->middleware(['checkLogin'])->name('editPujariService');
Route::get('approvePujariSuggestion/{id}', [SettingsController::class, 'approvePujariSuggestion'])->middleware(['checkLogin'])->name('approvePujariSuggestion');
Route::post('fetchPujariServiceList', [SettingsController::class, 'fetchPujariServiceList'])->middleware(['checkLogin'])->name('fetchPujariServiceList');

// Subscriptions
Route::get('transactionDetails', [SettingsController::class,'fetchTransactionDetails'])->middleware(['checkLogin'])->name('transactionDetails');
Route::get('subscriptions', [SettingsController::class, 'subscriptions'])->middleware(['checkLogin'])->name('subscriptions');
Route::post('fetchSubscriptionsList', [SettingsController::class, 'fetchSubscriptionsList'])->middleware(['checkLogin'])->name('fetchSubscriptionsList');
Route::post('addSubscription', [SettingsController::class, 'addSubscription'])->middleware(['checkLogin'])->name('addSubscription');
Route::post('editSubscription', [SettingsController::class, 'editSubscription'])->middleware(['checkLogin'])->name('editSubscription');
Route::get('deleteSubscription/{id}', [SettingsController::class, 'deletesubscription'])->middleware(['checkLogin'])->name('deleteSubscription');
Route::post('fetchSubscriptionSuggestionsList', [SettingsController::class, 'fetchSubscriptionSuggestionsList'])->middleware(['checkLogin'])->name('fetchSubscriptionSuggestionsList');
Route::get('deleteSubscriptionSuggestion/{id}', [SettingsController::class, 'deleteSubscriptionSuggestion'])->middleware(['checkLogin'])->name('deleteSubscriptionSuggestion');


// routes/web.php

Route::post('/activate-subscription', [SubscriptionController::class, 'activateSubscription'])->name('activate.subscription');


// Route::get('/transactionDetails', [SubscriptionController::class, 'activateSubscription'])->name('activate.subscription');



//Image Uploads
Route::get('image_uploads', [SettingsController::class, 'pujariuploadimage'])->middleware(['checkLogin'])->name('image_uploads');
Route::post('addImage', [SettingsController::class, 'addImage'])->middleware(['checkLogin'])->name('addImage');
Route::post('fetchImagesList', [SettingsController::class, 'fetchImagesList'])->middleware(['checkLogin'])->name('fetchImagesList');
Route::post('editImage', [SettingsController::class, 'editImage'])->middleware(['checkLogin'])->name('editImage');
Route::delete('deleteImage', [SettingsController::class, 'deleteImage'])->middleware(['checkLogin'])->name('deleteImage');
// Doctor Categories
Route::get('doctorCategories', [SettingsController::class, 'doctorCategories'])->middleware(['checkLogin'])->name('doctorCategories');
Route::post('fetchDoctorCatsList', [SettingsController::class, 'fetchDoctorCatsList'])->middleware(['checkLogin'])->name('fetchDoctorCatsList');
Route::post('addDoctorCat', [SettingsController::class, 'addDoctorCat'])->middleware(['checkLogin'])->name('addDoctorCat');
Route::post('editDoctorCat', [SettingsController::class, 'editDoctorCat'])->middleware(['checkLogin'])->name('editDoctorCat');
Route::get('deleteDoctorCat/{id}', [SettingsController::class, 'deleteDoctorCat'])->middleware(['checkLogin'])->name('deleteDoctorCat');
Route::post('fetchDoctorCatSuggestionsList', [SettingsController::class, 'fetchDoctorCatSuggestionsList'])->middleware(['checkLogin'])->name('fetchDoctorCatSuggestionsList');
Route::get('deleteDoctorCatSuggestion/{id}', [SettingsController::class, 'deleteDoctorCatSuggestion'])->middleware(['checkLogin'])->name('deleteDoctorCatSuggestion');

// Settings
Route::get('settings', [SettingsController::class, 'settings'])->middleware(['checkLogin'])->name('settings');
Route::post('updateGlobalSettings', [SettingsController::class, 'updateGlobalSettings'])->middleware(['checkLogin'])->name('updateGlobalSettings');
Route::post('changePassword', [SettingsController::class, 'changePassword'])->middleware(['checkLogin'])->name('changePassword');
Route::post('updatePaymentSettings', [SettingsController::class, 'updatePaymentSettings'])->middleware(['checkLogin'])->name('updatePaymentSettings');
Route::post('fetchAllTaxList', [SettingsController::class, 'fetchAllTaxList'])->middleware(['checkLogin'])->name('fetchAllTaxList');
Route::post('addTaxItem', [SettingsController::class, 'addTaxItem'])->middleware(['checkLogin'])->name('addTaxItem');
Route::post('editTaxItem', [SettingsController::class, 'editTaxItem'])->middleware(['checkLogin'])->name('editTaxItem');
Route::get('deleteTaxItem/{id}', [SettingsController::class, 'deleteTaxItem'])->middleware(['checkLogin'])->name('deleteTaxItem');
Route::get('changeTaxStatus/{id}/{value}', [SettingsController::class, 'changeTaxStatus'])->middleware(['checkLogin'])->name('changeTaxStatus');



// Pages Routes
Route::get('viewPrivacy', [PagesController::class, 'viewPrivacy'])->middleware(['checkLogin'])->name('viewPrivacy');
Route::post('updatePrivacy', [PagesController::class, 'updatePrivacy'])->middleware(['checkLogin'])->name('updatePrivacy');
Route::get('viewTerms', [PagesController::class, 'viewTerms'])->middleware(['checkLogin'])->name('viewTerms');
Route::post('updateTerms', [PagesController::class, 'updateTerms'])->middleware(['checkLogin'])->name('updateTerms');
Route::get('privacypolicy', [PagesController::class, 'privacypolicy'])->name('privacypolicy');
Route::get('termsOfUse', [PagesController::class, 'termsOfUse'])->name('termsOfUse');
Route::get('contactUs', [PagesController::class, 'contactUs'])->name('contactUs');

// Cleanup Routes
Route::get('cleanDatabase', [SettingsController::class, 'cleanDatabase'])->name('cleanDatabase');

