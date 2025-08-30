<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class SmsController extends Controller
{
    public function sendSms($toNumbers,$otp)
    {
        if (is_array($toNumbers)) {
            $toNumbers = implode(',', $toNumbers);
        }
        $apiKey = env('SMS_API_KEY');
        $senderId = env('SMS_SENDER_ID');
        $message = "Dear User, Your OTP for mobile number verification is $otp. Valid for the next 10 minutes. Please do not share this OTP. Regards, GodsOwnChild Team";
        $apiUrl = "http://sms160.simplydial-mks.com/vb/apikey.php";

        // Make API request
        $response = Http::get($apiUrl, [
            'apikey' => $apiKey,
            'senderid' => $senderId,
            'number' => $toNumbers,
            'message' => $message,
        ]);


        return [
            'success' => $response->successful(),
            'status' => $response->status(),
            'body' => $response->body(),
        ];
    }
}
