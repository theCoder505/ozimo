<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Omnipay\Omnipay;
use Illuminate\Support\Facades\Cookie;

class PayPalSendController extends Controller
{



    private $gateway;

    public function __construct()
    {
        $PAYPAL_CLIENT_ID = DB::table('siteinfos')->where('id', '1')->value('PAYPAL_CLIENT_ID');
        $PAYPAL_SECRET = DB::table('siteinfos')->where('id', '1')->value('PAYPAL_SECRET');

        $this->gateway = Omnipay::create('PayPal_Rest');
        $this->gateway->setClientId($PAYPAL_CLIENT_ID);
        $this->gateway->setSecret($PAYPAL_SECRET);
        $this->gateway->setTestMode(true);
    }




    public function pay($subsription_type, $subsription_name)
    {
        $PAYPAL_CURRENCY = DB::table('siteinfos')->where('id', '1')->value('PAYPAL_CURRENCY');
        $subsription_amount = DB::table('pricing_packages')->where('pacakage_type', $subsription_type)->where('package_name', $subsription_name)->limit(1)->value('package_amount');

        try {
            $response = $this->gateway->purchase(array(
                'amount' => $subsription_amount,
                'currency' => $PAYPAL_CURRENCY,
                'returnUrl' => url('/payment-success/' . $subsription_type . '/' . $subsription_name),
                'cancelUrl' => url('/payment-error'),
            ))->send();

            if ($response->isRedirect()) {
                $response->redirect();
            } else {
                return $response->getMessage();
            }
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }



    public function success(Request $request, $subsription_type, $subsription_name)
    {
        $user_serial = Cookie::get('logger_sno');
        $PAYPAL_CURRENCY = DB::table('siteinfos')->where('id', '1')->value('PAYPAL_CURRENCY');

        if ($request->input('paymentId') && $request->input('PayerID')) {
            $transaction = $this->gateway->completePurchase(array(
                'payer_id' => $request->input('PayerID'),
                'transactionReference' => $request->input('paymentId')
            ));

            $response = $transaction->send();

            if ($response->isSuccessful()) {
                $arr = $response->getData();

                $final_payment_id = $arr['id'];
                $final_payer_id = $arr['payer']['payer_info']['payer_id'];
                $final_payer_email = $arr['payer']['payer_info']['email'];
                $final_amount = $arr['transactions'][0]['amount']['total'];
                $final_currency = $PAYPAL_CURRENCY;
                $final_payment_status = $arr['state'];


                $insert_payment = DB::table('payments')->insert([
                    'subscriber_id' => $user_serial,
                    'subsription_name' => $subsription_name,
                    'subsription_type' => $subsription_type,
                    'payment_id' => $final_payment_id,
                    'payer_id' => $final_payer_id,
                    'payer_email' => $final_payer_email,
                    'amount' => $final_amount,
                    'currency' => $final_currency,
                    'payment_status' => $final_payment_status,
                ]);

                return redirect('/')->with('alertMsg', 'Payment Is Successful! Your Transaction ID Is: ' . $arr['id'])->with('alertType', 'success');
            } else {
                return $response->getMessage();
            }
        } else {
            return 'Payment Is Declined!!';
            // return back()->with('alertMsg', 'Payment Is Declined!')->with('alertType', 'error');
        }
    }











    public function error()
    {
        return 'User Declined The Payment!!';
    }

    //
}
