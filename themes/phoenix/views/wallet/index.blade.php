@extends('layouts.main')

@section('content')
  <x-container title="{{ __('Wallet') }}">
    <x-card title="{{ __('Wallet Balance') }}">
      <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">
        {{ Currency::formatForDisplay($user->wallet_balance) }} {{ config('app.currency', 'EGP') }}
      </p>
    </x-card>
  </x-container>
@endsection
