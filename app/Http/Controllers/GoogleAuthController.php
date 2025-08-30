<?php

namespace App\Http\Controllers;

use App\Models\GocTempUser;
use App\Models\User;
use App\Models\UserLoginHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Laravel\Socialite\Facades\Socialite;
use App\Services\BrevoEmailService;
use Illuminate\Support\Facades\Session;

class GoogleAuthController extends Controller
{
    private $emailService;

    public function __construct(BrevoEmailService $emailService)
    {
        $this->emailService = $emailService;
    }
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callbackGoogle()
    {
        $google_user = Socialite::driver('google')->user();
        $existingUser = User::where('google_id', $google_user->getId())
            ->orWhere('email', $google_user->getEmail())
            ->first();
        if (!$existingUser) {
            $tempUser = GocTempUser::where('google_id', $google_user->getId())
                ->orWhere('signup_via', $google_user->getEmail())
                ->first();
            if ($tempUser) {
                $tempUser->temp_otp_verified = "True";
                $tempUser->google_id = $google_user->getId();
                $tempUser->signup_via = $google_user->getEmail();
                $tempUser = $tempUser->save();
            } else {
                $tempUser = GocTempUser::create([
                    'temp_otp_verified' => 'True',
                    'google_id' => $google_user->getId(),
                    'signup_via' => $google_user->getEmail(),
                    'user_created' => 'False'
                ]);
            }
            Session::put('InputData',$google_user->getEmail());
            return view('frontend.pages.user-details-form');
        } else {
            if ($existingUser->google_id == null) {
                $existingUser->google_id = $google_user->getId();
                $existingUser->save();
            }
            // if user already exists then login the user
            Auth::login($existingUser);
            $token = request()->user()->createToken('access-token');


            $update_crediantal = User::where('u_id', Auth::user()->u_id)->update(
                [
                    'last_login_date' => today_date_flat(),
                    'last_login_time' => today_time(),
                    'user_status' => 'Active',
                    'logged_in_status' => "Login",
                ]
            );
            $api_login = get_ip_detail(get_client_ip());
            $update_login_status = UserLoginHistory::updateOrCreate(
                [
                    'login_ip' => get_client_ip(),
                ],
                [
                    'u_id' => Auth::user()->u_id,
                    'login_browser' => get_client_browser(),
                    'login_ip' => get_client_ip(),
                    'login_date' => today_date(),
                    'login_time' => today_time(),
                    'login_os' => getOS(),
                    'login_city' => $api_login['city'],
                    'login_state' => $api_login['state'],
                    'login_country' => $api_login['country'],
                    'login_zipcode' => $api_login['zipcode'],
                    'coordinate_x' => $api_login['cor-x'],
                    'coordinate_y' => $api_login['cor-y'],
                    'login_status' => '1',
                ]
            );
            $UpdateTempUser = GocTempUser::where('signup_via', $google_user->getEmail())->update([
                'user_created' => 'True',
            ]);
            return view('frontend.pages.user_dashboard');
        }
        // try{
        //     dd($google_user);
        //     $user = User::where('google_id',$google_user->getId())->first();
        // } catch(\Throwable $th){
        //     dd('catch block executed due to error');
        // }
    }
}
