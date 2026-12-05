{{-- General message / reply from VTAPP (App\Mail\Message) --}}
@extends('mail.layouts.base')

@section('title', $data['subject'])
@section('preheader', \Illuminate\Support\Str::limit(strip_tags($data['body'] ?? ''), 110))

@section('content')
    <h1 style="margin:0; font-size:22px; line-height:1.3; font-weight:600; letter-spacing:-0.01em; color:#0c0f17;">{{ $data['subject'] }}</h1>

    <p style="margin:20px 0 0; color:#0c0f17;">Hello,</p>

    <div style="margin:12px 0 0; font-size:15px; line-height:1.7; color:#3d4350;">
        {!! nl2br(e($data['body'] ?? '')) !!}
    </div>

    @if (!empty($data['image']))
        <img src="{{ $data['image'] }}" alt="" width="520"
            style="display:block; width:100%; max-width:520px; height:auto; margin:24px 0 0; border:1px solid #e4e6eb; border-radius:10px;">
    @endif

    @if (!empty($data['cta_link']) && !empty($data['cta_text']))
        @include('mail.partials.button', ['href' => $data['cta_link'], 'label' => $data['cta_text']])
    @endif

    <p style="margin:32px 0 0; padding-top:24px; border-top:1px solid #e4e6eb;">
        Kind regards,<br>
        <strong style="color:#0c0f17;">The {{ config('app.name') }} team</strong><br>
        <span style="font-size:13px; color:#8a909c;">Virtual Tech Applications</span>
    </p>
@endsection
