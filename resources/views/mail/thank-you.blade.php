{{-- Auto-reply to the visitor after submitting a contact form (App\Mail\ThankYou) --}}
@extends('mail.layouts.base')

@php
    $firstName = \Illuminate\Support\Str::of($data['name'] ?? '')->trim()->before(' ')->ucfirst();
    $messageText = trim($data['body'] ?? ($data['message'] ?? ''));
    $site = rtrim(config('app.url'), '/');
@endphp

@section('title', 'We have received your enquiry')
@section('preheader', 'Thank you for contacting VTAPP. A member of our team will reply within one business day.')
@section('header_label', 'Digital product agency')
@section('hero_badge', '✓  Enquiry received')
@section('hero_title', 'Thank you, ' . ($firstName ?: 'and welcome') . '.')
@section('hero_lead', 'We have received your enquiry. A member of our team will review it and reply within one business day.')
@section('signature', 'The ' . config('app.name') . ' team')

@section('content')
    <p class="m-body" style="margin:0; color:#4a5160;">
        Here is a copy of what you sent us, for your records. If anything needs correcting, simply reply to this email.
    </p>

    @include('mail.partials.details', [
        'title' => 'Your enquiry',
        'rows' => array_filter([
            ['Name', e($data['name'] ?? '')],
            ['Email', e($data['email'] ?? '')],
            ['Subject', e($data['subject'] ?? '')],
            ['Received', e(now()->format('j F Y, g:i A'))],
            $messageText !== '' ? ['Message', nl2br(e(\Illuminate\Support\Str::limit($messageText, 600)))] : null,
        ]),
    ])

    {{-- What happens next: numbered timeline --}}
    @include('mail.partials.section-label', ['text' => 'What happens next'])
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
        @foreach ([
            ['1', 'Review', 'We review your requirements and any material you shared within one business day.'],
            ['2', 'Discovery call', 'A short call to clarify objectives, scope, timeline and budget.'],
            ['3', 'Proposal', 'You receive an itemised proposal with milestones, pricing and next steps.'],
        ] as $i => [$n, $title, $desc])
            <tr>
                <td valign="top" style="width:32px; padding:0;">
                    <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                        <tr>
                            <td align="center" class="m-chip" style="width:28px; height:28px; border-radius:999px; background:#eaefff; color:#2f5bff; font-family:'Geist Mono', ui-monospace, Menlo, monospace; font-size:12px; font-weight:600; line-height:28px;">{{ $n }}</td>
                        </tr>
                        @unless ($loop->last)
                            <tr>
                                <td align="center" style="padding:0;">
                                    <table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr><td class="m-rail" style="width:0; height:40px; border-left:2px solid #dfe4f5; font-size:0; line-height:0;">&nbsp;</td></tr></table>
                                </td>
                            </tr>
                        @endunless
                    </table>
                </td>
                <td valign="top" style="padding:3px 0 {{ $loop->last ? '0' : '12px' }} 16px;">
                    <p class="m-strong" style="margin:0; font-size:15px; font-weight:600; line-height:1.4; color:#0c0f17;">{{ $title }}</p>
                    <p class="m-body" style="margin:3px 0 0; font-size:14px; line-height:1.6; color:#4a5160;">{{ $desc }}</p>
                </td>
            </tr>
        @endforeach
    </table>

    {{-- Quick contact options --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="m-panel"
        style="margin:34px 0 0; border:1px solid #e4e6eb; border-radius:12px; border-collapse:separate; background:#f6f7f9;">
        <tr>
            <td style="padding:18px 20px;">
                <p class="m-strong" style="margin:0; font-size:15px; font-weight:600; color:#0c0f17;">Need to speak to us sooner?</p>
                <p class="m-body" style="margin:4px 0 0; font-size:14px; color:#4a5160;">
                    Call <a href="tel:+2347018508896" class="m-accent" style="color:#2f5bff; text-decoration:none; font-weight:600;">+234 701 850 8896</a>
                    or reply directly to this email.
                </p>
            </td>
        </tr>
    </table>

    @include('mail.partials.recent-work', ['title' => 'While you wait, see some recent work'])

    @include('mail.partials.button', ['href' => $site . '/#work', 'label' => 'Explore our portfolio'])
@endsection
