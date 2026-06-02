<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; }
    h1 { font-size: 22px; color: #1a56db; margin-bottom: 2px; }
    .policy-number { font-size: 16px; font-weight: bold; color: #111; margin-bottom: 4px; }
    .badge { display: inline-block; background: #d1fae5; color: #065f46; padding: 3px 10px; border-radius: 12px; font-size: 11px; font-weight: bold; }
    .meta { color: #666; font-size: 11px; margin-bottom: 20px; }
    h2 { font-size: 13px; color: #444; margin-top: 22px; margin-bottom: 6px; border-bottom: 1px solid #ddd; padding-bottom: 4px; }
    table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        td { padding: 7px 8px; border-bottom: 1px solid #eee; vertical-align: top; }
    tr:nth-child(even) td { background: #f9f9f9; }
    .label { color: #888; font-size: 10px; text-transform: uppercase; width: 160px; }
    .coverage-tag { display: inline-block; background: #e8f0fe; color: #1a56db; padding: 2px 6px; border-radius: 3px; font-size: 10px; margin: 2px; }
    .validity-box { background: #f0fdf4; border: 1px solid #86efac; border-radius: 6px; padding: 12px 16px; margin-top: 16px; }
    .footer { margin-top: 40px; font-size: 10px; color: #aaa; text-align: center; border-top: 1px solid #eee; padding-top: 10px; }
    </style>
</head>
<body>

    <h1>Insurance Policy Certificate</h1>
    <div class="policy-number">{{ $policy->policy_number }}</div>
<div style="margin: 6px 0;">
    <span class="badge">{{ strtoupper($policy->status) }}</span>
</div>
<div class="meta">
    Issued: {{ $policy->issued_at->format('d.m.Y H:i') }} &nbsp;|&nbsp;
    Package: {{ $policy->offer->package_name }}
</div>

<h2>Policyholder</h2>
<table>
    <tr><td class="label">Name</td><td>{{ $policy->client->first_name }} {{ $policy->client->last_name }}</td>
        <td class="label">National ID</td><td>{{ $policy->client->national_id_number }}</td></tr>
    <tr><td class="label">Email</td><td>{{ $policy->client->email }}</td>
        <td class="label">Phone</td><td>{{ $policy->client->phone }}</td></tr>
    <tr><td class="label">Address</td><td colspan="3">
            {{ $policy->client->street }} {{ $policy->client->street_number }},
            {{ $policy->client->city }}, {{ $policy->client->county }}, {{ $policy->client->postal_code }}
        </td></tr>
</table>

<h2>Insured Vehicle</h2>
<table>
    <tr><td class="label">Make / Model</td><td>{{ $policy->vehicle->make }} {{ $policy->vehicle->model }}</td>
        <td class="label">Year</td><td>{{ $policy->vehicle->year }}</td></tr>
    <tr><td class="label">Chassis (VIN)</td><td>{{ $policy->vehicle->chassis_number }}</td>
        <td class="label">Fuel Type</td><td>{{ ucfirst($policy->vehicle->fuel_type) }}</td></tr>
    <tr><td class="label">Engine</td><td>{{ $policy->vehicle->engine_displacement_cc ?? 'N/A' }} cc</td>
        <td class="label">Estimated Value</td><td>{{ number_format($policy->vehicle->estimated_value, 2) }} RON</td></tr>
</table>

<h2>Coverage Details</h2>
<table>
    <tr><td class="label">Package</td><td>{{ $policy->offer->package_name }}</td>
        <td class="label">Premium</td><td>{{ number_format($policy->offer->premium_amount, 2) }} {{ $policy->offer->premium_currency }} / year</td></tr>
    <tr><td class="label">Deductible</td><td>{{ number_format($policy->offer->deductible_amount, 2) }} {{ $policy->offer->deductible_currency }}</td>
        <td class="label">Offer Code</td><td style="font-family: monospace;">{{ $policy->offer->offer_code }}</td></tr>
    <tr>
        <td class="label" style="vertical-align:top;">Covered Risks</td>
        <td colspan="3">
            @foreach($policy->offer->coverage as $risk)
                <span class="coverage-tag">{{ $risk }}</span>
            @endforeach
        </td>
    </tr>
</table>

<div class="validity-box">
    <table style="margin:0;">
        <tr>
            <td class="label">Valid From</td>
            <td style="font-size:14px; font-weight:bold;">{{ $policy->valid_from->format('d.m.Y') }}</td>
            <td class="label">Valid Until</td>
            <td style="font-size:14px; font-weight:bold;">{{ $policy->valid_until->format('d.m.Y') }}</td>
        </tr>
    </table>
</div>

<h2>Payment</h2>
<table>
    <tr><td class="label">Transaction ID</td><td>{{ $policy->payment->gateway_transaction_id }}</td>
        <td class="label">Amount Paid</td><td>{{ number_format($policy->payment->amount, 2) }} {{ $policy->payment->currency }}</td></tr>
    <tr><td class="label">Status</td><td>{{ ucfirst($policy->payment->status) }}</td>
        <td class="label">Paid At</td><td>{{ $policy->payment->paid_at?->format('d.m.Y H:i') }}</td></tr>
</table>

<div class="footer">
    This document is a simulation generated for evaluation purposes only. &nbsp;|&nbsp; Insurance Platform &copy; {{ now()->year }}
</div>

</body>
</html>
