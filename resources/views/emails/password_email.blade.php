@component('mail::message')
# Introduction

Your new password is<br>
{{ $password }}
Thanks,<br>
{{ config('app.name') }}
@endcomponent
