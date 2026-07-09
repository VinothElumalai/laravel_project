<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Vonage\Client;
use Vonage\Client\Credentials\Basic;
use Vonage\SMS\Message\SMS;
use Vonage\Messages\Channel\SMS\SMSText;

class SmsController extends Controller
{

public function send()
{
    $client = new Client(
        new Basic(
            env('VONAGE_API_KEY'),
            env('VONAGE_API_SECRET')
        )
    );

    $sms = new SMSText(
        "+917397134745",
        "Vonage",
        "Payment Received. Amount: Rs.500. Transaction ID: TXN123456. Thank you for your purchase!"
    );

    $response = $client->messages()->send($sms);

    return response()->json($response);
}
}
