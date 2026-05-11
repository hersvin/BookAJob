<?php

namespace App\Http\Controllers;

use App\Models\Especialization;
use App\Models\PostingRecords;
use App\Models\Skills;
use App\Models\User;
use App\Models\WorkerProfileImages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WorkerProfileImagesController extends Controller
{
    public function createprofile(Request $request)
    {
        $id = Auth::user()->id;
        $fow_id = $request->fow_id;

        // $existingCount = WorkerProfileImages::where('user_id', $id)
        //     ->where('fow_id', $fow_id)
        //     ->count();

        // if ($existingCount >= 3) {
        //     return response()->json([
        //         'message' => 'Worker Profile(s) already exist for the given user and field of work.',
        //     ], 400);
        // }

        foreach ($request->file('image') as $img) {
            $create = new WorkerProfileImages();
            $original = $img->getClientOriginalName();
            $path = $img->store('public/images');
            $create->file_path = $path;
            $create->file_name = $original;
            $create->user_id = $id;
            $create->fow_id = $fow_id;
            $create->save();
        }

        if ($create) {
            return response()->json([
                'message' => 'Especialization Images Uploaded Successfully.',
            ], 200);
        }
    }

    public function getprofiles(Request $request) // Images of Especializations
    {
        $userId = null;

        if (Auth::user()->user_role == 1) {
            $userId = Auth::user()->id;
        } else {
            $userId = $request->get('user_id');
        }

        $itemsPerPage = $request->get('itemsPerPage', 10);
        $page = $request->get('page', 1);
        $fowId = $request->get('fow_id');

        $imageresult = WorkerProfileImages::select(
            'worker_profile_images.file_path',
            'worker_profile_images.id'
        )
            ->where('worker_profile_images.fow_id', $fowId)
            ->where('worker_profile_images.user_id', $userId)
            ->get();

        $totalItems = count($imageresult);
        if ($totalItems > 0) {

            $imageresult = $imageresult->map(function ($item) {
                $item['file_path'] = str_replace('public', 'storage', $item['file_path']);
                // $item['url'] = 'https://baj.ucc-bscs.com/storage/app/' . $item['file_path']; // Ready for Hosting

                return $item;
            });

            return response()->json([
                'data' => array_values($imageresult->forPage($page, $itemsPerPage)->toArray()),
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

    public function deleteimage(Request $request)
    {
        $userId = Auth::user()->id;

        $delete = WorkerProfileImages::where('id', $request->id)
            ->delete();

        if ($delete) {
            return response()->json([
                "message" => "Image Successfully Removed"
            ], 200);
        } else {
            return response()->json([
                "message" => "Image Not Found"
            ], 204);
        }
    }

    public function getWorkersProfile(Request $request) // Details of Especializations
    {
        $itemsPerPage = $request->get('itemsPerPage', 10);
        $page = $request->get('page', 1);

        $workers = User::query()
            ->select(
                DB::raw("CONCAT_WS(' ', users.first_name, users.middle_name, users.last_name, users.suffix) AS worker_name"),
                'users.id AS worker_id',
                'users.username AS worker_username',
                'ip.file_name',
                'ip.file_path',
                'fow.work_category',
                'fow.id as work_id'
            )
            ->leftJoin('especialization AS esp', 'users.id', '=', 'esp.registration_id')
            ->leftJoin('field_of_work AS fow', 'esp.field_of_work_id', '=', 'fow.id')
            ->leftJoin('image_upload AS ip', 'users.id', '=', 'ip.login_id')
            ->where('users.user_role', 1)
            ->whereNotNull('fow.id')
            ->where('fow.id', $request->work_id)
            ->get();

        $totalItems = $workers->count();

        if ($workers->count() > 0) {
            foreach ($workers as $worker) {
                $worker->image_url = str_replace('public/', 'storage/', asset($worker->file_path));
                // $worker->image_url = asset($worker->file_path);
            }
            return response()->json([
                'data' => array_values($workers->forPage($page, $itemsPerPage)->toArray()),
                'total' => $totalItems,
                'per_page' => $itemsPerPage,
                'current_page' => $page,
            ], 200);
        } else {
            return response()->json(['message' => 'No Such Worker Found'], 200);
        }
    }
}
