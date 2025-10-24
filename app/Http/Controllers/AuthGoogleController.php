<?php

namespace App\Http\Controllers;

use App\Helpers\MyHelper;
use App\Models\App;
use Illuminate\Routing\Controller;
use App\Models\User;
use App\Services\JWTService;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class AuthGoogleController extends Controller
{
    private $jwt;
    private $userService;

    public function __construct(){
    }

    public function redirect(Request $request)
    {
        $params = $request->all();

        $params_key_sanitized = [];
        foreach ($params as $key => $value) {
            $newKey = str_replace('amp;', '', $key);
            // $newKey = html_entity_decode($key, ENT_QUOTES, 'UTF-8');
            $params_key_sanitized[$newKey] = $value;
        }

        // $state = [
        //     'client_id' => $params_key_sanitized['client_id'],
        // ];
        // session()->put('client_id', $params_key_sanitized['client_id']);

        if(!empty($params_key_sanitized['redirect'])){
            session()->put('redirect', $params_key_sanitized['redirect']);
        }

        return Socialite::driver('google')
            // ->with(['state' => json_encode($state)])
            ->redirect();
    }

    public function callback()
    {
        $status = 'success';
        $message = 'success';
        $redirect = '';
        
        try {
            $googleUser = Socialite::driver('google')
                // ->stateless()
                ->user();

            $user = User::query()
                ->where('email', $googleUser->email)
                ->first();

            DB::beginTransaction();
            if(!empty($user)){
                if($user->is_disabled == 1){
                    // throw new \Exception('This user is disabled');
                    throw new \Exception('User ini diblokir, hubungi admin');
                }
            }else{
                $user = new User([
                    'user_id' => $googleUser->id,
                    'username' => $googleUser->email,
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'avatar' => $googleUser->avatar,
                    'is_google_login' => 1,
                ]);
            }

            // save/update the profilepic_url
            $user->avatar = $googleUser->avatar;
            $user->save();
            DB::commit();

            session()->put('userlogin', $user);

            $redirect = session('redirect');
            if(!empty($redirect)){
                session()->remove('redirect');
            }else{
                $redirect = url('/');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            $status = 'error';
            $message = $e->getMessage();
        }

        return view('pages.auth.google-callback', [
            'status' => $status,
            'message' => $message,
            'redirect' => $redirect
        ]);
    }
}