{{-- Auto-reply to the visitor after submitting the contact form (App\Mail\ThankYou) --}}
@extends('mail.layouts.base')

@section('title', 'We have received your enquiry')
@section('preheader', 'Thank you for contacting VTAPP. A member of our team will reply within one business day.')

@section('content')
    <h1 style="margin:0; font-size:24px; line-height:1.3; font-weight:600; letter-spacing:-0.01em; color:#0c0f17;">
        Thank you, {{ \Illuminate\Support\Str::before($data['name'], ' ') }}. We have received your enquiry.
    </h1>
    <p style="margin:16px 0 0;">
        Thank you for contacting {{ config('app.name') }}. A member of our team will review your message and respond
        within one business day.
    </p>

    @include('mail.partials.details', [
        'title' => 'Your enquiry',
        'rows' => [
            ['Name', e($data['name'])],
            ['Email', e($data['email'])],
            ['Subject', e($data['subject'])],
        ],
    ])

    {{-- What happens next --}}
    <p style="margin:32px 0 12px; font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:#8a909c;">What happens next</p>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
        @foreach ([
            ['01', 'Review', 'We review your requirements within one business day.'],
            ['02', 'Discovery call', 'A short call to clarify objectives, scope and timeline.'],
            ['03', 'Proposal', 'You receive an itemised proposal with milestones and pricing.'],
        ] as [$n, $title, $desc])
            <tr>
                <td style="width:36px; padding:8px 0; vertical-align:top; font-family:'Geist Mono', ui-monospace, Menlo, monospace; font-size:13px; font-weight:500; color:#2f5bff;">{{ $n }}</td>
                <td style="padding:8px 0; vertical-align:top;">
                    <p style="margin:0; font-size:14px; font-weight:600; color:#0c0f17;">{{ $title }}</p>
                    <p style="margin:2px 0 0; font-size:14px;">{{ $desc }}</p>
                </td>
            </tr>
        @endforeach
    </table>

    <p style="margin:28px 0 0;">For urgent matters, call us on <a href="tel:+2347018508896" style="color:#2f5bff; text-decoration:none;">+234 701 850 8896</a>.</p>

    @include('mail.partials.button', ['href' => rtrim(config('app.url'), '/') . '/#work', 'label' => 'View our recent work'])

    <p style="margin:32px 0 0; padding-top:24px; border-top:1px solid #e4e6eb;">
        Kind regards,<br>
        <strong style="color:#0c0f17;">The {{ config('app.name') }} team</strong>
    </p>
@endsection
