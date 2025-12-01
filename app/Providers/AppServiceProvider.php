<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {


        $appname = DB::table('siteinfos')->where('id', 1)->value('main_sitename');
        $contact_email = DB::table('siteinfos')->where('id', 1)->value('email');
        $sitelogo = DB::table('siteinfos')->where('id', 1)->value('sitelogo');
        $siteicon = DB::table('siteinfos')->where('id', 1)->value('siteicon');
        $brand_location = DB::table('siteinfos')->where('id', 1)->value('brand_location');
        $phone = DB::table('siteinfos')->where('id', 1)->value('phone');
        $whatsapp = DB::table('siteinfos')->where('id', 1)->value('whatsapp');
        $linkedIn = DB::table('siteinfos')->where('id', 1)->value('linkedin');
        $fb = DB::table('siteinfos')->where('id', 1)->value('facebook');
        $insta = DB::table('siteinfos')->where('id', 1)->value('instagram');
        $tweet = DB::table('siteinfos')->where('id', 1)->value('tweeter');
        $currency = DB::table('siteinfos')->where('id', 1)->value('PAYPAL_CURRENCY');

        $santodomingo = DB::table('siteinfos')->where('id', 1)->value('santodomingo');
        $saintanthony = DB::table('siteinfos')->where('id', 1)->value('saintanthony');
        $icry = DB::table('siteinfos')->where('id', 1)->value('icry');
        $carobtree = DB::table('siteinfos')->where('id', 1)->value('carobtree');
        $cauquenes = DB::table('siteinfos')->where('id', 1)->value('cauquenes');
        $per_class_amount = DB::table('siteinfos')->where('id', 1)->value('per_class_amount');
        

        View::share('contact_email', $contact_email);
        View::share('sitelogo', $sitelogo);
        View::share('siteicon', $siteicon);
        View::share('brand_location', $brand_location);
        View::share('phone', $phone);
        View::share('whatsapp', $whatsapp);
        View::share('linkedIn', $linkedIn);
        View::share('fb', $fb);
        View::share('insta', $insta);
        View::share('tweet', $tweet);
        
        View::share('santodomingo', $santodomingo);
        View::share('saintanthony', $saintanthony);
        View::share('icry', $icry);
        View::share('carobtree', $carobtree);
        View::share('cauquenes', $cauquenes);
        View::share('currency', $currency);
        
        View::share('appname', $appname);
        View::share('per_class_amount', $per_class_amount);

        //
    }
}
