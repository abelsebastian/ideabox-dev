@component('mail::message')
# Hello
 
Your OTP for FFS Portal is

@component('mail::panel')
# {{$token}}
@endcomponent

Do Not share this OTP. Sharing this OTP is same as sharing your password

This OTP will expire in 15 Minutes.

Thanks,<br>
{{ config('app.name') }}

@endcomponent
