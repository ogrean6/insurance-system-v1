<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreQuoteRequest;
use App\Http\Resources\QuoteResource;
use App\Models\Client;
use App\Models\Quote;
use App\Models\Vehicle;
use App\Services\QuotationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function __construct(private QuotationService $quotationService) {}

    public function store(StoreQuoteRequest $request)
    {
        $data = $request->validated();

        $client  = Client::where('public_id', $data['client_id'])->firstOrFail();
        $vehicle = Vehicle::where('public_id', $data['vehicle_id'])->firstOrFail();

        $quote = $this->quotationService->generate($client, $vehicle);

        return new QuoteResource($quote);
    }

    public function downloadPdf(string $public_id)
    {
        $quote = Quote::where('public_id', $public_id)
            ->with(['client', 'vehicle', 'offers'])
            ->firstOrFail();

        $pdf = Pdf::loadView('pdf.quote', compact('quote'));

        return $pdf->download("quote-{$quote->public_id}.pdf");
    }
}
