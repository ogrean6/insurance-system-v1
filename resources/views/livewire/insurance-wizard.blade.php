<div class="max-w-3xl mx-auto py-10 px-4">

    {{-- Progress --}}
    <div class="flex items-center mb-8 gap-2">
        @foreach(['Client & Vehicle', 'Choose Offer', 'Payment', 'Done'] as $i => $label)
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold
                    {{ $step > $i + 1 ? 'bg-green-500 text-white' : ($step === $i + 1 ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-500') }}">
                    {{ $i + 1 }}
                </div>
                <span class="text-sm {{ $step === $i + 1 ? 'font-semibold text-blue-600' : 'text-gray-400' }}">
                    {{ $label }}
                </span>
            </div>
            @if($i < 3)<div class="flex-1 h-px bg-gray-200"></div>@endif
        @endforeach
    </div>

    {{-- Step 1: Client & Vehicle --}}
    @if($step === 1)
        <form wire:submit="nextStep">
            <h2 class="text-xl font-bold mb-4">Client Information</h2>
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium mb-1">First Name</label>
                    <input wire:model="first_name" class="w-full border rounded px-3 py-2" />
                    @error('first_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Last Name</label>
                    <input wire:model="last_name" class="w-full border rounded px-3 py-2" />
                    @error('last_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">National ID number (CNP)</label>
                    <input wire:model="national_id_number" class="w-full border rounded px-3 py-2" />
                    @error('national_id_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input wire:model="email" type="email" class="w-full border rounded px-3 py-2" />
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Phone</label>
                    <input wire:model="phone" class="w-full border rounded px-3 py-2" />
                    @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Street</label>
                    <input wire:model="street" class="w-full border rounded px-3 py-2" />
                    @error('street') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Street Number</label>
                    <input wire:model="street_number" class="w-full border rounded px-3 py-2" />
                    @error('street_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">City</label>
                    <input wire:model="city" class="w-full border rounded px-3 py-2" />
                    @error('city') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">County</label>
                    <input wire:model="county" class="w-full border rounded px-3 py-2" />
                    @error('county') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Postal Code</label>
                    <input wire:model="postal_code" class="w-full border rounded px-3 py-2" />
                    @error('postal_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <h2 class="text-xl font-bold mb-4">Vehicle Information</h2>
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium mb-1">Make</label>
                    <input wire:model="make" class="w-full border rounded px-3 py-2" />
                    @error('make') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Model</label>
                    <input wire:model="model" class="w-full border rounded px-3 py-2" />
                    @error('model') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Year</label>
                    <input wire:model="year" type="number" class="w-full border rounded px-3 py-2" />
                    @error('year') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Chassis Number (VIN)</label>
                    <input wire:model="chassis_number" class="w-full border rounded px-3 py-2" />
                    @error('chassis_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Engine (cc)</label>
                    <input wire:model="engine_displacement_cc" type="number" class="w-full border rounded px-3 py-2" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Fuel Type</label>
                    <select wire:model="fuel_type" class="w-full border rounded px-3 py-2">
                        <option value="petrol">Petrol</option>
                        <option value="diesel">Diesel</option>
                        <option value="hybrid">Hybrid</option>
                        <option value="electric">Electric</option>
                    </select>
                    @error('fuel_type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Estimated Value (RON)</label>
                    <input wire:model="estimated_value" type="number" step="0.01" class="w-full border rounded px-3 py-2" />
                    @error('estimated_value') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Purchase Date</label>
                    <input wire:model="purchase_date" type="date" class="w-full border rounded px-3 py-2" />
                    @error('purchase_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                    Next → Get Quotes
                </button>
            </div>
        </form>
    @endif

    {{-- Step 2: Choose Offer --}}
    @if($step === 2)
        <div>
            <h2 class="text-xl font-bold mb-4">Choose Your Package</h2>
            @error('selected_offer') <p class="text-red-500 text-sm mb-4">{{ $message }}</p> @enderror
            <div class="grid grid-cols-1 gap-4 mb-6">
                @foreach($offers as $offer)
                    <label class="block border-2 rounded-lg p-4 cursor-pointer
                {{ $selected_offer === $offer['offer_code'] ? 'border-blue-600 bg-blue-50' : 'border-gray-200' }}">
                        <input type="radio" wire:model="selected_offer" value="{{ $offer['offer_code'] }}" class="hidden" />
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-bold text-lg">{{ $offer['package_name'] }}</p>
                                <p class="text-sm text-gray-500 mt-1">Deductible: {{ $offer['deductible'] }}</p>
                                <p class="text-sm text-gray-500">Duration: {{ $offer['duration'] }}</p>
                                <div class="mt-2 flex flex-wrap gap-1">
                                    @foreach($offer['coverage'] as $risk)
                                        <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded">{{ $risk }}</span>
                                    @endforeach
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-2xl font-bold text-blue-600">{{ $offer['premium'] }}</p>
                                <p class="text-xs text-gray-400">/ year</p>
                            </div>
                        </div>
                    </label>
                @endforeach
            </div>
            <div class="flex justify-between">
                <button wire:click="previousStep" class="border px-6 py-2 rounded hover:bg-gray-50">← Back</button>
                <button wire:click="nextStep" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Next → Payment</button>
            </div>
        </div>
    @endif

    {{-- Step 3: Payment --}}
    @if($step === 3)
        <div>
            <h2 class="text-xl font-bold mb-4">Payment</h2>

            @if($error)
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-4">
                    {{ $error }}
                </div>
            @endif

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div class="col-span-2">
                    <label class="block text-sm font-medium mb-1">Card Number</label>
                    <input wire:model="card_number" placeholder="4111 1111 1111 1111"
                           class="w-full border rounded px-3 py-2 font-mono" />
                    @error('card_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Expiry</label>
                    <input wire:model="card_expiry" placeholder="MM/YY" class="w-full border rounded px-3 py-2" />
                    @error('card_expiry') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">CVV</label>
                    <input wire:model="card_cvv" placeholder="123" class="w-full border rounded px-3 py-2" />
                    @error('card_cvv') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-medium mb-1">Cardholder Name</label>
                    <input wire:model="card_holder_name" class="w-full border rounded px-3 py-2" />
                    @error('card_holder_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <p class="text-xs text-gray-400 mb-4">
                Tip: use a card number ending in <strong>0000</strong> to simulate a declined payment.
            </p>

            <div class="flex justify-between">
                <button wire:click="previousStep" class="border px-6 py-2 rounded hover:bg-gray-50">← Back</button>
                <button wire:click="submitPayment" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
                    Pay & Issue Policy
                </button>
            </div>
        </div>
    @endif

    {{-- Step 4: Success --}}
    @if($step === 4 && $policy)
        <div class="text-center py-10">
            <div class="text-green-500 text-6xl mb-4">✓</div>
            <h2 class="text-2xl font-bold mb-2">Policy Issued Successfully</h2>
            <p class="text-gray-500 mb-6">Your insurance policy has been created.</p>
            <div class="bg-gray-50 rounded-lg p-6 text-left max-w-md mx-auto">
                <div class="grid grid-cols-2 gap-2 text-sm">
                    <span class="text-gray-500">Policy Number</span>
                    <span class="font-bold">{{ $policy['policy_number'] }}</span>
                    <span class="text-gray-500">Package</span>
                    <span>{{ $policy['package'] }}</span>
                    <span class="text-gray-500">Client</span>
                    <span>{{ $policy['client'] }}</span>
                    <span class="text-gray-500">Vehicle</span>
                    <span>{{ $policy['vehicle'] }}</span>
                    <span class="text-gray-500">Valid From</span>
                    <span>{{ $policy['valid_from'] }}</span>
                    <span class="text-gray-500">Valid Until</span>
                    <span>{{ $policy['valid_until'] }}</span>
                </div>
            </div>
            <a href="{{ route('insurance.wizard') }}" class="mt-6 inline-block text-blue-600 hover:underline text-sm">
                Start a new quote →
            </a>
        </div>
    @endif

</div>
