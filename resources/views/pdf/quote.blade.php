<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; }
        h1 { font-size: 20px; color: #1a56db; margin-bottom: 4px; }
        h2 { font-size: 14px; color: #444; margin-top: 24px; margin-bottom: 8px; border-bottom: 1px solid #ddd; padding-bottom: 4px; }
        .meta { color: #666; font-size: 11px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th { background: #1a56db; color: white; padding: 8px; text-align: left; font-size: 11px; }
        td { padding: 7px 8px; border-bottom: 1px solid #eee; vertical-align: top; }
        tr:nth-child(even) td { background: #f9f9f9; }
        .offer-block { margin-bottom: 20px; border: 1px solid #ddd; border-radius: 4px; padding: 12px; }
        .package-name { font-size: 15px; font-weight: bold; color: #1a56db; }
        .premium { font-size: 18px; font-weight: bold; color: #111; }
        .label { color: #888; font-size: 10px; text-transform: uppercase; }
        .coverage-tag { display: inline-block; background: #e8f0fe; color: #1a56db; padding: 2px 6px; border-radius: 3px; font-size: 10px; margin: 2px; }
        .footer { margin-top: 40px; font-size: 10px; color: #aaa; text-align: center; border-top: 1px solid #eee; padding-top: 10px; }
    </style>
</head>
<body>

<h1>Insurance Quote</h1>
<div class="meta">
    Generated: {{ now()->format('d.m.Y H:i') }} &nbsp;|&nbsp;
    Valid until: {{ $quote->expires_at->format('d.m.Y') }} &nbsp;|&nbsp;
    Quote ID: {{ $quote->public_id }}
</div>

<h2>Client Information</h2>
<table>
    <tr><td class="label">Name</td><td>{{ $quote->client->first_name }} {{ $quote->client->last_name }}</td>
        <td class="label">National ID</td><td>{{ $quote->client->national_id_number }}</td></tr>
    <tr><td class="label">Email</td><td>{{ $quote->client->email }}</td>
        <td class="label">Phone</td><td>{{ $quote->client->phone }}</td></tr>
    <tr><td class="label">Address</td><td colspan="3">
            {{ $quote->client->street }} {{ $quote->client->street_number }},
            {{ $quote->client->city }}, {{ $quote->client->county }}, {{ $quote->client->postal_code }}
        </td></tr>
</table>

<h2>Insured Vehicle</h2>
<table>
    <tr><td class="label">Make / Model</td><td>{{ $quote->vehicle->make }} {{ $quote->vehicle->model }}</td>
        <td class="label">Year</td><td>{{ $quote->vehicle->year }}</td></tr>
    <tr><td class="label">Chassis (VIN)</td><td>{{ $quote->vehicle->chassis_number }}</td>
        <td class="label">Fuel Type</td><td>{{ ucfirst($quote->vehicle->fuel_type) }}</td></tr>
    <tr><td class="label">Engine</td><td>{{ $quote->vehicle->engine_displacement_cc ?? 'N/A' }} cc</td>
        <td class="label">Estimated Value</td><td>{{ number_format($quote->vehicle->estimated_value, 2) }} RON</td></tr>
</table>

<h2>Available Packages</h2>
@foreach($quote->offers as $offer)
    <div class="offer-block">
        <div class="package-name">{{ $offer->package_name }}</div>
        <table style="margin-top:8px;">
            <tr>
                <td class="label">Premium</td>
                <td><span class="premium">{{ number_format($offer->premium_amount, 2) }} {{ $offer->premium_currency }}</span> / year</td>
                <td class="label">Deductible</td>
                <td>{{ number_format($offer->deductible_amount, 2) }} {{ $offer->deductible_currency }}</td>
            </tr>
            <tr>
                <td class="label">Duration</td>
                <td>{{ $offer->duration_months }} months</td>
                <td class="label">Offer Code</td>
                <td style="font-family: monospace;">{{ $offer->offer_code }}</td>
            </tr>
            <tr>
                <td class="label" style="vertical-align:top;">Coverage</td>
                <td colspan="3">
                    @foreach($offer->coverage as $risk)
                        <span class="coverage-tag">{{ $risk }}</span>
                    @endforeach
                </td>
            </tr>
        </table>
    </div>
@endforeach

<div class="footer">
    This document is a simulation generated for evaluation purposes only. &nbsp;|&nbsp; Insurance Platform &copy; {{ now()->year }}
</div>

</body>
</html>
