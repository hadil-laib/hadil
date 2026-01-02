<?php
// routes/api.php

header('Access-Control-Allow-Credentials: true');

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\EmployeeController;
use App\Http\Middleware\EnsureIsAdmin;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\ClientController;

use App\Http\Controllers\UserController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
   
});

Route::post('/signin', function() {
    return response()->json(['status' => 'Route works']);
});

// Routes user (signup signin)
Route::post('/signup', [UserController::class, 'signUp']);
Route::post('/signin', [UserController::class, 'signIn']);
Route::post('/signout', [UserController::class, 'signOut']);

//Routes admin(manager users)
Route::get('/listeuser', [AdminController::class, 'listUsers']);
Route::post('/createuser', [AdminController::class, 'createUser']);
Route::put('/updateuser/{userId}', [AdminController::class, 'updateUser']);
Route::delete('deleteuser/{userId}', [AdminController::class, 'deleteUser']);

Route::get('/listemaintenance', [AdminController::class, 'listMaintenanceRequests']);
Route::post('/addmaintenance', [AdminController::class, 'addMaintenanceRequest']);
Route::put('/updatemaintenance/{id}', [AdminController::class, 'updateMaintenanceRequest']);
Route::delete('/deletemaintenance/{id}', [AdminController::class, 'deleteMaintenanceRequest']);

//Route manager ( rooms , services )
    // Routes update compte 
    Route::put('/updatemanager/{id}', [ManagerController::class, 'updateManagerProfile']);
    //Routes rooms
    Route::get('/listerooms', [ManagerController::class, 'listRooms']);
    Route::post('/addroom', [ManagerController::class, 'addRoom']);
    Route::put('/updateroom/{id}', [ManagerController::class, 'updateRoom']);
    Route::delete('/deleteroom/{id}', [ManagerController::class, 'deleteRoom']); 

    // Routes reservations
    Route::get('/listereservations', [ManagerController::class, 'listReservations']); 
      Route::get('/listinvoices', [ManagerController::class, 'listInvoices']);
    // Routes invoices 
    
        Route::post('/{id}/addinvoice', [ManagerController::class, 'createInvoice']);
        Route::put('/updateinvoice/{id}', [ManagerController::class, 'updateInvoice']);
        Route::get('/listinvoices', [ManagerController::class, 'listInvoices']);
        Route::delete('/deleteinvoice/{id}', [ManagerController::class, 'deleteInvoice']); // Add this new route
   

//Routes client ( compte , reservation , paiement , service )

    //update compte
    Route::put('/{clientId}/updateclient', [ClientController::class, 'updateClientProfile']);

    // Routes reservation 
    Route::get('/available', [ClientController::class, 'getAvailableRooms']);
    Route::post('/addreservation', [ClientController::class, 'createReservation']);
    Route::put('/updatereservation/{reservationId}', [ClientController::class, 'updateReservation']);
    Route::get('/reservation-amount/{reservationId}', [ClientController::class, 'getReservationAmount']);
    Route::delete('/cancelreserva{reservationId}', [ClientController::class, 'cancelReservation']);

    // Routes service 
    Route::middleware('auth:sanctum')->get('/clientservicerequests', [ClientController::class, 'getClientServiceRequests']);
   
 Route::middleware('auth:sanctum')->group(function () {
   
    Route::post('/servicerequest', [ClientController::class, 'requestService']);
    Route::get('/client-by-email/{email}', [ClientController::class, 'getClientByEmail']);
   Route::get('/clients/{id}', [ClientController::class, 'show']);
    Route::delete('/cancelservicerequest/{serviceRequestId}', [ClientController::class, 'cancelServiceRequest']);
    
});

// Routes employee(compte , reservation , paiement , service , rooms )
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/employee/user/{userId}', [EmployeeController::class, 'getEmployeeByUserId']);
    Route::put('/employee/{employeeId}', [EmployeeController::class, 'updateEmployeeProfile']);
    
    Route::get('/allrooms', [EmployeeController::class, 'getAllRooms']);
   
    Route::get('/listpayments', [EmployeeController::class, 'listPayments']);
    
    
    Route::get('/servicerequests', [EmployeeController::class, 'getAllServiceRequests']);
    Route::put('/servicerequest/{id}', [EmployeeController::class, 'updateServiceRequest']);
    Route::delete('/servicerequest/{id}', [EmployeeController::class, 'deleteServiceRequest']);
    // Reservation management
    
    Route::put('/updatereservation/{id}', [EmployeeController::class, 'updateReservation']);
   ;
    
    Route::post('/addreservation', [EmployeeController::class, 'createReservationAsEmployee']);
    Route::delete('/deletereservation/{id}', [EmployeeController::class, 'deleteReservation']);
    Route::post('/addpayment', [EmployeeController::class, 'makePayment']);
    // Payment management
    
});



Route::get('/test-cors', function() {
    return response()->json(['message' => 'CORS test successful']);
});

    Route::options('/{any}', function () {
        return response()->json();
    })->where('any', '.*');