<?php

namespace App\Http\Controllers;

use App\Models\FieldofWork;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Pagination\LengthAwarePaginator;

class FieldofWorkController extends Controller
{
    public function addfieldofwork(Request $request)
    {
        $addWork = new FieldofWork();
        $addWork->work_category = $request->title;
        $addWork->work_description = $request->description;
        $addWork->save();
    }

    public function getallwork(Request $request)
    {
        $itemsPerPage = $request->get('itemsPerPage', 10);
        $page = $request->get('page', 1);

        $allWork = FieldofWork::getQuery()
            ->select(
                'id',
                'work_category',
                'work_description'
            )->whereNull('deleted_at')
            ->get();

        $totalItems = $allWork->count();

        return response()->json([
            'data' => array_values($allWork->forPage($page, $itemsPerPage)->toArray()),
            'total' => $totalItems,
            'per_page' => $itemsPerPage,
            'current_page' => $page,
        ]);
    }

    public function getworkbyid(Request $request)
    {
        $id = $request->id;
        $singleWork = FieldofWork::select(
            'id',
            'work_category',
            'work_description'
        )
            ->where('id', $id)
            ->get();

        if (!$singleWork) {
            return response()->json(['message' => 'Field of Work not found'], 404);
        }

        return response()->json($singleWork);
    }

    public function updatework(Request $request)
    {
        $id = $request->id;
        $newworkcategory = $request->title;
        $newworkdescription = $request->description;

        $work = FieldofWork::find($id);

        if ($work) {
            $work->work_category = $newworkcategory;
            $work->work_description = $newworkdescription;
            $work->save();

            response()->json(['message' => 'Work Title Updated Successfully!']);
        }
    }

    public function deletework(Request $request)
    {
        $id = $request->id;
        $singleWork = FieldofWork::find($id);
        $singleWork->delete();
    }
}
