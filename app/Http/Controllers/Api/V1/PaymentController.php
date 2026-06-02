<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
use App\Http\Resources\PolicyResource;
use App\Models\Offer;
use App\Services\PaymentGatewayService;
use App\Services\PolicyIssuanceService;
use Illuminate\Support\Facades\Cache;

class PaymentController extends Controller
{
    public function __construct(
        private PaymentGatewayService $gateway,
        private PolicyIssuanceService $issuance,
    ) {}

    public function store(StorePaymentRequest $request)
    {
        $data = $request->validated();

        if (Cache::has("offer:{$data['offer_code']}")) {
            $offer = Cache::get("offer:{$data['offer_code']}");
        }else{
            $offer = Offer::where('offer_code', $data['offer_code'])
                ->where('status', 'active')
                ->with('quote')
                ->firstOrFail();
        }

        $result = $this->gateway->process($offer, $data['card']);

        if (! $result['success']) {
            return response()->json([
                'error' => [
                    'code'           => 'payment_declined',
                    'message'        => $result['message'],
                    'transaction_id' => $result['transaction_id'],
                ],
            ], 402);
        }

        $policy = $this->issuance->issue($offer, $result);

        return new PolicyResource($policy);
    }
}
