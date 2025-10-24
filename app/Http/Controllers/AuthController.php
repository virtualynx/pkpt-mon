<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;

class AuthController extends Controller
{
    private $sso;
    private $userService;

    public function __construct(){
    }

    public function loginPage(){
        //check if already login

        $params = request()->all();

        return view('pages.auth.login', [
            'url_query' => http_build_query($params)
        ]);
    }

    public function doLogin(){
        throw new \Exception('Not implemented yet');
    }

    public function logout(){
        session()->invalidate();

        return redirect('/auth');
    }
}
