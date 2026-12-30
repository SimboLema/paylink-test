<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CallbackController extends Controller
{
    public function Callback(Request $request){
        $body = $request->getContent();

        $signature = $request ->header('X-Paylink-Signature');

        $secret = config('services.paylink.secret');

        $expected = hash_hmac('256', $body,$secret);

        if(!$signature || !hash_equals($expected, $signature)){
            return response()->json([
                'error' => 'Missing or wrong signature',
            ],401);
        }
         
        $data = json_decode($body, true);

    }
}
