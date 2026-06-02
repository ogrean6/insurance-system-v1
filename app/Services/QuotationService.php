<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Offer;
use App\Models\Quote;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class QuotationService
{
    private const array PACKAGES = [
        'Basic'    => ['factor' => 0.018, 'deductible_rate' => 0.05, 'coverage' => ['Third-party liability', 'Fire']],
        'Standard' => ['factor' => 0.028, 'deductible_rate' => 0.03, 'coverage' => ['Third-party liability', 'Fire', 'Theft', 'Natural disasters']],
        'Premium'  => ['factor' => 0.042, 'deductible_rate' => 0.01, 'coverage' => ['Third-party liability', 'Fire', 'Theft', 'Natural disasters', 'Glass breakage', 'Roadside assistance']],
    ];

    public function generate(Client $client, Vehicle $vehicle): Quote
    {
        $quote = Quote::create([
            'client_id'  => $client->id,
            'vehicle_id' => $vehicle->id,
            'status'     => Quote::STATUS_OFFERED,
            'expires_at' => now()->addDays(30),
        ]);

        foreach (self::PACKAGES as $name => $config) {
            $premium    = $this->calculatePremium($vehicle, $config['factor']);
            $deductible = round($premium * $config['deductible_rate'] / $config['factor'], 2);

            Offer::create([
                'quote_id'           => $quote->id,
                'offer_code'         => 'OFR-' . strtoupper(Str::random(10)),
                'package_name'       => $name,
                'premium_amount'     => $premium,
                'premium_currency'   => 'RON',
                'deductible_amount'  => $deductible,
                'deductible_currency'=> 'RON',
                'coverage'           => $config['coverage'],
                'duration_months'    => 12,
                'status'             => Offer::STATUS_ACTIVE,
            ]);
        }

        foreach ($quote->offers as $offer) {
            Cache::put("offer:{$offer->offer_code}", $offer->toArray(), now()->addDays(30));
        }

        return $quote->load('offers');
    }

    private function calculatePremium(Vehicle $vehicle, float $factor): float
    {
        $base = $vehicle->estimated_value * $factor;

        $age = now()->year - $vehicle->year;
        $ageMutiplier = $age > 5 ? 1 + (($age - 5) * 0.05) : 1.0;

        $fuelMultiplier = $vehicle->fuel_type === Vehicle::FUEL_TYPE_DIESEL ? 1.10 : 1.0;

        return round($base * $ageMutiplier * $fuelMultiplier, 2);
    }
}
