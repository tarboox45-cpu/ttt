@extends('layouts.main')

@section('content')
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('Checkout') }}</h3>
                </div>
                <div class="card-body">
                    <p>{{ __('Amount') }}: <strong>{{ Currency::formatForDisplay($payment->total_price) }} {{ __('EGP') }}</strong></p>
                    <form action="{{ route('checkout.pay', ['payment' => $payment->id]) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="gateway">{{ __('Select Gateway') }}</label>
                            <select name="gateway" id="gateway" class="form-control" required>
                                @foreach ($gateways as $gateway)
                                    <option value="{{ $gateway['key'] }}">{{ $gateway['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">{{ __('Continue to Payment') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
