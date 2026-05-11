<?php

namespace App\Http\Controllers;

use App\Models\Interested;
use App\Models\PostingRecords;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InterestedController extends Controller
{
    public function interested(Request $request)
    {
        $id = Auth::user()->id;
        $prid = $request->pr_id;
        $fowid = $request->fow_id;
        $existingRecord = Interested::where('pr_id', $prid)
            ->where('worker_id', $id)
            ->first();

        if ($existingRecord) {
            return response()->json(['message' => 'Record already exists'], 204);
        }

        $insert = new Interested();
        $insert->pr_id = $prid;
        $insert->worker_id = $id;
        $insert->fow_id = $fowid;
        $insert->save();

        return response()->json(['message' => 'Record inserted successfully']);
    }

    public function getInterested(Request $request)
    {
        $page = $request->get('page', 1);
        $itemsPerPage = $request->get('itemsPerPage', 10);

        $prid = $request->get('pr_id');
        $fowid = $request->get('fow_id');

        $result = PostingRecords::leftJoin('interesteds', 'posting_records.id', '=', 'interesteds.pr_id')
            ->leftJoin('users', 'interesteds.worker_id', '=', 'users.id')
            ->leftJoin('field_of_work', 'posting_records.fow_id', '=', 'field_of_work.id')
            ->leftJoin('image_upload', 'interesteds.worker_id', 'image_upload.login_id')
            ->select(
                DB::raw("CONCAT_WS(' ', users.first_name, users.middle_name, users.last_name, users.suffix) AS name"),
                'posting_records.id as pr_id',
                'field_of_work.id as fow_id',
                'image_upload.file_path',
                'users.id as worker_id',
                'users.contact_number',
                'users.email'
            )
            ->where('posting_records.id', $prid)
            ->where('field_of_work.id', $fowid)
            ->orderBy('posting_records.id', 'desc')
            ->get();

        if ($result->contains('name', null)) {
            return response()->json([
                'message' => 'No Interested Workers',
                'data' => []
            ], 204);
        }

        $totalItems = $result->count();
        if ($totalItems > 0) {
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
                'message' => 'No Interested Workers',
                'data' => []
            ], 204);
        }
    }
}
