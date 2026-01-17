@component('mail::message')
# {{__('Thank you for your purchase!')}}
{{__('Your payment has been confirmed.')}}'<br>

# Details
___
### {{__('Payment ID')}}: **{{$payment->id}}**<br>
### {{__('Status')}}:     **{{$payment->status}}**<br>
### {{__('Price')}}:      **{{Currency::formatToCurrency($payment->total_price, $payment->currency_code)}}**<br>
### {{__('Type')}}:       **{{$payment->type}}**<br>
### {{__('Amount')}}:     **{{$payment->amount}}**<br>
### {{__('User ID')}}:    **{{$payment->user_id}}**<br>

<br>
{{__('Thanks')}},<br>
{{ config('app.name') }}
@endcomponent
