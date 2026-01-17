@extends('layouts.main')

@section('content')
  <div class="container">
    <div class="card">
      <div class="card-header">{{ __('Checkout') }}</div>
      <div class="card-body">
        <form method="POST" action="{{ route('checkout.pay', ['payment' => $payment->id]) }}">
          @csrf
          <div class="row">
            @forelse ($paymentGateways as $gateway)
              <div class="col-md-6 mb-3">
                <label class="d-flex align-items-center gap-2 border rounded p-3 w-100">
                  <input type="radio" name="payment_method" value="{{ $gateway->key }}" required>
                  <img src="{{ $gateway->image }}" alt="{{ $gateway->name }}" height="32">
                  <span>{{ $gateway->name }}</span>
                </label>
              </div>
            @empty
              <p>{{ __('No payment gateways are currently available.') }}</p>
            @endforelse
          </div>
          <button type="submit" class="btn btn-primary">{{ __('Continue to payment') }}</button>
        </form>
      </div>
    </div>
  </div>
@endsection
