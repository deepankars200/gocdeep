<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\BrevoEmailService;
use Carbon\Carbon;


class EmailController extends Controller
{
    //
    private $emailService;
    private $datetoday;

    public function __construct(BrevoEmailService $emailService)
    {
        $this->emailService = $emailService;
        $this->datetoday = Carbon::now()->format('d M, Y');
    }
    // This method have two arguments otp and email to place inside the template
    public function sendOtpEmail($otp, $toEmail)
    {
        $emailHtml = <<<HTML
                        <!DOCTYPE html>
                        <html lang="en">

                        <head>
                            <meta charset="UTF-8" />
                            <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                            <meta http-equiv="X-UA-Compatible" content="ie=edge" />
                            <title>Static Template</title>

                            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet" />
                        </head>

                        <body style="
                                                    margin: 0;
                                                    font-family: 'Poppins', sans-serif;
                                                    background: #ffffff;
                                                    font-size: 14px;
                                                    ">
                            <div style="
                                                        max-width: 680px;
                                                        margin: 0 auto;
                                                        padding: 45px 30px 60px;
                                                        background: #f4f7ff;
                                                        background-image: url(https://archisketch-resources.s3.ap-northeast-2.amazonaws.com/vrstyler/1661497957196_595865/email-template-background-banner);
                                                        background-repeat: no-repeat;
                                                        background-size: 800px 452px;
                                                        background-position: top center;
                                                        font-size: 14px;
                                                        color: #434343;
                                                    ">
                                <main>
                                    <div style="
                                                            margin: 0;
                                                            margin-top: 70px;
                                                            padding: 92px 30px 115px;
                                                            background: #ffffff;
                                                            border-radius: 30px;
                                                            text-align: center;
                                                        ">
                                        <div style="width: 100%;">
                                            <table style="width: 100%;margin-bottom:50px;">
                                                <tbody>
                                                    <tr style="height: 0;">
                                                        <td style="text-align: left;">
                                                            <img alt="" src="https://godsownchild.com/img/uplogobackground.png" height="30px" />
                                                        </td>
                                                        <td style="text-align: right;">
                                                            <span style="font-size: 16px; line-height: 30px; color: #0D96E4;">$this->datetoday</span>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div style="width: 100%; max-width: 489px; margin: 0 auto;">
                                            <h1 style="
                                                                margin: 0;
                                                                font-size: 24px;
                                                                font-weight: 500;
                                                                color: #1f1f1f;
                                                            ">
                                                Your OTP
                                            </h1>
                                            <p style="
                                                                margin: 0;
                                                                margin-top: 17px;
                                                                font-size: 16px;
                                                                font-weight: 500;
                                                            ">
                                                Hey Dear,
                                            </p>
                                            <p style="
                                                                margin: 0;
                                                                margin-top: 17px;
                                                                font-weight: 500;
                                                                letter-spacing: 0.56px;
                                                            ">
                                                Thank you for choosing Godsownchild. Use the following OTP
                                                to complete verification process.
                                                <span style="font-weight: 600; color: #1f1f1f;">5 minutes</span>.
                                                Do not share this code with others, including Godsownchild
                                                employees.
                                            </p>
                                            <p style="
                                                                margin: 0;
                                                                margin-top: 60px;
                                                                font-size: 40px;
                                                                font-weight: 600;
                                                                letter-spacing: 25px;
                                                                color: #ba3d4f;
                                                            ">
                                                $otp
                                            </p>
                                        </div>
                                    </div>

                                    <p style="
                                                            max-width: 400px;
                                                            margin: 0 auto;
                                                            margin-top: 90px;
                                                            text-align: center;
                                                            font-weight: 500;
                                                            color: #8c8c8c;
                                                        ">
                                        Need help? Ask at
                                        <a href="mailto:godsownchild@gmail.com"
                                            style="color: #499fb6; text-decoration: none;">godsownchild@gmail.com</a>
                                        or visit our
                                        <a href="" target="_blank" style="color: #499fb6; text-decoration: none;">Help Center</a>
                                    </p>
                                </main>

                                <footer style="
                                                        width: 100%;
                                                        max-width: 490px;
                                                        margin: 20px auto 0;
                                                        text-align: center;
                                                        border-top: 1px solid #e6ebf1;
                                                        ">
                                    <p style="
                                                            margin: 0;
                                                            margin-top: 40px;
                                                            font-size: 16px;
                                                            font-weight: 600;
                                                            color: #434343;
                                                        ">
                                        Godsownchild Company
                                    </p>
                                    <p style="margin: 0; margin-top: 8px; color: #434343;">
                                        Address 540, City, State.
                                    </p>
                                    <div style="margin: 0; margin-top: 16px;">
                                        <a href="" target="_blank" style="display: inline-block;">
                                            <img width="36px" alt="Facebook"
                                                src="https://archisketch-resources.s3.ap-northeast-2.amazonaws.com/vrstyler/1661502815169_682499/email-template-icon-facebook" />
                                        </a>
                                        <a href="" target="_blank" style="display: inline-block; margin-left: 8px;">
                                            <img width="36px" alt="Instagram"
                                                src="https://archisketch-resources.s3.ap-northeast-2.amazonaws.com/vrstyler/1661504218208_684135/email-template-icon-instagram" /></a>
                                        <a href="" target="_blank" style="display: inline-block; margin-left: 8px;">
                                            <img width="36px" alt="Twitter"
                                                src="https://archisketch-resources.s3.ap-northeast-2.amazonaws.com/vrstyler/1661503043040_372004/email-template-icon-twitter" />
                                        </a>
                                        <a href="" target="_blank" style="display: inline-block; margin-left: 8px;">
                                            <img width="36px" alt="Youtube"
                                                src="https://archisketch-resources.s3.ap-northeast-2.amazonaws.com/vrstyler/1661503195931_210869/email-template-icon-youtube" /></a>
                                    </div>
                                    <p style="margin: 0; margin-top: 16px; color: #434343;">
                                        Copyright © 2022 Company. All rights reserved.
                                    </p>
                                </footer>
                            </div>
                        </body>

                        </html>
                    HTML;

        $response = $this->emailService->sendEmail(
            $toEmail,
            substr($toEmail, 0, strpos($toEmail, '@')),
            'Verification Otp',
            $emailHtml,
            'do-not-reply@godsownchild.com',
            'godsownchild',
            'do-not-reply@godsownchild.com'
        );
        if (isset($response['error'])) {
            return response()->json(['message' => 'Failed to send email', 'error' => $response['error']], 500);
        }

        return;
    }
    public function sendResetEmail($url, $toEmail)
    {
        $emailHtml = <<<HTML
                        <!DOCTYPE html>
                        <html lang="en">

                        <head>
                            <meta charset="UTF-8" />
                            <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                            <meta http-equiv="X-UA-Compatible" content="ie=edge" />
                            <title>Reset Password Template</title>

                            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet" />
                        </head>

                        <body style="
                                                    margin: 0;
                                                    font-family: 'Poppins', sans-serif;
                                                    background: #ffffff;
                                                    font-size: 14px;
                                                    ">
                            <div style="
                                                        max-width: 680px;
                                                        margin: 0 auto;
                                                        padding: 45px 30px 60px;
                                                        background: #f4f7ff;
                                                        background-image: url(https://archisketch-resources.s3.ap-northeast-2.amazonaws.com/vrstyler/1661497957196_595865/email-template-background-banner);
                                                        background-repeat: no-repeat;
                                                        background-size: 800px 452px;
                                                        background-position: top center;
                                                        font-size: 14px;
                                                        color: #434343;
                                                    ">
                                <main>
                                    <div style="
                                                            margin: 0;
                                                            margin-top: 70px;
                                                            padding: 92px 30px 115px;
                                                            background: #ffffff;
                                                            border-radius: 30px;
                                                            text-align: center;
                                                        ">
                                        <div style="width: 100%;">
                                            <table style="width: 100%;margin-bottom:50px;">
                                                <tbody>
                                                    <tr style="height: 0;">
                                                        <td style="text-align: left;">
                                                            <img alt="" src="https://godsownchild.com/img/uplogobackground.png" height="30px" />
                                                        </td>
                                                        <td style="text-align: right;">
                                                            <span style="font-size: 16px; line-height: 30px; color: #0D96E4;"> $this->datetoday</span>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div style="width: 100%; max-width: 489px; margin: 0 auto;">
                                            <h1 style="
                                                                margin: 0;
                                                                font-size: 24px;
                                                                font-weight: 500;
                                                                color: #1f1f1f;
                                                            ">
                                                Reset Your Password
                                            </h1>
                                            <p style="
                                                                margin: 0;
                                                                margin-top: 17px;
                                                                font-size: 16px;
                                                                font-weight: 500;
                                                            ">
                                                Hey Dear,
                                            </p>
                                            <p style="
                                                                margin: 0;
                                                                margin-top: 17px;
                                                                font-weight: 500;
                                                                letter-spacing: 0.56px;
                                                            ">
                                                Thank you for choosing Godsownchild. Use the following LINK
                                                to complete reset password process.
                                                <span style="font-weight: 600; color: #1f1f1f;">5 minutes</span>.
                                                Do not share this link with others, including Godsownchild
                                                employees.
                                            </p>
                                            <p style="
                                                                margin: 0;
                                                                margin-top: 60px;
                                                                font-size: 40px;
                                                                font-weight: 600;
                                                                letter-spacing: 25px;
                                                                color:rgb(85, 111, 243);
                                                            ">
                                                <a href="$url">Link</a>
                                            </p>
                                        </div>
                                    </div>

                                    <p style="
                                                            max-width: 400px;
                                                            margin: 0 auto;
                                                            margin-top: 90px;
                                                            text-align: center;
                                                            font-weight: 500;
                                                            color: #8c8c8c;
                                                        ">
                                        Need help? Ask at
                                        <a href="mailto:godsownchild@gmail.com"
                                            style="color: #499fb6; text-decoration: none;">godsownchild@gmail.com</a>
                                        or visit our
                                        <a href="" target="_blank" style="color: #499fb6; text-decoration: none;">Help Center</a>
                                    </p>
                                </main>

                                <footer style="
                                                        width: 100%;
                                                        max-width: 490px;
                                                        margin: 20px auto 0;
                                                        text-align: center;
                                                        border-top: 1px solid #e6ebf1;
                                                        ">
                                    <p style="
                                                            margin: 0;
                                                            margin-top: 40px;
                                                            font-size: 16px;
                                                            font-weight: 600;
                                                            color: #434343;
                                                        ">
                                        Godsownchild Company
                                    </p>
                                    <p style="margin: 0; margin-top: 8px; color: #434343;">
                                        Address 540, City, State.
                                    </p>
                                    <div style="margin: 0; margin-top: 16px;">
                                        <a href="" target="_blank" style="display: inline-block;">
                                            <img width="36px" alt="Facebook"
                                                src="https://archisketch-resources.s3.ap-northeast-2.amazonaws.com/vrstyler/1661502815169_682499/email-template-icon-facebook" />
                                        </a>
                                        <a href="" target="_blank" style="display: inline-block; margin-left: 8px;">
                                            <img width="36px" alt="Instagram"
                                                src="https://archisketch-resources.s3.ap-northeast-2.amazonaws.com/vrstyler/1661504218208_684135/email-template-icon-instagram" /></a>
                                        <a href="" target="_blank" style="display: inline-block; margin-left: 8px;">
                                            <img width="36px" alt="Twitter"
                                                src="https://archisketch-resources.s3.ap-northeast-2.amazonaws.com/vrstyler/1661503043040_372004/email-template-icon-twitter" />
                                        </a>
                                        <a href="" target="_blank" style="display: inline-block; margin-left: 8px;">
                                            <img width="36px" alt="Youtube"
                                                src="https://archisketch-resources.s3.ap-northeast-2.amazonaws.com/vrstyler/1661503195931_210869/email-template-icon-youtube" /></a>
                                    </div>
                                    <p style="margin: 0; margin-top: 16px; color: #434343;">
                                        Copyright © 2022 Company. All rights reserved.
                                    </p>
                                </footer>
                            </div>
                        </body>

                        </html>
                    HTML;

        $response = $this->emailService->sendEmail(
            $toEmail,
            substr($toEmail, 0, strpos($toEmail, '@')),
            'Reset Password Link',
            $emailHtml,
            'do-not-reply@godsownchild.com',
            'godsownchild',
            'do-not-reply@godsownchild.com'
        );
        if (isset($response['error'])) {
            return response()->json(['message' => 'Failed to send email', 'error' => $response['error']], 500);
        }

        return;
    }

    public function successfulRegistration($toEmail, $name)
    {
        $emailHtml = <<<HTML
                        <!DOCTYPE html>
                        <html lang="en">

                        <head>
                            <meta charset="UTF-8" />
                            <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                            <meta http-equiv="X-UA-Compatible" content="ie=edge" />
                            <title>Static Template</title>

                            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet" />
                        </head>

                        <body style="
                                                    margin: 0;
                                                    font-family: 'Poppins', sans-serif;
                                                    background: #ffffff;
                                                    font-size: 14px;
                                                    ">
                            <div style="
                                                        max-width: 680px;
                                                        margin: 0 auto;
                                                        padding: 45px 30px 60px;
                                                        background: #f4f7ff;
                                                        background-image: url(https://archisketch-resources.s3.ap-northeast-2.amazonaws.com/vrstyler/1661497957196_595865/email-template-background-banner);
                                                        background-repeat: no-repeat;
                                                        background-size: 800px 452px;
                                                        background-position: top center;
                                                        font-size: 14px;
                                                        color: #434343;
                                                    ">
                                <main>
                                    <div style="
                                                            margin: 0;
                                                            margin-top: 70px;
                                                            padding: 92px 30px 115px;
                                                            background: #ffffff;
                                                            border-radius: 30px;
                                                            text-align: center;
                                                        ">
                                        <div style="width: 100%;">
                                            <table style="width: 100%;margin-bottom:50px;">
                                                <tbody>
                                                    <tr style="height: 0;">
                                                        <td style="text-align: left;">
                                                            <img alt="" src="https://godsownchild.com/img/uplogobackground.png" height="30px" />
                                                        </td>
                                                        <td style="text-align: right;">
                                                            <span style="font-size: 16px; line-height: 30px; color: #0D96E4;">$this->datetoday</span>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div style="width: 100%; max-width: 489px; margin: 0 auto;">
                                            <h1 style="
                                                                margin: 0;
                                                                font-size: 24px;
                                                                font-weight: 500;
                                                                color: #33cc33;
                                                            ">
                                                Successful Registration
                                            </h1>
                                            <p style="
                                                                margin: 0;
                                                                margin-top: 17px;
                                                                font-size: 16px;
                                                                font-weight: 500;
                                                            ">
                                                Hey $name,
                                            </p>
                                            <p style="
                                                                margin: 0;
                                                                margin-top: 17px;
                                                                font-weight: 500;
                                                                letter-spacing: 0.56px;
                                                            ">
                                                Thank you for choosing Godsownchild. You have registered into <span style="font-weight: 600; color: #0D96E4;">godsownchild.com</span> successfully.
                                            </p>
                                        </div>
                                    </div>

                                    <p style="
                                                            max-width: 400px;
                                                            margin: 0 auto;
                                                            margin-top: 90px;
                                                            text-align: center;
                                                            font-weight: 500;
                                                            color: #8c8c8c;
                                                        ">
                                        Need help? Ask at
                                        <a href="mailto:godsownchild@gmail.com"
                                            style="color: #499fb6; text-decoration: none;">godsownchild@gmail.com</a>
                                        or visit our
                                        <a href="" target="_blank" style="color: #499fb6; text-decoration: none;">Help Center</a>
                                    </p>
                                </main>

                                <footer style="
                                                        width: 100%;
                                                        max-width: 490px;
                                                        margin: 20px auto 0;
                                                        text-align: center;
                                                        border-top: 1px solid #e6ebf1;
                                                        ">
                                    <p style="
                                                            margin: 0;
                                                            margin-top: 40px;
                                                            font-size: 16px;
                                                            font-weight: 600;
                                                            color: #434343;
                                                        ">
                                        Godsownchild Company
                                    </p>
                                    <p style="margin: 0; margin-top: 8px; color: #434343;">
                                        Address 540, City, State.
                                    </p>
                                    <div style="margin: 0; margin-top: 16px;">
                                        <a href="" target="_blank" style="display: inline-block;">
                                            <img width="36px" alt="Facebook"
                                                src="https://archisketch-resources.s3.ap-northeast-2.amazonaws.com/vrstyler/1661502815169_682499/email-template-icon-facebook" />
                                        </a>
                                        <a href="" target="_blank" style="display: inline-block; margin-left: 8px;">
                                            <img width="36px" alt="Instagram"
                                                src="https://archisketch-resources.s3.ap-northeast-2.amazonaws.com/vrstyler/1661504218208_684135/email-template-icon-instagram" /></a>
                                        <a href="" target="_blank" style="display: inline-block; margin-left: 8px;">
                                            <img width="36px" alt="Twitter"
                                                src="https://archisketch-resources.s3.ap-northeast-2.amazonaws.com/vrstyler/1661503043040_372004/email-template-icon-twitter" />
                                        </a>
                                        <a href="" target="_blank" style="display: inline-block; margin-left: 8px;">
                                            <img width="36px" alt="Youtube"
                                                src="https://archisketch-resources.s3.ap-northeast-2.amazonaws.com/vrstyler/1661503195931_210869/email-template-icon-youtube" /></a>
                                    </div>
                                    <p style="margin: 0; margin-top: 16px; color: #434343;">
                                        Copyright © 2022 Company. All rights reserved.
                                    </p>
                                </footer>
                            </div>
                        </body>

                        </html>
                    HTML;

        $response = $this->emailService->sendEmail(
            $toEmail,
            $name,
            'Registration Successful',
            $emailHtml,
            'do-not-reply@godsownchild.com',
            'godsownchild',
            'do-not-reply@godsownchild.com'
        );
        if (isset($response['error'])) {
            return response()->json(['message' => 'Failed to send email', 'error' => $response['error']], 500);
        }

        return;
    }
    public function sendEventEmail($toEmail, $subject, $bodyMsg)
    {
        $name = substr($toEmail, 0, strpos($toEmail, '@'));
        $emailHtml = <<<HTML
                        <!DOCTYPE html>
                        <html lang="en">

                        <head>
                            <meta charset="UTF-8" />
                            <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                            <meta http-equiv="X-UA-Compatible" content="ie=edge" />
                            <title>Static Template</title>

                            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet" />
                        </head>

                        <body style="
                                                    margin: 0;
                                                    font-family: 'Poppins', sans-serif;
                                                    background: #ffffff;
                                                    font-size: 14px;
                                                    ">
                            <div style="
                                                        max-width: 680px;
                                                        margin: 0 auto;
                                                        padding: 45px 30px 60px;
                                                        background: #f4f7ff;
                                                        background-image: url(https://archisketch-resources.s3.ap-northeast-2.amazonaws.com/vrstyler/1661497957196_595865/email-template-background-banner);
                                                        background-repeat: no-repeat;
                                                        background-size: 800px 452px;
                                                        background-position: top center;
                                                        font-size: 14px;
                                                        color: #434343;
                                                    ">
                                <main>
                                    <div style="
                                                            margin: 0;
                                                            margin-top: 70px;
                                                            padding: 92px 30px 115px;
                                                            background: #ffffff;
                                                            border-radius: 30px;
                                                            text-align: center;
                                                        ">
                                        <div style="width: 100%;">
                                            <table style="width: 100%;margin-bottom:50px;">
                                                <tbody>
                                                    <tr style="height: 0;">
                                                        <td style="text-align: left;">
                                                            <img alt="" src="https://godsownchild.com/img/uplogobackground.png" height="30px" />
                                                        </td>
                                                        <td style="text-align: right;">
                                                            <span style="font-size: 16px; line-height: 30px; color: #0D96E4;">$this->datetoday</span>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div style="width: 100%; max-width: 489px; margin: 0 auto;">
                                            <h1 style="
                                                                margin: 0;
                                                                font-size: 24px;
                                                                font-weight: 500;
                                                                color: #33cc33;
                                                            ">
                                                $subject
                                            </h1>
                                            <p style="
                                                                margin: 0;
                                                                margin-top: 17px;
                                                                font-size: 16px;
                                                                font-weight: 500;
                                                            ">
                                                Hey $name,
                                            </p>
                                            <p style="
                                                                margin: 0;
                                                                margin-top: 17px;
                                                                font-weight: 500;
                                                                letter-spacing: 0.56px;
                                                            ">
                                                $bodyMsg
                                            </p>
                                        </div>
                                    </div>

                                    <p style="
                                                            max-width: 400px;
                                                            margin: 0 auto;
                                                            margin-top: 90px;
                                                            text-align: center;
                                                            font-weight: 500;
                                                            color: #8c8c8c;
                                                        ">
                                        Need help? Ask at
                                        <a href="mailto:godsownchild@gmail.com"
                                            style="color: #499fb6; text-decoration: none;">godsownchild@gmail.com</a>
                                        or visit our
                                        <a href="" target="_blank" style="color: #499fb6; text-decoration: none;">Help Center</a>
                                    </p>
                                </main>

                                <footer style="
                                                        width: 100%;
                                                        max-width: 490px;
                                                        margin: 20px auto 0;
                                                        text-align: center;
                                                        border-top: 1px solid #e6ebf1;
                                                        ">
                                    <p style="
                                                            margin: 0;
                                                            margin-top: 40px;
                                                            font-size: 16px;
                                                            font-weight: 600;
                                                            color: #434343;
                                                        ">
                                        Godsownchild Company
                                    </p>
                                    <p style="margin: 0; margin-top: 8px; color: #434343;">
                                        Address 540, City, State.
                                    </p>
                                    <div style="margin: 0; margin-top: 16px;">
                                        <a href="" target="_blank" style="display: inline-block;">
                                            <img width="36px" alt="Facebook"
                                                src="https://archisketch-resources.s3.ap-northeast-2.amazonaws.com/vrstyler/1661502815169_682499/email-template-icon-facebook" />
                                        </a>
                                        <a href="" target="_blank" style="display: inline-block; margin-left: 8px;">
                                            <img width="36px" alt="Instagram"
                                                src="https://archisketch-resources.s3.ap-northeast-2.amazonaws.com/vrstyler/1661504218208_684135/email-template-icon-instagram" /></a>
                                        <a href="" target="_blank" style="display: inline-block; margin-left: 8px;">
                                            <img width="36px" alt="Twitter"
                                                src="https://archisketch-resources.s3.ap-northeast-2.amazonaws.com/vrstyler/1661503043040_372004/email-template-icon-twitter" />
                                        </a>
                                        <a href="" target="_blank" style="display: inline-block; margin-left: 8px;">
                                            <img width="36px" alt="Youtube"
                                                src="https://archisketch-resources.s3.ap-northeast-2.amazonaws.com/vrstyler/1661503195931_210869/email-template-icon-youtube" /></a>
                                    </div>
                                    <p style="margin: 0; margin-top: 16px; color: #434343;">
                                        Copyright © 2022 Company. All rights reserved.
                                    </p>
                                </footer>
                            </div>
                        </body>

                        </html>
                    HTML;

        $response = $this->emailService->sendEmail(
            $toEmail,
            substr($toEmail, 0, strpos($toEmail, '@')),
            $subject,
            $emailHtml,
            'do-not-reply@godsownchild.com',
            'godsownchild',
            'do-not-reply@godsownchild.com'
        );
        if (isset($response['error'])) {
            return response()->json(['message' => 'Failed to send email', 'error' => $response['error']], 500);
        }

        return;
    }

}

