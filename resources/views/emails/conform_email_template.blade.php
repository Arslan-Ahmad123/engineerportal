@component('mail::message')
# Confirm Email

Your Confirmation Email is<br>
{{ $userd['emailcode'] }}

<!--@component('mail::button', ['url' => route('conformemailpage')])-->
<!--Confirm-->
<!--@endcomponent-->

Thanks,<br>
{{ config('app.name') }}
@endcomponent
