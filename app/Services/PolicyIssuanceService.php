<?php

namespace App\Services;

use App\Models\Offer;
use App\Models\Payment;
use App\Models\Policy;
use App\Models\Quote;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PolicyIssuanceService
{
    public function issue(Offer $offer, array $gatewayResult): Policy
    {
        return DB::transaction(function () use ($offer, $gatewayResult) {
            $offer->update(['status' => Offer::STATUS_SELECTED]);
            $offer->quote->update(['status' => Quote::STATUS_ACCEPTED]);

            $policy = Policy::create([
                'policy_number' => $this->generatePolicyNumber(),
                'offer_id'      => $offer->id,
                'client_id'     => $offer->quote->client_id,
                'vehicle_id'    => $offer->quote->vehicle_id,
                'status'        => Policy::STATUS_ACTIVE,
                'issued_at'     => now(),
                'valid_from'    => now()->toDateString(),
                'valid_until'   => now()->addMonths($offer->duration_months)->toDateString(),
            ]);

            Payment::create([
                'policy_id'              => $policy->id,
                'amount'                 => $gatewayResult['amount'],
                'currency'               => $gatewayResult['currency'],
                'status'                 => $gatewayResult['status'],
                'gateway_transaction_id' => $gatewayResult['transaction_id'],
                'gateway_response'       => $gatewayResult,
                'paid_at'                => $gatewayResult['paid_at'],
            ]);

            return $policy->load(['offer', 'client', 'vehicle', 'payment']);
        });
    }

    private function generatePolicyNumber(): string
    {
        do {
            $number = 'POL-' . now()->year . '-' . Str::upper(Str::random(5));
        } while (Policy::where('policy_number', $number)->exists());

        return $number;
    }
}
