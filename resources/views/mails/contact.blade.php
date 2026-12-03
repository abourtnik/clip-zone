@component('mail::message')

{{ __('You have received a new message from **:name**', ['name' => $name]) }}

@component('mail::panel')
    {!! nl2br(e($message)) !!}
@endcomponent

@endcomponent
