<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\PersonalAccessToken;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function login(Request $request)
    {
        // Validation rules
        $rules = [
            'email' => 'required|email',
            'password' => 'required',
        ];

        // Validate the request data
        $validatedData = $request->validate($rules);

        // Attempt to authenticate the user
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if ($user->active_status === 'inactive') {
                Auth::logout();
                abort(403, 'Your account is inactive. Please contact the administrator.');
            }

            // **Step 1: Request an HR API token**
            $response = Http::post(config('services.hr_backend') . 'api/external-auth', [
                'email' => $user->email,
            ]);

            if ($response->successful()) {
                $hrToken = $response->json('token');
                session([
                    'hr_token' => $hrToken,
                ]);
            }

            return redirect()->intended('/');
        }

        return redirect()->route('login')->with('error', 'Invalid credentials.');
    }

    public function logout(Request $request)
    {


        try {
            $user = Auth::user();
            // dd($user);
            if ($user) {
                // Retrieve and delete all personal access tokens
                $user->tokens()->delete();

                Auth::logout();
                if (session()->has('hr_token')) {
                    if ($user) {
                        // Send logout request to HR system
                        Http::post(config('services.hr_backend') . 'api/logout', [
                            'user_id' => $user->id,
                        ]);
                    }
                    session()->forget('hr_token');
                }

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->with('message', 'Logged out successfully.');
            } else {

                return response()->json(['error' => 'User not found'], 404);
            }
        } catch (\Throwable $th) {
             return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function externalAuth(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        // Generate a Sanctum token for HR authentication
        $token = $user->createToken('Main-Sync-Token')->plainTextToken;

        return response()->json([
            'token' => $token,
        ]);
    }

    public function authUserDetails(Request $request)
    {
        try {
            $hashedToken = Crypt::decryptString($request->token);
            $token = PersonalAccessToken::findToken($hashedToken);
            $user = $token->tokenable;

            if (!$user) {
                return response()->json(['error' => 'Invalid user'], 401);
            }
            return response()->json([
                'role' => $user->getRoleNames()->first(),
                'permissions' => $user->getAllPermissions()->pluck('name')->toArray(),
                'user' => $user,
                'avatar' => $user->avatar,
                'token' => $hashedToken,
            ]);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }
}
