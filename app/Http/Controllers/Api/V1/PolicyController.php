<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PolicyResource;
use App\Models\Policy;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PolicyController extends Controller
{
    public function show(string $public_id)
    {
        $policy = Policy::where('public_id', $public_id)
            ->with(['client', 'vehicle', 'offer', 'payment'])
            ->firstOrFail();

        return new PolicyResource($policy);
    }

    public function downloadPdf(string $public_id)
    {
        $policy = Policy::where('public_id', $public_id)
            ->with(['client', 'vehicle', 'offer', 'payment'])
            ->firstOrFail();

        $pdf = Pdf::loadView('pdf.policy', compact('policy'));

        return $pdf->download("policy-{$policy->policy_number}.pdf");
    }
}
