<?php

namespace App\Rules;

use Closure;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Contracts\Validation\ValidationRule;

class Recaptcha implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $recaptchaResponse = request('g-recaptcha-response');
        $secretKey         = env('GOOGLE_RECAPTCHA_SECRET_KEY');

        $verifyResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret'   => $secretKey,
            'response' => $recaptchaResponse,
            'remoteip' => request()->ip(),
        ]);

        $responseData = $verifyResponse->json();

        if (! $responseData['success']) {
            // return back()->with('error', 'reCAPTCHA verification failed. Please try again.');
            $fail('reCAPTCHA verification failed. Please try again.');
        }
    }
}
