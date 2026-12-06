{{-- Admin notification: new enquiry from a website contact form (App\Mail\Confirmed) --}}
@extends('mail.layouts.base')

@php
    $messageText = $data['body'] ?? ($data['message'] ?? '');
    $initial = strtoupper(mb_substr(trim($data['name'] ?? '?'), 0, 1));
    $firstName = \Illuminate\Support\Str::of($data['name'] ?? '')->trim()->before(' ')->ucfirst();
@endphp

@section('title', 'New enquiry: ' . $data['subject'])
@section('preheader', ($data['name'] ?? 'A visitor') . ' sent an enquiry: ' . \Illuminate\Support\Str::limit($messageText, 90))
@section('header_label', 'Admin notification')
@section('hero_badge', '●  New enquiry')
@section('hero_title', $data['subject'])
@section('hero_lead', 'From ' . ($data['name'] ?? 'a visitor') . ' · ' . now()->format('j F Y, g:i A'))

@section('content')
    {{-- Sender --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr>
            <td style="width:48px; vertical-align:middle;">
                <table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr>
                    <td align="center" bgcolor="#1c2687" style="width:48px; height:48px; border-radius:999px; background:#1c2687; color:#ffffff; font-size:18px; font-weight:600; line-height:48px;">{{ $initial }}</td>
                </tr></table>
            </td>
            <td style="padding-left:14px; vertical-align:middle;">
                <p class="m-strong" style="margin:0; font-size:16px; font-weight:600; color:#0c0f17;">{{ $data['name'] }}</p>
                <p style="margin:2px 0 0; font-size:14px;"><a href="mailto:{{ $data['email'] }}" class="m-accent" style="color:#2f5bff; text-decoration:none;">{{ $data['email'] }}</a></p>
            </td>
        </tr>
    </table>

    {{-- Message --}}
    @include('mail.partials.section-label', ['text' => 'Message', 'margin' => '30px 0 10px'])
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="m-panel"
        style="border:1px solid #e4e6eb; border-left:3px solid #2f5bff; border-radius:0 12px 12px 0; border-collapse:separate; background:#f6f7f9;">
        <tr>
            <td class="m-strong" style="padding:18px 22px; font-size:15px; line-height:1.7; color:#0c0f17;">{!! nl2br(e($messageText)) !!}</td>
        </tr>
    </table>

    @include('mail.partials.details', [
        'title' => 'Submission details',
        'rows' => [
            ['Received', e(now()->format('j F Y, g:i A'))],
            ['Subject', e($data['subject'])],
            ['Source', 'Website contact form'],
            ['Reply to', '<a href="mailto:' . e($data['email']) . '" class="m-accent" style="color:#2f5bff; text-decoration:none;">' . e($data['email']) . '</a>'],
        ],
    ])

    <table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr>
        <td class="stack stack-gap" style="padding-right:10px;">
            @include('mail.partials.button', ['href' => 'mailto:' . $data['email'] . '?subject=' . rawurlencode('Re: ' . $data['subject']), 'label' => 'Reply to ' . ($firstName ?: 'sender')])
        </td>
        <td class="stack">
            @include('mail.partials.button', ['href' => route('messages'), 'label' => 'Open admin panel', 'variant' => 'secondary'])
        </td>
    </tr></table>
@endsection
