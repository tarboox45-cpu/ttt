@extends('layouts.main')

@section('content')
  <div class="container">
    <div class="card">
      <div class="card-header">{{ __('Wallet') }}</div>
      <div class="card-body">
        <p class="mb-0">
          {{ Currency::formatForDisplay($user->wallet_balance) }} {{ config('app.currency', 'EGP') }}
        </p>
      </div>
    </div>
  </div>
@endsection
