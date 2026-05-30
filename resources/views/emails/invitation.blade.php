@component('mail::message')
# You're invited!

{{ $invitation->invitedBy->name }} has invited you to join **{{ $invitation->company->name }}** on {{ config('app.name') }} as a **{{ $invitation->role->label() }}**.

@component('mail::button', ['url' => $acceptUrl])
Accept Invitation
@endcomponent

This invitation will expire on {{ $invitation->expires_at->format('M j, Y g:i A') }}.

If you weren't expecting this invitation, you can safely ignore this email.

Thanks,<br>
{{ config('app.name') }}
@endcomponent
