<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Especialization;
use App\Models\User;
use App\Models\Interested;
use App\Models\PostingRecords;
use App\Models\BookingRecords;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PostingRecordsController extends Controller
{
    public function postAjob(Request $request)
    {
        $post = new PostingRecords();
        $post->booker_id = Auth::user()->id;
        $post->fow_id = $request->fow_id;
        $post->scope_of_works = $request->scope_of_works;
        $post->price = $request->price;
        $post->work_duration = $request->work_duration;
        // Extract the Image from the object
        if ($request->file('image')) {
            $image = $request->file('image');
            $original = $image->getClientOriginalName();
            $path = $image->store('public/images');
            // Continue the Insert Query
            $post->file_path = $path;
            $post->file_name = $original;
        }

        $post->save();

        if ($post) {
            return response()->json([
                'message' => 'Job Successfully Posted.'
            ], 200);
        } else {
            return response()->json([
                'message' => 'Job Posting Failed.'
            ], 204);
        }
    }

    public function getpostedJobs(Request $request)
    {
        // Identification
        $user_role = Auth::user()->user_role;
        $id = Auth::user()->id;
        // Requests
        $itemsPerPage = $request->get('itemsPerPage', 10);
        $page = $request->get('page', 1);
        // For Bookers
        if ($user_role == 2) {
            $result = PostingRecords::select(
                'posting_records.id',
                'field_of_work.work_category',
                'field_of_work.id as fow_id',
                'posting_records.scope_of_works',
                'posting_records.price',
                'posting_records.work_duration', 
                'posting_records.city_address',
                'posting_records.file_path'
            )->leftJoin('field_of_work', 'field_of_work.id', 'posting_records.fow_id')
                ->where('posting_records.booker_id', $id)
                ->whereNull('posting_records.deleted_at')
                ->orderBy('posting_records.id', 'desc')
                ->get();

            $totalItems = $result->count();
            if ($totalItems > 0) {
                // In case of multiple images in reports
                foreach ($result as $data) {
                    $data->image_url = str_replace('public/', 'storage/', asset($data->file_path));
                    // $data->image_url = asset('storage/app/' . $data->file_path); // For Hosting
                }

                return response()->json([
                    'data' => array_values($result->forPage($page, $itemsPerPage)->toArray()),
                    'total' => $totalItems,
                    'per_page' => $itemsPerPage,
                    'current_page' => $page,
                ]);
            } else {
                return response()->json([
                    'message' => 'No Content Found',
                    'data' => []
                ], 204);
            }
            // For Worker's
        } else {
            $fowIds = Especialization::where('registration_id', $id)->pluck('field_of_work_id')->toArray();

            $result = PostingRecords::select(
                'posting_records.id',
                'field_of_work.work_category',
                'field_of_work.id as fow_id',
                DB::raw("CONCAT_WS(' ', users.first_name, users.middle_name, users.last_name, users.suffix) as booker_name"),
                'posting_records.scope_of_works',
                'posting_records.price',
                'posting_records.fow_id',
                'posting_records.work_duration',
                'posting_records.file_path',
                'posting_records.city_address',
                'users.email',
                'users.contact_number'
            )->leftJoin('field_of_work', 'field_of_work.id', 'posting_records.fow_id')
                ->leftJoin('users', 'users.id', 'posting_records.booker_id')
                ->whereIn('posting_records.fow_id', $fowIds)
                ->whereNull('posting_records.deleted_at')
                ->orderBy('posting_records.id', 'desc')
                ->get();

            $totalItems = $result->count();

            if ($totalItems > 0) {
                // In case of multiple images in reports
                foreach ($result as $data) {
                    $data->image_url = str_replace('public/', 'storage/', asset($data->file_path));
                }

                return response()->json([
                    'data' => array_values($result->forPage($page, $itemsPerPage)->toArray()),
                    'total' => $totalItems,
                    'per_page' => $itemsPerPage,
                    'current_page' => $page,
                ]);
            } else {

                return response()->json([
                    'message' => 'No Content Found',
                    'data' => []
                ], 204);
            }
        }
    }

    public function deletepostedjob(Request $request)
    {
        $id = $request->id;

        $postingRecord = PostingRecords::findOrFail($id);

        $postingRecord->delete();

        if ($postingRecord) {
            return response()->json([
                'message' => 'Successfully Deleted.'
            ], 200);
        } else {
            return response()->json([
                'message' => 'Job not found or missing.'
            ], 204);
        }
    }

    public function assignWorker(Request $request)
    {
        $assign = new BookingRecords();
        //Get the name
        // $name = User::select(
        //     DB::raw("CONCAT_WS(' ', users.first_name, users.middle_name, users.last_name, users.suffix) as contact_person")
        // )->where('users.id', Auth::user()->id);
        // Generate Reference Number
        $datePart = Carbon::now()->format('Ymd');
        $randomPart = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6);
        $referenceNumber = $datePart . $randomPart;
        // Insert Query
        $assign->reference_number = $referenceNumber;
        $assign->booker_id = Auth::user()->id;
        $assign->worker_id = $request->worker_id;
        $assign->status = 1; // Status 1 is for assigned from posting records
        $assign->posting_id = $request->prid;
        $assign->save();

        // Softly Delete the Record from Posting Records
        $prid = PostingRecords::findOrFail($request->prid);
        $prid->delete();

        return response()->json(['message' => 'Assigned Successfully'], 200);
    }

    public function getAssignedWorks(Request $request)
    {
        $page = $request->get('page', 1);
        $itemsPerPage = $request->get('itemsPerPage', 10);
        $status = $request->get('status');

        $userrole = Auth::user()->user_role;

        if ($userrole == 2) {
            $id = Auth::user()->id;
            $bookingRecords = BookingRecords::select(
                'booking_records.id',
                'booking_records.reference_number',
                'booking_records.booker_id',
                'booking_records.worker_id',
                'booking_records.status',
                'booking_records.remarks',
                'booking_records.work',
                'booking_records.price',
                'booking_records.contact_person',
                'booking_records.fromposting as pr_id',
                DB::raw("CONCAT_WS(' ', users.first_name, users.middle_name, users.last_name, users.suffix) as worker_name"),
                'posting_records.work_duration'
            )
                ->leftJoin('users', 'users.id', '=', 'booking_records.worker_id')
                ->leftJoin('posting_records', 'posting_records.id', '=', 'booking_records.fromposting')
                ->whereNot('booking_records.fromposting', 0)
                ->where('booking_records.status', $status)
                ->where('booking_records.booker_id', $id)
                ->get();
        } else {
            $id = Auth::user()->id;
            $bookingRecords = BookingRecords::select(
                'booking_records.id',
                'booking_records.reference_number',
                'booking_records.booker_id',
                'booking_records.worker_id',
                'booking_records.status',
                'booking_records.remarks',
                'booking_records.work',
                'booking_records.price',
                'booking_records.contact_person',
                'booking_records.fromposting as pr_id',
                DB::raw("CONCAT_WS(' ', users.first_name, users.middle_name, users.last_name, users.suffix) as booker_name"),
                'posting_records.work_duration'
            )
                ->leftJoin('users', 'users.id', '=', 'booking_records.booker_id')
                ->leftJoin('posting_records', 'posting_records.id', '=', 'booking_records.fromposting')
                ->whereNot('booking_records.fromposting', 0)
                ->where('booking_records.status', $status)
                ->where('booking_records.worker_id', $id)
                ->get();
        }

        $totalItems = $bookingRecords->count();

        if ($totalItems > 0) {
            return response()->json([
                'data' => array_values($bookingRecords->forPage($page, $itemsPerPage)->toArray()),
                'total' => $totalItems,
                'per_page' => $itemsPerPage,
                'current_page' => $page,
            ]);
        } else {
            return response()->json([
                'message' => "No Content Found."
            ], 204);
        }
    }
}