@extends('layouts.main')

@section('content')
  <x-container title="Store">

    <x-card>
      <form action="{{ route('admin.store.update', $shopProduct->id) }}" method="POST">
        @csrf
        @method('PATCH')

        <x-validation-errors :errors="$errors" />

        <x-label title="Type">
          <select required name="type" id="type"
            class="focus:shadow-outline-purple dark:focus:shadow-outline-gray mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-primary-400 focus:outline-none focus:ring focus:ring-primary-200 focus:ring-opacity-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300">
            <option @if ($shopProduct->type == 'credits') selected @endif value="Credits">
              {{ $credits_display_name }}</option>
            <option @if ($shopProduct->type == 'Server slots') selected @endif value="Server slots">
              {{ __('Server Slots') }}</option>
          </select>
        </x-label>
        <x-label title="Currency Code">
          <select required name="currency_code" id="currency_code"
            class="focus:shadow-outline-purple dark:focus:shadow-outline-gray mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-primary-400 focus:outline-none focus:ring focus:ring-primary-200 focus:ring-opacity-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300">
            @foreach ($currencyCodes as $code)
              <option @if ($shopProduct->currency_code == $code) selected @endif value="{{ $code }}">
                {{ $code }}</option>
            @endforeach
          </select>
          <x-slot name="text">
            {{ __('Checkout the paypal docs to select the appropriate code') }} <a target="_blank"
              href="https://developer.paypal.com/docs/api/reference/currency-codes/">link</a>
          </x-slot>
        </x-label>

        <x-label title="Price">
          <x-input value="{{ Currency::formatForForm($shopProduct->price) }}" id="price" name="price" type="number"
            placeholder="10.00" step="any"></x-input>
        </x-label>
        <x-label title="Quantity">
          <x-input
            value="{{ $shopProduct->type == 'Credits' ? Currency::formatForForm($shopProduct->quantity) : $shopProduct->quantity }} }}"
            id="quantity" name="quantity" type="number" placeholder="1000"></x-input>
          <x-slot name="text">{{ __('Amount given to the user after purchasing') }}</x-slot>
        </x-label>
        <x-label title="Display">
          <x-input value="{{ $shopProduct->display }}" id="display" name="display" type="text"
            placeholder="750 + 250"></x-input>
          <x-slot name="text">
            {{ __('This is what the user sees at store and checkout') }}
          </x-slot>
        </x-label>
        <x-label title="Description">
          <x-input value="{{ $shopProduct->description }}" id="description" name="description" type="text"
            placeholder="{{ __('Adds 1000 credits to your account') }}"></x-input>
          <x-slot name="text">
            {{ __('This is what the user sees at checkout') }}
          </x-slot>
        </x-label>

        <x-button type='submit'>{{ __('Submit') }}</x-button>
      </form>

    </x-card>

  </x-container>
@endsection
