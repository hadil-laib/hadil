<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use App\Models\Payment;
use App\Models\Invoice;
use App\Models\ServiceRequest;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Crypt;
use Carbon\Carbon;

class ClientController extends Controller
{
   public function show($id)
{
    try {
        $client = Client::findOrFail($id);
        return response()->json($client);
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json(['message' => 'Client not found'], 404);
    } catch (\Exception $e) {
        return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
    }
}
    public function updateClientProfile(Request $request, $clientId)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:user,EMAIL,'.$clientId.',ID_USER',
            'password' => 'sometimes|string|min:8',
            'phone' => 'sometimes|string|max:20',
            'address' => 'sometimes|string|max:255',
            'birthday' => 'sometimes|date_format:Y-m-d',
            'update_token' => 'sometimes|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $client = Client::find($clientId);
        if (!$client) {
            return response()->json(['message' => 'Client not found'], 404);
        }

        DB::beginTransaction();
        try {
            $user = User::find($client->ID_USER);
            if ($request->has('name')) $user->NAME = $request->name;
            if ($request->has('email')) $user->EMAIL = $request->email;
            if ($request->has('password')) $user->PASSWORD = Hash::make($request->password);
            $user->save();

            if ($request->has('phone')) $client->PHONE = $request->phone;
            if ($request->has('address')) $client->ADDRESS = $request->address;
            if ($request->has('birthday')) $client->BIRTHDAY = $request->birthday;
            $client->save();

            DB::commit();

            return response()->json([
                'message' => 'Client profile updated successfully',
                'client_id' => $client->ID_CLIENT,
                'changes' => $request->all()
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Update failed', 'error' => $e->getMessage()], 500);
        }
    }

    public function createReservation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'client_id' => 'required|exists:client,ID_CLIENT',
            'room_id' => 'required|exists:room,ID_ROOM',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $room = Room::find($request->room_id);
        if (!$room->AVAILABLE) {
            return response()->json(['message' => 'Room is not available'], 400);
        }

        $overlappingReservation = Reservation::where('ID_ROOM', $request->room_id)
            ->where(function($query) use ($request) {
                $query->whereBetween('START_DATE', [$request->start_date, $request->end_date])
                      ->orWhereBetween('END_DATE', [$request->start_date, $request->end_date])
                      ->orWhere(function($query) use ($request) {
                          $query->where('START_DATE', '<=', $request->start_date)
                                ->where('END_DATE', '>=', $request->end_date);
                      });
            })
            ->exists();

        if ($overlappingReservation) {
            return response()->json(['message' => 'Room is already booked for the selected dates'], 400);
        }

        $reservation = Reservation::create([
            'ID_CLIENT' => $request->client_id,
            'ID_ROOM' => $request->room_id,
            'START_DATE' => $request->start_date,
            'END_DATE' => $request->end_date,
            'STATUS' => 'pending'
        ]);

        $room->AVAILABLE = false;
        $room->save();

        return response()->json([
            'message' => 'Reservation created successfully',
            'reservation' => $reservation
        ], 201);
    }

