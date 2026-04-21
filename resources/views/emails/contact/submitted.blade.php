@component('mail::message')
# New Contact Message

Name: {{ $contactMessage->name }}

Email: {{ $contactMessage->email }}

Phone: {{ $contactMessage->phone ?: 'N/A' }}

Subject: {{ $contactMessage->subject ?: 'General enquiry' }}

Locale: {{ $contactMessage->locale }}

Message:

{{ $contactMessage->message }}
@endcomponent
