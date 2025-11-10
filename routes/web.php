<?php
 
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\FlightController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\OfferDetailController;
use App\Http\Controllers\UserController; 
use Illuminate\Support\Facades\Route;
use Inertia\Inertia; 



    Route::get('/', [ HomeController::class, 'Index'])->name('Index') ;
    Route::get('/CompanyOffers/{company_id}', [ HomeController::class, 'CompanyOffers'])->name('CompanyOffers') ;
    Route::get('/CompanyFlights/{company_id}', [ HomeController::class, 'CompanyFlights'])->name('CompanyFlights') ;
    Route::get('/BookingCreate/{company_id}', [ HomeController::class, 'BookingCreate'])->name('BookingCreate') ;
    Route::post('/BookingStore/{company_id}', [ HomeController::class, 'BookingStore'])->name('BookingStore') ;


Route::middleware([
])->group(function () { 
 
Route::get('/ForgotPassword' , function () {
    return Inertia::render('Auth/ForgotPassword' ); 
} )->name('ForgotPassword') ;
 
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/Profile/Profile', [ UserController::class, 'Profile'])->name('Profile.Profile');
    Route::post('/Profile/ProfileUpdate', [ UserController::class, 'ProfileUpdate'])->name('Profile.ProfileUpdate');
    Route::get('/Dashboard', [ HomeController::class, 'Dashboard'])->name('Dashboard') ;
    Route::get('/test',  function () {
        return inertia('test' ) ;
    }) ;



    Route::middleware([
        'is_company_admin', 
        ])->group(function () {     
          Route::get('/Users/Index',   [UserController::class , 'Index' ]  )->name('Users.Index');
           Route::get('/Users/Create',   [UserController::class , 'Create' ]  )->name('Users.Create');
           Route::post('/Users/Store',   [UserController::class , 'Store' ]  )->name('Users.Store');
           Route::get('/Users/Edit/{id}',   [UserController::class , 'Edit' ]  )->name('Users.Edit');
           Route::post('/Users/Update',   [UserController::class , 'Update' ]  )->name('Users.Update');
           Route::delete('/Users/Delete/{id}',   [UserController::class , 'Delete' ]  )->name('Users.Delete');


            Route::put('/Flights/{id}/ToggleActive', [FlightController::class, 'ToggleActive'])    ->name('Flights.ToggleActive');
            Route::resource('Flights', FlightController::class)->names('Flights'); 

            

            Route::resource('Hotels', HotelController::class)->names('Hotels'); 

           Route::put('/Offers/{id}/ToggleActive', [OfferController::class, 'ToggleActive'])    ->name('Offers.ToggleActive');
            Route::resource('Offers', OfferController::class)->names('Offers');
            Route::resource('OffersDetails', OfferDetailController::class)->names('OffersDetails');


            Route::resource('Bookings', BookingController::class)->names('Bookings');

            
        }); 




    Route::middleware([
        'is_admin', 
        ])->group(function () {   
                Route::resource('/Cities', CityController::class)->names('Cities');

                Route::post('Companies/Update/${id}', [CompanyController::class , "update"])->name('Companies.Update');
                Route::put('/Companies/{id}/ToggleActive', [CompanyController::class, 'ToggleActive'])    ->name('Companies.ToggleActive');

                // Route::post('Companies/Active/${id}', [CompanyController::class , "Active"])->name('Companies.Active');
                // Route::post('Companies/NotActive/${id}', [CompanyController::class , "NotActive"])->name('Companies.NotActive');
                Route::resource('Companies', CompanyController::class)->names('Companies');
        
         }); 
 


    Route::middleware([
        'is_super_admin', 
        ])->group(function () { 
       
 
           
         });

});



Route::middleware(['guest'])->group(function () { 
    Route::post('/Login', [AuthController::class, 'Login'])->name('Login');



});
 

} ) ;
