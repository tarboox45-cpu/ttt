@extends('layouts.main')

@section('content')
  <x-container title="Checkout">
    <x-card title="{{ __('Payment Summary') }}">
      <p class="mb-4">{{ __('Amount') }}: <strong>{{ Currency::formatForDisplay($payment->total_price) }} {{ __('EGP') }}</strong></p>
      <form action="{{ route('checkout.pay', ['payment' => $payment->id]) }}" method="POST" class="grid gap-4">
        @csrf
        <x-label title="{{ __('Select Gateway') }}">
          <x-select name="gateway" required>
            @foreach ($gateways as $gateway)
              <option value="{{ $gateway['key'] }}">{{ $gateway['name'] }}</option>
            @endforeach
          </x-select>
        </x-label>
        <x-button type="submit"
          class="focus:shadow-outline-purple w-full rounded-lg border border-transparent bg-primary-600 px-5 py-3 text-sm font-medium leading-5 text-white transition-colors duration-150 hover:bg-primary-700 focus:outline-none active:bg-primary-600 sm:w-auto sm:px-4 sm:py-2">
          {{ __('Continue to Payment') }}
        </x-button>
      </form>
    </x-card>
  </x-container>
@endsection
