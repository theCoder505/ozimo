<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PayPal\Rest\ApiContext;
use PayPal\Auth\OAuthTokenCredential;
use PayPal\Api\Payout;
use PayPal\Api\PayoutSenderBatchHeader;

class CornJobController extends Controller
{
    private $apiContext;

    public function __construct()
    {
        $this->apiContext = new ApiContext(
            new OAuthTokenCredential(
                config('services.paypal.PAYPAL_CLIENT_ID'),
                config('services.paypal.PAYPAL_SECRET')
            )
        );
        $this->apiContext->setConfig([
            'mode' => config('services.paypal.PAYPAL_MODE'), // 'sandbox' or 'live'
        ]);
    }

    public function sendPayment()
    {
        $email = 'sb-vg3fi29435991@business.example.com';
        $amount = '20.00';
        $payouts = new Payout();
        $senderBatchHeader = new PayoutSenderBatchHeader();

        $senderBatchHeader->setSenderBatchId(uniqid())
                          ->setEmailSubject('Payment for SB-P47SIW29581808');

        $payouts->setSenderBatchHeader($senderBatchHeader)
                ->addItem([
                    'recipient_type' => 'EMAIL',
                    'receiver'       => $email,
                    'amount'         => [
                        'value'    => $amount,
                        'currency' => 'EURO',
                    ],
                ]);

        $request = clone $payouts;
        try {
            $payouts->create(null, $this->apiContext);
            $status = $payouts->getBatchHeader()->getBatchStatus();
            // Handle successful payment
            return response()->json(['status' => $status]);
        } catch (\Exception $e) {
            // Handle payment failure
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
