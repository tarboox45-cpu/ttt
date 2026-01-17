@extends('layouts.main')

@section('content')
  <x-container title="Wallet">
    <x-card title="{{ __('Balance') }}">
      <p>{{ __('Current Balance') }}: <strong>{{ Currency::formatForDisplay($wallet_balance) }} {{ __('EGP') }}</strong></p>
    </x-card>
  </x-container>
@endsection
