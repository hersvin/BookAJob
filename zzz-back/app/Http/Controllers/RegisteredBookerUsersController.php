<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ImageUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\RegisteredBookerUsers;

class RegisteredBookerUsersController extends Controller
{
    public function registerBooker(Request $request)
    {
        $registerUser = new User();

        $existingUser = User::where('email', $request->email)->first();

        if ($existingUser) {
            return response()->json(['message' => 'User with this username already exists'], 400);
        }

        $registerUser->first_name = $request->firstname;
        $registerUser->middle_name = $request->middlename;
        $registerUser->last_name = $request->lastname;
        $registerUser->suffix = $request->suffix;
        $registerUser->gender = $request->gender;
        $registerUser->date_of_birth = $request->bday;
        $registerUser->email = $request->email;
        $registerUser->contact_number = $request->contact_number;
        $registerUser->street_address = $request->street_address;
        $registerUser->city_address = $request->city_address;
        $registerUser->username = $request->username;
        $registerUser->isVerified = 0;
        // Picture will be inserted here
        $bookerPassword = $registerUser->password = Hash::make($request->confirmPassword);
        $bookeruserrole = 2;
        $registerUser->user_role = $bookeruserrole;
        $regSuccess = $registerUser->save();

        if ($regSuccess == true) {
            $registrationId = $registerUser->id;
            $toLogin = new RegisteredBookerUsers();
            $toLogin->registration_id = $registrationId;
            $toLogin->save();
        }

        return $registerUser;
    }

    public function uploadBookerImage(Request $request)
    {
        $uploadedFile = $request->file('image');
        $originalName = $uploadedFile->getClientOriginalName();
        $login_id = Auth::user()->id;
        $user_role_id = Auth::user()->user_role;
        $path = $uploadedFile->store('public/images');
        // Processign the variables to enter in DB
        $bookersimg = new ImageUpload();
        $bookersimg->login_id = $login_id;
        $bookersimg->user_role_id = $user_role_id;
        $bookersimg->file_path = $path;
        $bookersimg->file_name = $originalName;

        $bookersimg->save();
        return response()->json(['message' => 'Image uploaded successfully', 'image' => $bookersimg]);
    }

    public function getBookerDetails()
    {
        $id = Auth::user()->id;

        $result = User::select(
            DB::raw("CONCAT(users.first_name, ' ', users.middle_name, ' ', users.last_name, ' ', users.suffix) AS name"),
            DB::raw("CONCAT(users.city_address, ' ', users.street_address) AS address"),
            'email',
            'contact_number',
            'gender',
            'date_of_birth'
        )
            ->where('id', $id)
            ->first();

        if ($result) {
            return response()->json(['data' => $result]);
        } else {
            return response()->json(['message' => 'No Details Found'], 204);
        }
    }
}
