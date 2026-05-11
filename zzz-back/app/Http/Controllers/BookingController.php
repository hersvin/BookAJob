<?php

namespace App\Http\Controllers;

use App\Models\BookingRecords;
use Illuminate\Http\Request;
use App\Models\Especialization;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function getOnlineWorkers(Request $request)
    {
        $itemsPerPage = $request->get('itemsPerPage', 10);
        $page = $request->get('page', 1);

        $workers = User::query()
            ->select(
                DB::raw("CONCAT_WS(' ', users.first_name, users.middle_name, users.last_name, users.suffix) AS worker_name"),
                'users.id AS worker_id',
                'users.username AS worker_username',
                'users.longitude',
                'users.latitude',
                'ip.file_name',
                'ip.file_path',
                'fow.work_category',
                'fow.id as work_id'
            )
            ->leftJoin('especialization AS esp', 'users.id', '=', 'esp.registration_id')
            ->leftJoin('field_of_work AS fow', 'esp.field_of_work_id', '=', 'fow.id')
            ->leftJoin('image_upload AS ip', 'users.id', '=', 'ip.login_id')
            ->where('users.status', 1)
            ->where('users.user_role', 1)
            ->where('fow.id', $request->id)
            ->get();

        $totalItems = $workers->count();

        if ($workers->count() > 0) {
            foreach ($workers as $worker) {
                $worker->image_url = str_replace('public/', 'storage/', asset($worker->file_path));
                // $worker->image_url = asset('storage/app/' . $worker->file_path); // Hosting Path
            }

            return response()->json([
                'data' => new LengthAwarePaginator(
                    $workers,
                    $totalItems,
                    $itemsPerPage,
                    $page
                )
            ], 200);
        } else {
            return response()->json(['message' => 'No Such Worker Found'], 204);
        }
    }

    public function workerHistory(Request $request)
    {
        $workerid = Auth::user()->id;

        $itemsPerPage = $request->get('itemsPerPage', 10);
        $page = $request->get('page', 1);

        $bookings = BookingRecords::select(
            'booking_records.reference_number',
            DB::raw("CONCAT_WS(' ', users.first_name, users.middle_name, users.last_name, users.suffix) AS name"),
            'booking_records.status',
            'booking_records.id as br_id',
            'posting_records.scope_of_works',
            'posting_records.price',
            'posting_records.work_duration',
            'posting_records.file_path',
            'field_of_work.work_category',
            'field_of_work.id as work_id'
        )
            ->leftJoin('users', 'users.id', 'booking_records.booker_id')
            ->leftJoin('posting_records', 'posting_records.id', 'booking_records.posting_id')
            ->leftJoin('field_of_work', 'field_of_work.id', 'posting_records.fow_id')
            ->whereNull('booking_records.deleted_at')
            ->where('booking_records.worker_id', $workerid)
            ->where('booking_records.status', $request->status)
            ->get();
        $totalItems = $bookings->count();

        if ($totalItems > 0) {
            foreach ($bookings as $data) {
                $data->image_url = str_replace('public/', 'storage/', asset($data->file_path));
            }
            return response()->json([
                'data' => array_values($bookings->forPage($page, $itemsPerPage)->toArray()),
                'total' => $totalItems,
                'per_page' => $itemsPerPage,
                'current_page' => $page,
            ]);
        } else {
            return response()->json([
                'message' => 'No History Found',
                'data' => []
            ], 204);
        }
    }

    public function bookerHistory(Request $request)
    {
        $bookerid = Auth::user()->id;

        $itemsPerPage = $request->get('itemsPerPage', 10);
        $page = $request->get('page', 1);

        $bookings = BookingRecords::select(
            'booking_records.reference_number',
            DB::raw("CONCAT_WS(' ', users.first_name, users.middle_name, users.last_name, users.suffix) AS name"),
            'booking_records.status',
            'booking_records.id as br_id',
            'posting_records.scope_of_works',
            'posting_records.price',
            'posting_records.work_duration',
            'posting_records.email',
            'posting_records.contact_number',
            'posting_records.birthdate',
            'posting_records.city_address',
             'posting_records.street_address',
             'posting_records.gender',
            'posting_records.file_path',
            'field_of_work.work_category',
            'field_of_work.id as work_id'
        )
            ->leftJoin('users', 'users.id', 'booking_records.worker_id')
            ->leftJoin('posting_records', 'posting_records.id', 'booking_records.posting_id')
            ->leftJoin('field_of_work', 'field_of_work.id', 'posting_records.fow_id')
            ->whereNull('booking_records.deleted_at')
            ->where('booking_records.booker_id', $bookerid)
            ->where('booking_records.status', $request->status)
            ->get();

        $totalItems = $bookings->count();

        if ($totalItems > 0) {
            foreach ($bookings as $data) {
                $data->image_url = str_replace('public/', 'storage/', asset($data->file_path));
            }
            return response()->json([
                'data' => array_values($bookings->forPage($page, $itemsPerPage)->toArray()),
                'total' => $totalItems,
                'per_page' => $itemsPerPage,
                'current_page' => $page,
            ]);
        } else {
            return response()->json([
                'message' => 'No History Found',
                'data' => []
            ], 204);
        }
    }
}