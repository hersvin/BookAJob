<?php

namespace App\Http\Controllers;

use App\Models\ImageUpload;
use App\Models\ReportRecords;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ReportRecordsController extends Controller
{
    public function fileReport(Request $request)
    {
        $user_role = Auth::user()->user_role;
        $reportnow = new ReportRecords();

        $booking = ReportRecords::find($request->booking_id);

        if ($booking) {
            return response()->json([
                'message' => "You have already reported this.",
                'icon' => "warning"
            ], 200);
        }

        $reportnow->booking_id = $request->booking_id;
        $reportnow->report_category_id = $request->report_id;
        $reportnow->user_role_reporter = $user_role;
        $reportnow->comments = $request->comments;

        // Proof of Uploading or Processing of Images
        $reportupload = $request->file('image');
        $original = $reportupload->getClientOriginalName();
        $path = $reportupload->store('public/images');

        // Continuation of Query
        $reportnow->file_path = $path;
        $reportnow->file_name = $original;
        $reportnow->save();

        if ($reportnow) {
            return response()->json(['message' => "Reported Successfully.", 'icon' => 'success'], 200);
        }
    }

    public function getAllReports(Request $request)
    {
        $itemsPerPage = $request->get('itemsPerPage');
        $page = $request->get('page');

        $result = ReportRecords::select(
            'report_records.id',
            'reports_templates.report_category',
            'report_records.comments',
            'report_records.file_path',
            'report_records.user_role_reporter as reported_by',
            'report_records.created_at as reported_date',
            'booking_records.id as booking_id',
            'booking_records.reference_number',
            'booking_records.contact_person as booker',
            'booking_records.work',
            DB::raw("CONCAT_WS(' ', users.first_name, users.middle_name, users.last_name, users.suffix) as worker_name"),
            'booking_records.price',
            'booking_records.created_at as booking_date'
        )
            ->leftJoin('booking_records', 'booking_records.id', '=', 'report_records.booking_id')
            ->leftJoin('reports_templates', 'reports_templates.id', '=', 'report_records.report_category_id')
            ->leftJoin('users', 'users.id', '=', 'booking_records.worker_id')
            ->whereNull('report_records.deleted_at')
            ->orderBy('report_records.id', 'desc')
            ->get();

        $totalItems = $result->count();

        if ($totalItems > 0) {
            // In case of multiple images in reports
            foreach ($result as $data) {
                $data->image_url = str_replace('public/', 'storage/', asset($data->file_path));
            }

            return response()->json([
                'data' => new LengthAwarePaginator(
                    $result->forPage($page, $itemsPerPage),
                    $totalItems,
                    $itemsPerPage,
                    $page
                )
            ]);
        } else {
            return response()->json([
                'message' => 'No Content Found',
                'data' => []
            ], 204);
        }
    }
}
