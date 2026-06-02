<?php

namespace App\Livewire;

use App\Models\Client;
use App\Models\Offer;
use App\Models\Vehicle;
use App\Services\PaymentGatewayService;
use App\Services\PolicyIssuanceService;
use App\Services\QuotationService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Livewire\Component;

class InsuranceWizard extends Component
{
    public int $step = 1;

    // Step 1 — Client
    public string $first_name    = '';
    public string $last_name     = '';
    public string $national_id_number = '';
    public string $email         = '';
    public string $phone         = '';
    public string $street        = '';
    public string $street_number = '';
    public string $city          = '';
    public string $county        = '';
    public string $postal_code   = '';

    // Step 1 — Vehicle
    public string $make                   = '';
    public string $model                  = '';
    public string $year                   = '';
    public string $chassis_number         = '';
    public string $engine_displacement_cc = '';
    public string $fuel_type              = 'petrol';
    public string $estimated_value        = '';
    public string $purchase_date          = '';

    // Step 2 — Offers
    public array  $offers          = [];
    public string $selected_offer  = '';

    // Step 3 — Payment
    public string $card_number      = '';
    public string $card_expiry      = '';
    public string $card_cvv         = '';
    public string $card_holder_name = '';

    // Result
    public ?array $policy  = null;
    public ?string $error  = null;

    protected function clientRules(): array
    {
        return [
            'first_name'    => 'required|string|max:100',
            'last_name'     => 'required|string|max:100',
            'national_id_number' => 'required|string|size:13',
            'email'         => 'required|email',
            'phone'         => 'required|string|max:20',
            'street'        => 'required|string|max:255',
            'street_number' => 'required|string|max:20',
            'city'          => 'required|string|max:100',
            'county'        => 'required|string|max:100',
            'postal_code'   => 'required|string|max:10',
        ];
    }

    protected function vehicleRules(): array
    {
        return [
            'make'            => 'required|string|max:100',
            'model'           => 'required|string|max:100',
            'year'            => 'required|integer|min:1900|max:' . now()->year,
            'chassis_number'  => 'required|string|max:17',
            'fuel_type'       => 'required|in:petrol,diesel,hybrid,electric',
            'estimated_value' => 'required|numeric|min:0',
            'purchase_date'   => 'required|date',
        ];
    }

    public function nextStep(): void
    {
        if ($this->step === 1) {
            $this->validate(array_merge($this->clientRules(), $this->vehicleRules()));
            $this->generateQuote();
        }

        if ($this->step === 2) {
            $this->validate(['selected_offer' => 'required|string']);
        }

        $this->step++;
    }

    public function previousStep(): void
    {
        $this->step = max(1, $this->step - 1);
    }

    private function generateQuote(): void
    {
        $client = Client::firstOrCreate(
            ['national_id_number' => $this->national_id_number],
            [
                'public_id'    => Str::uuid(),
                'first_name'   => $this->first_name,
                'last_name'    => $this->last_name,
                'email'        => $this->email,
                'phone'        => $this->phone,
                'street'       => $this->street,
                'street_number'=> $this->street_number,
                'city'         => $this->city,
                'county'       => $this->county,
                'postal_code'  => $this->postal_code,
            ]
        );

        $vehicle = Vehicle::firstOrCreate(
            ['chassis_number' => $this->chassis_number],
            [
                'public_id'              => Str::uuid(),
                'client_id'              => $client->id,
                'make'                   => $this->make,
                'model'                  => $this->model,
                'year'                   => (int) $this->year,
                'engine_displacement_cc' => $this->engine_displacement_cc ?: null,
                'fuel_type'              => $this->fuel_type,
                'estimated_value'        => $this->estimated_value,
                'purchase_date'          => $this->purchase_date,
            ]
        );

        $quote = app(QuotationService::class)->generate($client, $vehicle);

        $this->offers = $quote->offers->map(fn ($offer) => [
            'offer_code'   => $offer->offer_code,
            'package_name' => $offer->package_name,
            'premium'      => $offer->premium_amount . ' ' . $offer->premium_currency,
            'deductible'   => $offer->deductible_amount . ' ' . $offer->deductible_currency,
            'coverage'     => $offer->coverage,
            'duration'     => $offer->duration_months . ' months',
        ])->toArray();
    }

    public function submitPayment(): void
    {
        $this->validate([
            'card_number'      => 'required|string',
            'card_expiry'      => 'required|string',
            'card_cvv'         => 'required|string',
            'card_holder_name' => 'required|string',
        ]);

        if (! Cache::has("offer:{$this->selected_offer}")) {
            $this->error = 'This offer has expired.';
            return;
        }

        $offer = Offer::where('offer_code', $this->selected_offer)
            ->where('status', 'active')
            ->with('quote')
            ->first();

        $result = app(PaymentGatewayService::class)->process($offer, [
            'number'      => $this->card_number,
            'expiry'      => $this->card_expiry,
            'cvv'         => $this->card_cvv,
            'holder_name' => $this->card_holder_name,
        ]);

        if (! $result['success']) {
            $this->error = $result['message'];
            return;
        }

        $policy = app(PolicyIssuanceService::class)->issue($offer, $result);

        $this->policy = [
            'policy_number' => $policy->policy_number,
            'package'       => $policy->offer->package_name,
            'valid_from'    => $policy->valid_from->format('d.m.Y'),
            'valid_until'   => $policy->valid_until->format('d.m.Y'),
            'client'        => $policy->client->first_name . ' ' . $policy->client->last_name,
            'vehicle'       => $policy->vehicle->make . ' ' . $policy->vehicle->model . ' (' . $policy->vehicle->year . ')',
        ];

        $this->error = null;
        $this->step  = 4;
    }

    public function render()
    {
        return view('livewire.insurance-wizard');
    }
}
