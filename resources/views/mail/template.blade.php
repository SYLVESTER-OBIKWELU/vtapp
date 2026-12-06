{{-- General message / reply from VTAPP (App\Mail\Message) --}}
@extends('mail.layouts.base')

@section('title', $data['subject'])
@section('preheader', \App\Support\EmailHtml::excerpt($data['body'] ?? '', 110))
@section('header_label', 'Message from VTAPP')
@section('hero_title', $data['subject'])
@section('signature', 'The ' . config('app.name') . ' team')

@section('content')
    @if ($data['greeting'] ?? false)
        @php $recipient = \Illuminate\Support\Str::of($data['recipient_name'] ?? '')->trim()->before(' ')->ucfirst(); @endphp
        <p class="m-strong" style="margin:0 0 14px; color:#0c0f17; font-weight:500;">Hello{{ $recipient->isNotEmpty() ? ' ' . $recipient : '' }},</p>
    @endif

    <div class="m-body" style="font-size:15px; line-height:1.75; color:#4a5160;">
        {!! \App\Support\EmailHtml::forEmail($data['body'] ?? '') !!}
    </div>

    @if (!empty($data['image']))
        <img src="{{ $data['image'] }}" alt="" width="512"
            style="display:block; width:100%; max-width:512px; height:auto; margin:26px 0 0; border-radius:12px;">
    @endif

    @if (!empty($data['cta_link']) && !empty($data['cta_text']))
        @include('mail.partials.button', ['href' => $data['cta_link'], 'label' => $data['cta_text']])
    @endif
@endsection
