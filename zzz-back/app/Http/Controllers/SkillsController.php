<?php

namespace App\Http\Controllers;

use App\Models\Skills;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SkillsController extends Controller
{
    public function addSkills(Request $request)
    {
        $id = Auth::user()->id;
        $fow_id = $request->fow_id;

        $storeSkills = new Skills();
        $storeSkills->user_id = $id;
        $storeSkills->fow_id = $fow_id;
        $storeSkills->skills = ucfirst($request->skills);
        $storeSkills->save();

        return response()->json(['message' => 'Skills Added Successfully'], 200);
    }

    public function getSkills(Request $request)
    {
        $id = null;
        $fow_id = $request->fow_id;

        if (Auth::user()->user_role == 1) {
            $id = Auth::user()->id;
        } else {
            $id = $request->user_id;
        }

        $result = Skills::select(
            'skills.id',
            'skills.skills',
        )
            ->where('skills.user_id', $id)
            ->where('skills.fow_id', $fow_id)
            ->get();

        if ($result->count() > 0) { // Checking the count of the collection
            return response()->json([
                'data' => $result,
            ], 200);
        } else {
            return response()->json([
                'message' => 'No Skills Found. ',
            ], 204);
        }
    }

    public function deleteSkill(Request $request)
    {
        $skillId = $request->id;

        $deleted = Skills::destroy($skillId);

        if ($deleted) {
            return response()->json(['message' => 'Skill deleted successfully'], 200);
        } else {
            return response()->json(['error' => 'Skill not found'], 204);
        }
    }
}
