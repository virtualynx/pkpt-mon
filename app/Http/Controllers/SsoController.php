<?php

namespace App\Http\Controllers;

use App\Models\UserProfile;
use App\Services\UserService;
use VLynx\Sso\VAuthSsoClient;
use Illuminate\Routing\Controller;

class SsoController extends Controller
{
    private $sso;
    private $userService;

    public function __construct(){
        $server_url = config('app.sso.server_url');
        $client_id = config('app.sso.client_id');
        $client_secret = config('app.sso.client_secret');

        $this->sso = new VAuthSsoClient($server_url, $client_id, $client_secret);
    }

    public function loginPage(){
        $server_url = config('app.sso.server_url');
        $client_id = config('app.sso.client_id');
        $client_secret = config('app.sso.client_secret');
        $server_url_local = config('app.sso.server_url_local');

        $ssoClient = new VAuthSsoClient($server_url, $client_id, $client_secret, $server_url_local);
        $ssoClient->LoginPage(['logo' => urlencode('https://www.kemnaker.go.id/assets/images/logo-color.png')]);
    }

    public function callback(){
        $params = request()->all();

        $resp = $this->sso->SsoCallbackHandler();

        if($resp['action'] == 'login'){
            $sso_user = $resp['data'];

            $redirect = '/';

            if(!empty($params['redirect'])){
                $redirect = $params['redirect'];
            }

            return redirect($redirect);
        }
    }

    public function logout(){
        session()->invalidate();

        $this->sso->Logout();
    }
}
