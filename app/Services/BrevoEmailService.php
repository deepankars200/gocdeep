<?php

namespace App\Services;

use GuzzleHttp\Client;
use SendinBlue\Client\Configuration;
use SendinBlue\Client\Api\TransactionalEmailsApi;

class BrevoEmailService
{
    private $emailApi;

    public function __construct()
    {
        $config = Configuration::getDefaultConfiguration()->setApiKey('api-key', env('BREVO_API_KEY'));
        $this->emailApi = new TransactionalEmailsApi(new Client(), $config);
    }

    /**
     * Send an email via Brevo.
     *
     * @param string $toEmail
     * @param string $toName
     * @param string $subject
     * @param string $htmlContent
     * @param string|null $fromEmail
     * @param string|null $fromName
     * @return mixed
     */
    public function sendEmail($toEmail, $toName, $subject, $htmlContent, $fromEmail = null, $fromName = null,$replyToEmail=null)
    {
        try {
            $senderEmail = $fromEmail ?? config('mail.from.address');
            $senderName = $fromName ?? config('mail.from.name');
            $email = [
                'sender' => ['email' => $senderEmail, 'name' => $senderName],
                'to' => [['email' => $toEmail, 'name' => $toName]],
                'replyTo' => ['email' => $replyToEmail],
                'subject' => $subject,
                'htmlContent' => $htmlContent,
            ];
            return $this->emailApi->sendTransacEmail($email);
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }
}
