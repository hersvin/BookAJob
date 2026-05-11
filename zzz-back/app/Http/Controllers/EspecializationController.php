<?php

namespace App\Http\Controllers;

use App\Models\Especialization;
use App\Models\FieldofWork;
use App\Models\RegisteredWorkerUsers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class EspecializationController extends Controller
{
    public function storeEspecialization(Request $request)
    {
        // this function is used when Especializations are empty
        $id = Auth::user()->id;
        foreach ($request->id as $value) {
            $storeEsp = new Especialization();
            $storeEsp->registration_id = $id;
            $storeEsp->field_of_work_id = $value;
            $storeEsp->save();
        }

        return response()->json(['message' => 'Especialization Added'], 200);
    }

    public function getEspecialization()
    {
        $registrationid = Auth::user()->id;
        $result = Especialization::select('especialization.field_of_work_id as id', 'field_of_work.work_category')
            ->leftJoin('field_of_work', 'especialization.field_of_work_id', '=', 'field_of_work.id')
            ->where('especialization.registration_id', $registrationid)
            ->get();

        return $result;
    }

    public function updateEspecialization(Request $request)
    {
        if (empty($request->id)) {
            return response()->json(['message' => 'Especialization Cannot Be Empty!'], 200);
        }
        $user_id = Auth::user()->id;
        Especialization::where('registration_id', $user_id)->delete();

        if ($user_id) {
            foreach ($request->id as $value) {
                $storeEsp = new Especialization();
                $storeEsp->registration_id = $user_id;
                $storeEsp->field_of_work_id = $value;
                $storeEsp->save();
            }
            return response()->json(['message' => 'Especialization Update Sucessfully'], 200);
        }
    }

    public function removeEspecialization(Request $request)
    {
        $registrationid = Auth::user()->id;

        $singleDel = Especialization::where('registration_id', $registrationid)
            ->where('field_of_work_id', $request[0])
            ->limit(1)
            ->delete();

        return $singleDel;
    }
}