<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;

use Illuminate\Http\JsonResponse;
use App\Services\StripeService;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class CheckoutController
{
    // app/Http/Controllers/Api/CheckoutController.php
    /**
     * Create a Stripe payment intent for the given cart total.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createIntent(Request $request): JsonResponse
    {
        Stripe::setApiKey(config('services.stripe.secret'));
        // Calcular el total en céntimos (Stripe usa céntimos)
        $amount = (int) ($request->input('total', 0) * 100);

        /** @noinspection PhpTypeInconsistencyInspection */
        $paymentIntent = PaymentIntent::create([
            'amount' => $amount,
            'currency' => 'eur',
            'automatic_payment_methods' => ['enabled' => true],
        ]);
            return response()->json([
                'clientSecret' => $paymentIntent->client_secret,
            ]);
    }


}
