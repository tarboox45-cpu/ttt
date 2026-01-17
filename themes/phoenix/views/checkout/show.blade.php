@extends('layouts.main')

@section('content')
  <x-container title="{{ __('Checkout') }}">
    <x-card title="{{ __('Select a payment gateway') }}">
      <form method="POST" action="{{ route('checkout.pay', ['payment' => $payment->id]) }}">
        @csrf
        <div class="grid gap-4 md:grid-cols-2">
          @forelse ($paymentGateways as $gateway)
            <label class="flex items-center gap-3 rounded-lg border border-gray-200 p-4 dark:border-gray-700">
              <input type="radio" name="payment_method" value="{{ $gateway->key }}" required>
              <img src="{{ $gateway->image }}" alt="{{ $gateway->name }}" class="h-8">
              <span class="text-sm font-semibold">{{ $gateway->name }}</span>
            </label>
          @empty
            <p>{{ __('No payment gateways are currently available.') }}</p>
          @endforelse
        </div>

        <div class="mt-6">
          <x-button type="submit" class="bg-primary-600 hover:bg-primary-700">
            {{ __('Continue to payment') }}
          </x-button>
        </div>
      </form>
    </x-card>
  </x-container>
@endsection
