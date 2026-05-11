<?php

namespace App\Http\Controllers;

use App\Models\PriceRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PriceRateController extends Controller
{
    public function insertRatePrice(Request $request)
    {
        $id = Auth::user()->id;
        $fowid = $request->fow_id;
        $rateprice = $request->rateprice;

        $existingRate = PriceRate::where('user_id', $id)
            ->where('fow_id', $fowid)
            ->first();

        if ($existingRate) {
            $existingRate->delete();
        }

        $RP = new PriceRate();
        $RP->user_id = $id;
        $RP->fow_id = $fowid;
        $RP->price = $rateprice;
        $RP->save();

        if ($RP) {
            return response()->json([
                'message' => 'Setting Rate/Price Success'
            ], 200);
        }
    }

    public function getRatePrice(Request $request)
    {
        $id = null;
        $fowid = $request->fow_id;

        if (Auth::user()->user_role == 1) {
            $id = Auth::user()->id;
        } else {
            $id = $request->user_id;
        }

        $existingRate = PriceRate::select('price_rates.price')
            ->where('user_id', $id)
            ->where('fow_id', $fowid)
            ->first();

        if ($existingRate) {
            return response()->json([
                'data' => $existingRate
            ], 200);
        } else {
            return response()->json([
                'message' => 'No Rate/Price set yet.'
            ], 204);
        }
    }
}
