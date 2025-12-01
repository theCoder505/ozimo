<?php

namespace App\Http\Controllers;

use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Illuminate\Http\Request;

class PayPalController extends Controller
{




    public function store()
    {
        $provider = new PayPalClient;
  
        $provider->getAccessToken();
  
        $data = json_decode('{
          "sender_batch_header": {
            "sender_batch_id": "Payouts_2023_'.time().'",
            "email_subject": "You have a payout form ItSolutionStuff.com!",
            "email_message": "You have received a payout! Thanks for using our service!"
          },
          "items": [
            {
              "recipient_type": "EMAIL",
              "amount": {
                "value": "50",
                "currency": "EUR"
              },
              "note": "Thanks for your patronage!",
              "sender_item_id": "AJTFLJCVQ6SU8",
              "receiver": "sb-p47siw29581808@personal.example.com",
              "notification_language": "fr-FR"
            }
          ]
        }', true);
  
        $response = $provider->createBatchPayout($data);
  
        return 'PayPal payment sent successfully!';
    }




    //
}
