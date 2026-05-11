<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BookingRecords;
use App\Models\RatingRecords;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;

class RatingRecordsController extends Controller
{
    public function getRatingsAdmin(Request $request)
    {
        $itemsPerPage = $request->get('itemsPerPage', 10);
        $page = $request->get('page', 1);

        $records = DB::table('booking_records')
            ->leftJoin('rating_records as rr', 'booking_records.id', '=', 'rr.booking_id')
            ->leftJoin('registered_booker_users as rbu', 'booking_records.booker_id', '=', 'rbu.registration_id')
            ->leftJoin('registered_worker_users as rwu', 'booking_records.worker_id', '=', 'rwu.registration_id')
            ->leftJoin('rating_templates as rt', 'rr.rating_category_id', '=', 'rt.id')
            ->leftJoin('users', 'booking_records.worker_id', '=', 'users.id')
            ->select(
                'booking_records.reference_number',
                'booking_records.price',
                'booking_records.work',
                'booking_records.contact_person',
                'rr.stars',
                'rr.comments',
                'rt.rating_category',
                DB::raw("CONCAT_WS(' ', users.first_name, users.middle_name, users.last_name, users.suffix) as worker_name"),
            )
            ->orderBy('rwu.id', 'desc');
        $totalItems = $records->count();

        if ($totalItems === 0) {
            return response()->json([
                'message' => 'No results found.',
            ], 204);
        }

        return response()->json([
            'data' => new LengthAwarePaginator(
                $records->forPage($page, $itemsPerPage)->get(),
                $records->getCountForPagination(),
                $totalItems,
                $page
            )
        ]);
    }

    public function searchbyRN(Request $request)
    {
        try {
            $referenceNumber = $request->get('reference_number');
            $records = BookingRecords::where('reference_number', $referenceNumber)
                ->leftJoin('rating_records as rr', 'booking_records.id', '=', 'rr.booking_id')
                ->leftJoin('users', 'booking_records.booker_id', '=', 'users.id')
                ->leftJoin('registered_booker_users as rbu', 'booking_records.booker_id', '=', 'rbu.registration_id')
                ->leftJoin('registered_worker_users as rwu', 'booking_records.worker_id', '=', 'rwu.registration_id')
                ->select(
                    'booking_records.reference_number',
                    'booking_records.contact_person',
                    'booking_records.price',
                    'booking_records.work',
                    'rr.stars',
                    'rr.comments',
                    DB::raw("CONCAT_WS(' ', users.first_name, users.middle_name, users.last_name, users.suffix) as worker_name"),
                )
                ->get();

            if ($records->isEmpty()) {
                return response()->json(['message' => 'Record not found'], 200);
            }

            return response()->json(['data' => $records]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Record not found'], 404);
        }
    }

    public function getworkerRating(Request $request)
    {
        $id = null;

        if (Auth::user()->user_role == 1) {
            $id = Auth::user()->id;
        } else {
            $id = $request->user_id;
        }

        $bookingRecords = BookingRecords::leftJoin('rating_records', 'booking_records.id', '=', 'rating_records.booking_id')
            ->where('booking_records.worker_id', $id)
            ->where('booking_records.status', 4)
            ->select('booking_records.id as booking_id', 'rating_records.stars', 'rating_records.comments')
            ->get();

        if ($bookingRecords->isEmpty()) {
            return response()->json(['error' => 'No ratings available yet.'], 204);
        }

        $totalStars = 0;
        $ratings = [];
        foreach ($bookingRecords as $record) {
            $totalStars += $record->stars;
            $ratings[] = [
                'booking_id' => $record->booking_id,
                'stars' => $record->stars,
                'comments' => $record->comments,
            ];
        }

        $averageRating = count($bookingRecords) > 0 ? $totalStars / count($bookingRecords) : 0;

        return response()->json([
            'ratings' => $ratings,
            'average_rating' => $averageRating,
        ]);
    }

    public function rateWorker(Request $request)
    {
        $id = $request->brid;
        $rate = new RatingRecords();

        $doneBooking = RatingRecords::where('booking_id', $id)->first();

        if ($doneBooking) {
            return response()->json([
                'message' => "You already rate this worker.",
                'icon' => "warning"
            ], 200);
        }

        $rate->booking_id = $request->brid;
        $rate->stars = $request->ratings;
        $rate->comments = $request->comment;
        $rate->rating_category_id = $request->rating_category_id;
        $rate->save();

        if ($rate) {
            return response()->json(['message' => 'Rating worker successfully', 'icon' => 'success'], 200);
        }
    }
}
