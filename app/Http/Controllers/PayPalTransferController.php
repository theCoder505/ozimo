<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PayPal\Api\Payout;
use PayPal\Api\PayoutSenderBatchHeader;
use PayPal\Auth\OAuthTokenCredential;
use PayPal\Rest\ApiContext;

class PayPalTransferController extends Controller
{

    protected $apiContext;

    public function __construct()
    {
        $PAYPAL_CLIENT_ID = DB::table('siteinfos')->where('id', '1')->value('PAYPAL_CLIENT_ID');
        $PAYPAL_SECRET = DB::table('siteinfos')->where('id', '1')->value('PAYPAL_SECRET');

        $this->apiContext = new ApiContext(
            new OAuthTokenCredential(
                config($PAYPAL_CLIENT_ID),
                config($PAYPAL_SECRET)
            )
        );
    }

    public function transferMoney(Request $request)
    {
        $payouts = new \PayPal\Api\Payout();

        $senderBatchHeader = new PayoutSenderBatchHeader();
        $senderBatchHeader->setSenderBatchId(uniqid())
            ->setEmailSubject('Transfer money from owner@gmail.com to sb-p47siw29581808@personal.example.com');

        $senderItem = new \PayPal\Api\PayoutItem();
        $senderItem->setRecipientType('Email')
            ->setReceiver('sb-p47siw29581808@personal.example.com')  // Receiver's email
            ->setAmount(new \PayPal\Api\Currency('{
                "value": "50.00",
                "currency": "EUR"
            }'));

        $payouts->setSenderBatchHeader($senderBatchHeader)
            ->addItem($senderItem);

        try {
            $payouts->create(null, $this->apiContext);
            return 'Money transferred successfully';
        } catch (\Exception $ex) {
            return response()->json(['error' => $ex->getMessage()], 500);
        }
    }
    //
}
