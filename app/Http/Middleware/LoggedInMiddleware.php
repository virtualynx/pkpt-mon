<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LoggedInMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $userlogin = session('userlogin');

        if(empty($userlogin)){
            
            // return redirect()->to(url('/auth'));
            return redirect('/auth');
        }else{
            $test_admin = $userlogin->has_role('ADMIN');
            $test_admin2 = $userlogin->has_role('AAA');

            $a=1;
        }

        return $next($request);
    }
}
