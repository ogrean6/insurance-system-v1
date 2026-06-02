<?php

namespace App\Services;

use App\Models\Offer;
use Illuminate\Support\Str;

class PaymentGatewayService
{
    public function process(Offer $offer, array $card): array
    {
        $transactionId = 'TXN-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));

        $declined = str_ends_with(preg_replace('/\s+/', '', $card['number']), '0000');

        if ($declined) {
            return [
                'success'        => false,
                'transaction_id' => $transactionId,
                'status'         => 'failed',
                'message'        => 'Card was declined by the issuer.',
                'amount'         => $offer->premium_amount,
                'currency'       => $offer->premium_currency,
                'paid_at'        => null,
            ];
        }

        return [
            'success'        => true,
            'transaction_id' => $transactionId,
            'status'         => 'succeeded',
            'message'        => 'Payment processed successfully.',
            'amount'         => $offer->premium_amount,
            'currency'       => $offer->premium_currency,
            'paid_at'        => now()->toIso8601String(),
        ];
    }
}