    public function updateReservation(Request $request, $reservationId)
    {
        $user = auth()->user();
        $validator = Validator::make($request->all(), [
            'room_id' => 'sometimes|exists:room,ID_ROOM',
            'start_date' => 'sometimes|date|after_or_equal:today',
            'end_date' => 'sometimes|date|after:start_date',
            'status' => 'sometimes|in:pending,confirmed,cancelled'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $reservation = Reservation::with('client')->find($reservationId);
        if (!$reservation) {
            return response()->json(['message' => 'Réservation non trouvée'], 404);
        }

        if (!$reservation->client || $user->ID_USER !== $reservation->client->ID_USER) {
            return response()->json(['message' => 'Non autorisé à modifier cette réservation'], 403);
        }
    }

    public function cancelReservation($reservationId)
    {
        $reservation = Reservation::findOrFail($reservationId);
        if (!in_array($reservation->STATUS, ['pending', 'confirmed'])) {
            return response()->json(['message' => 'Reservation cannot be canceled at this stage'], 400);
        }

        $room = $reservation->room;
        $room->AVAILABLE = true;
        $room->save();

        $reservation->STATUS = 'cancelled';
        $reservation->save();

        return response()->json(['message' => 'Reservation cancelled successfully']);
    }

  public function getClientByEmail($email)
    {
        try {
            // Log the incoming email for debugging
            Log::info('Fetching client by email: ' . $email);

            // Find the user by email
            $user = User::where('EMAIL', $email)->first();

            if (!$user) {
                Log::warning('No user found with email: ' . $email);
                return response()->json(['message' => 'No user found with this email'], 404);
            }

            // Find the client associated with the user
            $client = Client::where('ID_USER', $user->ID_USER)->first();

            if (!$client) {
                Log::warning('No client found for user ID: ' . $user->ID_USER);
                return response()->json(['message' => 'No client found for this email'], 404);
            }

            return response()->json(['client' => $client]);
        } catch (\Exception $e) {
            Log::error('Error fetching client by email: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['message' => 'Error fetching client', 'error' => $e->getMessage()], 500);
        }
    }

   public function getClientServiceRequests()
{
    try {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        \Log::info('Authenticated user: ', ['user' => $user->toArray()]);

        $client = Client::where('ID_USER', $user->ID_USER)->first();
        if (!$client) {
            return response()->json(['message' => 'Client not found'], 404);
        }

        $serviceRequests = ServiceRequest::where('ID_CLIENT', $client->ID_CLIENT)->get();
        return response()->json([
            'message' => 'Service requests retrieved successfully',
            'service_requests' => $serviceRequests
        ]);
    } catch (\Exception $e) {
        \Log::error('Error fetching service requests: ', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
        return response()->json([
            'message' => 'Internal server error: Unable to fetch service requests.',
            'error' => $e->getMessage()
        ], 500);
    }
}

    public function cancelServiceRequest($serviceRequestId)
    {
        $user = auth()->user();
        $client = Client::where('ID_USER', $user->ID_USER)->first();

        if (!$client) {
            return response()->json(['message' => 'Client not found'], 404);
        }

        $serviceRequest = ServiceRequest::where('ID_CLIENT', $client->ID_CLIENT)
            ->where('ID_SERVICE_REQUEST', $serviceRequestId)
            ->first();

        if (!$serviceRequest) {
            return response()->json(['message' => 'Service request not found or not authorized'], 404);
        }

        if ($serviceRequest->STATUS !== 'pending') {
            return response()->json(['message' => 'Only pending service requests can be canceled'], 400);
        }

        $serviceRequest->STATUS = 'cancelled';
        $serviceRequest->save();

        return response()->json(['message' => 'Service request cancelled successfully']);
    }

  public function requestService(Request $request)
{
    $user = auth()->user();
    if (!$user) {
        return response()->json(['message' => 'Unauthenticated'], 401);
    }

    $validator = Validator::make($request->all(), [
        'client_id' => 'required|exists:client,ID_CLIENT', // Validate client_id
        'description' => 'required|string|max:1000',
    ]);

    if ($validator->fails()) {
        return response()->json($validator->errors(), 400);
    }

    try {
        $serviceRequest = ServiceRequest::create([
            'ID_CLIENT' => $request->client_id, // Use the provided client_id
            'DESCRIPTION' => $request->description,
            'STATUS' => 'pending'
        ]);

        return response()->json([
            'message' => 'Demande de service créée avec succès',
            'service_request' => $serviceRequest
        ], 201);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Erreur lors de la création de la demande',
            'error' => $e->getMessage()
        ], 500);
    }
}

    public function makePayment(Request $request)
    {
        $reservation = Reservation::find($request->reservation_id);
        if (!$reservation) {
            return response()->json(['message' => 'Reservation not found', 'reservation_id' => $request->reservation_id], 404);
        }

        
        $validator = Validator::make($request->all(), [
            'reservation_id' => 'required|exists:reservation,ID_RESERVATION',
            'amount' => 'required|numeric|min:100',
            'method' => 'required|in:cash,credit_card,bank_transfer',
            'first_name' => 'required_if:method,credit_card|string|max:100',
            'last_name' => 'required_if:method,credit_card|string|max:100',
            'card_number' => 'required_if:method,credit_card|string|size:16',
            'expiration_date' => [
                'required_if:method,credit_card',
                'date_format:m/y',
                function ($attribute, $value, $fail) {
                    $expiry = Carbon::createFromFormat('m/y', $value);
                    if ($expiry->lessThan(Carbon::now())) {
                        $fail('The card has expired.');
                    }
                }
            ],
            'cvv' => 'required_if:method,credit_card|string|size:3',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Validation failed', 'errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();
        try {
            $reservation = Reservation::find($request->reservation_id);
            if (!$reservation) {
                return response()->json(['message' => 'Reservation not found'], 404);
            }

            $paymentData = [
                'ID_RESERVATION' => $reservation->ID_RESERVATION,
                'AMOUNT' => $request->amount,
                'METHOD' => $request->method,
                'STATUS' => 'completed',
                'PAYMENT_DATE' => now(),
                'TRANSACTION_ID' => 'PAY-' . Str::random(16)
            ];

            if ($request->method === 'credit_card') {
                $paymentData = array_merge($paymentData, [
                    'FIRST_NAME' => $request->first_name,
                    'LAST_NAME' => $request->last_name,
                    'CARD_NUMBER' => Crypt::encryptString($request->card_number),
                    'EXPIRATION_DATE' => $request->expiration_date,
                    'CVV' => Crypt::encryptString($request->cvv)
                ]);
            }

            $payment = Payment::create($paymentData);
            $reservation->update(['STATUS' => 'confirmed']);

            if ($reservation->ID_ROOM) {
                Room::where('ID_ROOM', $reservation->ID_ROOM)->update(['AVAILABLE' => false]);
            }

            $invoice = Invoice::updateOrCreate(
                ['ID_RESERVATION' => $reservation->ID_RESERVATION],
                ['AMOUNT' => $request->amount, 'STATUS' => 'paid', 'CREATED_AT' => now()]
            );

            DB::commit();

            return response()->json([
                'message' => 'Payment processed successfully',
                'payment_id' => $payment->ID_PAYMENT,
                'transaction_id' => $payment->TRANSACTION_ID,
                'reservation_status' => 'confirmed',
                'invoice_id' => $invoice->ID_INVOICE ?? null
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Payment processing failed', 'error' => $e->getMessage()], 500);
        }
    }
}