<?php

namespace App\Services;

use Vonage\Client;
use Vonage\Client\Credentials\Basic;
use Vonage\SMS\Message\SMS;

class SmsService
{
    protected Client $client;

    public function __construct()
    {
        $credentials = new Basic(
            env('VONAGE_API_KEY'),
            env('VONAGE_API_SECRET')
        );

        $this->client = new Client($credentials);
    }

    /**
     * Send SMS
     *
     * @param string $mobile
     * @param string $message
     * @return array
     */
    public function sendSms(string $mobile, string $message): array
    {
        try {
            $response = $this->client->sms()->send(
                new SMS(
                    $mobile,
                    env('VONAGE_FROM'),
                    $message
                )
            );

            $sms = $response->current();

            if ($sms->getStatus() == 0) {
                return [
                    'success' => true,
                    'status' => $sms->getStatus(),
                    'message_id' => $sms->getMessageId(),
                    'message' => 'SMS sent successfully.'
                ];
            }

            return [
                'success' => false,
                'status' => $sms->getStatus(),
                'message' => $sms->getErrorText()
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'status' => 500,
                'message' => $e->getMessage()
            ];
        }
    }
}
