<x-mail::message>
# Introduction

The body of your message.

@component('mail::button', ['url' => $mailData['url']])
Visit Our Website for login
@endcomponent

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
