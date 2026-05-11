<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RatingTemplate;
use Illuminate\Support\Facades\Log;
use Illuminate\Pagination\LengthAwarePaginator;

class RatingTemplateController extends Controller
{
    public function addRating(Request $request)
    {
        $rating = new RatingTemplate();

        $rating->rating_category = $request->category;
        $rating->rating_description = $request->description;
        $rating->save();

        return response()->json(['message' => "Rating Category Added"], 200);
    }

    public function getAllRatingTemplate(Request $request)
    {
        $itemsPerPage = $request->get('itemsPerPage', 10);
        $page = $request->get('page');

        $data = RatingTemplate::getQuery()->select(
            'rating_templates.id',
            'rating_templates.rating_category',
            'rating_templates.rating_description',
        )->orderBy('rating_templates.id');
        $totalItems = $data->count();

        return response()->json([
            'data' => new LengthAwarePaginator(
                $data->forPage($page, $itemsPerPage)->get(),
                $data->getCountForPagination(),
                $totalItems,
                $page
            )
        ]);
    }

    public function updateRating(Request $request)
    {
        $rating = RatingTemplate::find($request->id);

        if ($rating) {
            $rating->rating_category = $request->category;
            $rating->rating_description = $request->description;
            $rating->save();
        }

        return response()->json(['message' => 'Rating Updated Successfully', 'icon' => 'success']);
    }

    public function deleteRating(Request $request)
    {
        $rating = RatingTemplate::find($request->id);
        if ($rating) {
            $rating->delete();
        }

        return response()->json(['message' => 'Rating Category has been removed.', 'icon' => 'warning']);
    }
}
