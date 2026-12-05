{{-- Admin notification: new enquiry from the website contact form (App\Mail\Confirmed) --}}
@extends('mail.layouts.base')

@php
    $messageText = $data['body'] ?? ($data['message'] ?? '');
    $initial = strtoupper(mb_substr($data['name'] ?? '?', 0, 1));
@endphp

@section('title', 'New enquiry: ' . $data['subject'])
@section('preheader', ($data['name'] ?? 'A visitor') . ' sent an enquiry: ' . \Illuminate\Support\Str::limit($messageText, 90))
@section('header_label', 'New website enquiry')

@section('content')
    <p style="margin:0; display:inline-block; padding:4px 10px; border-radius:999px; background:#e8edff; color:#2f5bff; font-size:12px; font-weight:600;">
        &#9679;&nbsp; New enquiry
    </p>
    <h1 style="margin:16px 0 0; font-size:22px; line-height:1.3; font-weight:600; letter-spacing:-0.01em; color:#0c0f17;">{{ $data['subject'] }}</h1>

    {{-- Sender --}}
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:24px 0 0;">
        <tr>
            <td style="width:44px; height:44px; border-radius:999px; background:#1c2687; color:#ffffff; font-size:16px; font-weight:600; text-align:center; vertical-align:middle;">{{ $initial }}</td>
            <td style="padding-left:14px; vertical-align:middle;">
                <p style="margin:0; font-size:15px; font-weight:600; color:#0c0f17;">{{ $data['name'] }}</p>
                <p style="margin:0; font-size:13px;"><a href="mailto:{{ $data['email'] }}" style="color:#2f5bff; text-decoration:none;">{{ $data['email'] }}</a></p>
            </td>
        </tr>
    </table>

    {{-- Message --}}
    <p style="margin:28px 0 8px; font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:#8a909c;">Message</p>
    <div style="border-left:3px solid #2f5bff; background:#f6f7f9; border-radius:0 10px 10px 0; padding:16px 20px; font-size:15px; line-height:1.7; color:#0c0f17;">
        {!! nl2br(e($messageText)) !!}
    </div>

    @include('mail.partials.details', [
        'title' => 'Submission details',
        'rows' => [
            ['Received', e(now()->format('j F Y, g:i A'))],
            ['Source', 'Website contact form'],
            ['Reply to', '<a href="mailto:' . e($data['email']) . '" style="color:#2f5bff; text-decoration:none;">' . e($data['email']) . '</a>'],
        ],
    ])

    <table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr>
        <td style="padding-right:10px;">
            @include('mail.partials.button', ['href' => 'mailto:' . $data['email'] . '?subject=' . rawurlencode('Re: ' . $data['subject']), 'label' => 'Reply to ' . \Illuminate\Support\Str::before($data['name'], ' ')])
        </td>
        <td>
            @include('mail.partials.button', ['href' => route('messages'), 'label' => 'Open admin panel', 'bg' => '#ffffff', 'color' => '#0c0f17', 'border' => '#cfd3db'])
        </td>
    </tr></table>
@endsection
