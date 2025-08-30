<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class LinkedinAuthController extends Controller
{
    public function redirect(){
        return Socialite::driver('linkedin')->redirect();
    }
    public function callbackLinkedin(){
        $linkedin_user = Socialite::driver('linkedin')->user();
        dd($linkedin_user);
    }
}
