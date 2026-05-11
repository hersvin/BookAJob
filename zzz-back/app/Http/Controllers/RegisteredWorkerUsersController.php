<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use App\Models\ImageUpload;
use Illuminate\Http\Request;
use App\Models\Especialization;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\RegisteredWorkerUsers;
use Illuminate\Support\Facades\Storage;

class RegisteredWorkerUsersController extends Controller
{
    public function registerWorker(Request $request)
    {
        $registerUser = new User();

        $existingUser = User::where('username', $request->username)->first();

        if ($existingUser) {
            return response()->json(['message' => 'User with this username already exists'], 400);
        }

        $registerUser->first_name = $request->firstname;
        $registerUser->middle_name = $request->middlename;
        $registerUser->last_name = $request->lastname;
        $registerUser->suffix = $request->suffix;
        $registerUser->email = $request->email;
        $registerUser->contact_number = $request->contact_number;
        $registerUser->date_of_birth = $request->selectedDate;
        $registerUser->street_address = $request->streetaddress;
        $registerUser->city_address = $request->cityaddress;
        // picture path will be placed here
        $registerUser->username = $request->username;
        $workerPassword = $registerUser->password = Hash::make($request->confirmregisterpassword);
        $registerUser->gender = $request->gender;
        // 1 because id user_role id of worker will be 1
        $workeruserrole = 1;
        $registerUser->user_role = $workeruserrole;
        $regSuccess = $registerUser->save();

        if ($regSuccess == true) {
            $registrationId = $registerUser->id;
            $toLogin = new RegisteredWorkerUsers();
            $toLogin->registration_id = $registrationId;
            $toLogin->save();
            $workarray = $request->work;
            if ($workarray) {
                foreach ($workarray as $espwork) {
                    DB::table('especialization')->insert([
                        'registration_id' => $registrationId,
                        'field_of_work_id' => $espwork
                    ]);
                }
            }
        }

        return $registerUser;
    }

    public function uploadWorkerImage(Request $request)
    {
        $uploadedFile = $request->file('image');
        $originalName = $uploadedFile->getClientOriginalName();
        $login_id = Auth::user()->id;
        $user_role_id = Auth::user()->user_role;
        $path = $uploadedFile->store('public/images');
        // Processing the variables to enter in DB
        $workersimg = new ImageUpload();
        $workersimg->login_id = $login_id;
        $workersimg->user_role_id = $user_role_id;
        $workersimg->file_path = $path;
        $workersimg->file_name = $originalName;

        $workersimg->save();

        // Return a response, such as the saved image model
        return response()->json(['message' => 'Image uploaded successfully', 'image' => $workersimg]);
    }

    public function getWorkerImage()
    {
        $login_id = Auth::user()->id;
        $imageUploads = ImageUpload::select('image_upload.file_path', 'image_upload.file_name')
            ->join('users', 'users.id', '=', 'image_upload.login_id')
            ->where('image_upload.login_id', '=', $login_id)
            ->get();

        foreach ($imageUploads as $image) {
            $image->url = str_replace('public/', 'storage/', asset($image->file_path));
            // $image->url = asset('storage/app/' . $image->file_path); // Hosting Path
            // Log each image's URL
        }

        return response()->json($imageUploads);
    }

    public function editWorkerImage(Request $request)
    {
        $login_id = Auth::user()->id;
        // Retrieve the file paths associated with the user
        $imageUploads = ImageUpload::where('login_id', $login_id)->get();
        foreach ($imageUploads as $imageUpload) {
            $file_path = $imageUpload->file_path;

            // Delete the file from storage
            Storage::delete($file_path);

            // Delete the record from the database
            $imageUpload->delete();
        }

        if ($imageUpload) {
            $uploadedFile = $request->file('image');
            $originalName = $uploadedFile->getClientOriginalName();
            $login_idnew = Auth::user()->id;
            $user_role_id = Auth::user()->user_role;
            $path = $uploadedFile->store('public/images');
            // Processing the variables to enter in DB
            $workersimg = new ImageUpload();
            $workersimg->login_id = $login_idnew;
            $workersimg->user_role_id = $user_role_id;
            $workersimg->file_path = $path;
            $workersimg->file_name = $originalName;

            $workersimg->save();

            // Return a response, such as the saved image model
            return response()->json(['message' => 'Image uploaded successfully', 'image' => $workersimg]);
        }
    }

    public function updateLongLat(Request $request)
    {
        $login_id = Auth::user()->id;

        $location = User::select(
            'users.latitude',
            'users.longitude'
        )
            ->get();

        if ($location->count() == 0) {
            $addLongLat = new User();
            $addLongLat->longitude = $request->longitude;
            $addLongLat->latitude = $request->latitude;
            $addLongLat->save();
            return response()->json(['message' => 'Added Successfully!'], 200);
        } else {
            User::where('id', $login_id)->update([
                'longitude' => $request->longitude,
                'latitude' => $request->latitude,
            ]);
            return response()->json(['message' => 'Updated Successfully!'], 200);
        }
    }

    public function getWorkerDetails()
    {
        $id = Auth::user()->id;

        $result = User::select(
            DB::raw("CONCAT_WS(' ', users.first_name, users.middle_name, users.last_name, users.suffix) AS name"),
            DB::raw("CONCAT(users.city_address, ' ', users.street_address) AS address"),
            'email',
            'contact_number',
            'gender',
            'date_of_birth'
        )->where('id', $id)
            ->first();

        if ($result) {
            return response()->json(['data' => $result]);
        } else {
            return response()->json(['message' => 'No Details Found'], 204);
        }
    }
}
