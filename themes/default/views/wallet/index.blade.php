@extends('layouts.main')

@section('content')
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('Wallet') }}</h3>
                </div>
                <div class="card-body">
                    <p>{{ __('Current Balance') }}: <strong>{{ Currency::formatForDisplay($wallet_balance) }} {{ __('EGP') }}</strong></p>
                </div>
            </div>
        </div>
    </section>
@endsection
