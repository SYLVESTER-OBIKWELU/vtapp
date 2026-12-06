{{-- Newsletter broadcast (App\Mail\NewsLetter) --}}
@extends('mail.layouts.base')

@section('title', $data['subject'])
@section('preheader', \App\Support\EmailHtml::excerpt($data['body'] ?? '', 110))
@section('header_label', 'Newsletter')
@section('hero_badge', 'VTAPP Insights · ' . now()->format('F Y'))
@section('hero_title', $data['subject'])
@section('signature', 'The ' . config('app.name') . ' team')

@section('content')
    @if (!empty($data['image']))
        <img src="{{ $data['image'] }}" alt="" width="512"
            style="display:block; width:100%; max-width:512px; height:auto; margin:0 0 26px; border-radius:12px;">
    @endif

    @if (!empty($data['body']))
        <div class="m-body" style="font-size:15px; line-height:1.8; color:#4a5160;">
            {!! \App\Support\EmailHtml::forEmail($data['body']) !!}
        </div>
    @endif

    @include('mail.partials.button', ['href' => rtrim(config('app.url'), '/'), 'label' => 'Visit our website'])

    @include('mail.partials.recent-work', ['title' => 'Recently delivered'])

    {{-- Contact band: navy in both themes --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#070b24" style="margin:34px 0 0; background:#070b24; border-radius:12px; border-collapse:separate;">
        <tr>
            <td style="padding:24px 26px;">
                <p style="margin:0; font-size:16px; font-weight:600; color:#ffffff;">Planning a new project?</p>
                <p style="margin:6px 0 0; font-size:14px; line-height:1.6; color:#b6bfd9;">
                    Reply to this email or write to
                    <a href="mailto:hello@vtapp.com.ng" style="color:#9fb0ff; text-decoration:none; font-weight:600;">hello@vtapp.com.ng</a>.
                    We respond within one business day.
                </p>
            </td>
        </tr>
    </table>
@endsection

@section('footer_extra')
    <p style="margin:12px 0 0;">
        You are receiving this email because you subscribed on our website.
        <a href="{{ route('unsubscribe', array_filter(['email' => $data['recipient_email'] ?? null])) }}" class="m-body" style="color:#4a5160; text-decoration:underline;">Unsubscribe</a>
    </p>
@endsection
