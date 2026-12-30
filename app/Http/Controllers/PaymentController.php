<?php

namespace App\Http\Controllers;

use App\Models\Merchant;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    // apa we create paymnt

    public function store(Request $request){
        $key = $request->header('Idempotency-Key');

        if(!$key){
            return response()->json([
                'error' => 'Key required'
            ],400);
        }

        $validator = Validator::make($request->all(),[
            'merchant_id' => 'string|required',
            'amount' => 'required|integer',
            'phone' => ['required', 'regex: /255[0-9]{8}$/']
        ]);


        if($validator->fails()){
            return response()->json([
                'error' => $validator->errors()->all()
            ],400);
        }

        $merchant = Merchant::where('merchant_id', $request->merchant_id)->first();

        if(!$merchant){
            return response()->json([
                'error' => 'Merchant Not Found'
            ],400);
        }

        //if any existing paymnt

        $existing = Payment::where('idempotency_key', $key)->first();

        if($existing){
            return response()->json(
                $existing,201
            );
        }

        //create payment

        $payment = Payment::create([
            'payment_id' => 'paylink_'.Str::random(8),
            'merchant_id' => $request->merchant_id,
            'amount'=> $request->amount,
            'phone' => $request->phone,
            'fee' => 0,
            'status' => 'pending',
            'idempotency_key' => $key
        ]);

        return response()->json($payment,201);

    }

    //function of getting payment

    public function show($id){
        $payment = Payment::where('payment_id', $id)->first();


        return response()->json($payment);
    }

    //merchant balance 

    public function balance($id){
        $merchant = Merchant::where('merchant_id', $id)->first();

        return response()->json([
            'merchant_id'=> $merchant->merchant_id,
            'balance' => $merchant->balance,
        ]);
    }
}
