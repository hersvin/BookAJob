<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Events\ChangePrice;
use Illuminate\Http\Request;
use App\Models\RatingRecords;
use App\Models\BookingRecords;
use App\Models\CancelledBookings;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\RegisteredBookerUsers;
use App\Models\RegisteredWorkerUsers;

class BookingRecordsController extends Controller
{
    public function initialBooking(Request $request)
    {
        $booker_id =  Auth::user()->id;

        $initiateBooking = new BookingRecords();

        // Add Booker_ID here
        $initiateBooking->booker_id = $booker_id;
        // Adding of Worker_ID here
        $initiateBooking->worker_id = $request->worker_id;
        // Adding of Values from Fields
        $initiateBooking->status = 1; // Initial Booking is 1
        $initiateBooking->contact_person = $request->contact_person;
        $initiateBooking->contact_number = $request->contact_number;
        $initiateBooking->address = $request->address;
        $initiateBooking->longitude = $request->longitude;
        $initiateBooking->latitude = $request->latitude;
        $initiateBooking->remarks = $request->remarks;
        $initiateBooking->price = $request->price;
        $initiateBooking->work = $request->work;
        $initiateBooking->workerlong = $request->workerlong;
        $initiateBooking->workerlat = $request->workerlat;
        $initiateBooking->fromposting = 0;

        $datePart = Carbon::now()->format('Ymd');
        $randomPart = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6);

        $referenceNumber = $datePart . $randomPart;
        $initiateBooking->reference_number = $referenceNumber;
        $initiateBooking->save();
        return response()->json(['message' => 'The Worker will be notified.', 'status' => $initiateBooking->status], 200);
    }

    public function getBookerRecord()
    {
    }

    public function getWorkerRecord()
    {
    }

    public function updatePrice(Request $request)
    {
        $newPrice = $request->price;
        $updatePrice = BookingRecords::where('id', $request->id)
            ->update(['price' => $request->price]);

        if ($updatePrice) {
            broadcast(new ChangePrice($request->id, $newPrice))->toOthers();
        }

        // broadcast(new \App\Events\ChangePrice($request->id, $newPrice));

        return response()->json(['message' => 'Price Request Change Success.', 'price' => $newPrice, 'booking_id' => $request->id], 200);
    }

    public function cancelBooking(Request $request)
    {
        $check = Auth::user()->user_role;

        if ($check == 1) {
            $update = BookingRecords::where('id', $request->id)
                ->update(['status' => 4]); // 4 is declined by Worker

            $cancel = BookingRecords::where('id', $request->id)->delete();

            $getbooking = BookingRecords::select('status')
                ->where('id', $request->id)
                ->first();

            return response()->json(['message' => 'Booking Declined.', 'data' => $getbooking], 200);
        } else if ($check == 2) {
            $update = BookingRecords::where('id', $request->id)
                ->update(['status' => 5]); // 5 is cancelled by Booker

            $getbooking = BookingRecords::select('status')
                ->where('id', $request->id)
                ->first();

            $cancel = BookingRecords::where('id', $request->id)->delete();

            return response()->json(['message' => 'Booking Cancelled.', 'data' => $getbooking], 200);
        }
    }

    public function acceptBooking(Request $request)
    {
        $proceedBooking = BookingRecords::where('id', $request->brid)
            ->update(['status' => 2]); // 2 is the status for accepted

        return response()->json(['message' => 'Booking Accepted'], 200);
    }

    public function cancelBookingWorker(Request $request)
    {
        $id = $request->id;

        $cancelledbyWorker = BookingRecords::where('id', $id)
            ->update(['status' => 6]); // 6 is Cancelled by Worker

        $getbooking = BookingRecords::select('status')
            ->where('id', $request->id)
            ->first();

        $cancelledBooking = new CancelledBookings();
        $cancelledBooking->booking_id = $id;
        $cancelledBooking->reason = $request->reason;
        $cancelledBooking->save();

        return response()->json(['message' => 'Booking Cancelled by Worker.', 'data' => $getbooking], 200);
    }

    public function doneBooking(Request $request)
    {
        $id = $request->id;

        $doneBooking = BookingRecords::where('id', $id)
            ->update(['status' => 4]);

        return response()->json(['message' => 'Service is finished.'], 200);
    }

    public function changeStatus(Request $request)
    {
        $status = $request->status;
        $proceedBooking = BookingRecords::where('id', $request->brid)
            ->update(['status' => $status]);

        return response()->json(['message' => 'Booking status was set updated'], 200);
    }
}
