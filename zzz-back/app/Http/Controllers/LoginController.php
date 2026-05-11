<?php

namespace App\Http\Controllers;

use Pusher\Pusher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Passport\Client as PassportClient;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $login = User::select('password', 'username', 'user_role', 'status')
            ->where('username', $request->username)
            ->first();

        $userrole = $login->user_role;
        $status = $login->status;

        if ($login) {
            if (Hash::check($request->password, $login->password)) {
                $accessgranted = PassportClient::where('password_client', 1)->first();
                if (Auth::attempt($credentials)) {
                    $response = [
                        'grant_type' => 'password',
                        'client_id' => $accessgranted->id,
                        'client_secret' => $accessgranted->secret,
                        'username' => $request->username,
                        'password' => $request->password,
                        'user_role' => $userrole,
                        'status' => $status,
                        'scope' => '*',
                    ];

                    $loginStatus = User::where('username', $request->username)
                        ->update(['status' => 1]);
                    $tokenrequest = Request::create('/oauth/token', 'post', $response);

                    $response = app()->handle($tokenrequest);

                    // Create a custom JSON response with 'status' and 'user_role'
                    $data = [
                        'access_token' => json_decode($response->getContent())->access_token,
                        'token_type' => 'Bearer',
                        'expires_in' => json_decode($response->getContent())->expires_in,
                        'status' => $status,
                        'user_role' => $userrole,
                    ];

                    return response()->json($data);
                } else {
                    // Handle authentication failure (e.g., invalid username/password combination)
                    return response()->json(['message' => 'Authentication failed'], Response::HTTP_UNAUTHORIZED);
                }
            } else {
                // Handle incorrect password
                return response()->json(['message' => 'Incorrect Credentials. Please Try Again.'], Response::HTTP_NOT_ACCEPTABLE);
            }
        } else {
            // Handle invalid username
            return response()->json(['message' => 'The username is incorrect'], Response::HTTP_NOT_ACCEPTABLE);
        }
    }

    public function logout(Request $request)
    {
        $log = Auth::user()->id;
        $updateStatus = User::where('id', $log)
            ->update(['status' => 0]);
        $request->user()->token()->revoke();
        return response()->json(['message' => 'Successfully logged out']);
    }

    public function auth(Request $request)
    {

        $user = Auth::user();

        if ($user) {
            return response()->json(['socket_id' => $request->socket_id, 'channel_name' => $request->channel_name]);
        }

        return response()->json(['error' => 'Unauthorized'], 403);
    }

    public function getpersonalinfo()
    {
        $userId = Auth::user()->id;

        $result = User::select(
            DB::raw("CONCAT_WS(' ', users.first_name, users.middle_name, users.last_name, users.suffix) AS name"),
            DB::raw("CONCAT(users.street_address, ', ', users.city_address) AS address"),
            'users.email',
            'users.contact_number'
        )
            ->where('users.id', $userId)
            ->first();

        if ($result) {
            return response()->json([
                'data' => $result
            ]);
        }
    }
}