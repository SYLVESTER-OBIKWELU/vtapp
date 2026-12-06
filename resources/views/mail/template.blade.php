{{-- General message / reply from VTAPP (App\Mail\Message) --}}
@extends('mail.layouts.base')

@section('title', $data['subject'])
@section('preheader', \Illuminate\Support\Str::limit(strip_tags($data['body'] ?? ''), 110))
@section('header_label', 'Message from VTAPP')
@section('hero_title', $data['subject'])
@section('signature', 'The ' . config('app.name') . ' team')

@section('content')
    <p class="m-strong" style="margin:0; color:#0c0f17; font-weight:500;">Hello{{ !empty($data['name']) ? ' ' . \Illuminate\Support\Str::of($data['name'])->trim()->before(' ')->ucfirst() : '' }},</p>

    <div class="m-body" style="margin:14px 0 0; font-size:15px; line-height:1.75; color:#4a5160;">
        {!! nl2br(e($data['body'] ?? '')) !!}
    </div>

    @if (!empty($data['image']))
        <img src="{{ $data['image'] }}" alt="" width="512"
            style="display:block; width:100%; max-width:512px; height:auto; margin:26px 0 0; border-radius:12px;">
    @endif

    @if (!empty($data['cta_link']) && !empty($data['cta_text']))
        @include('mail.partials.button', ['href' => $data['cta_link'], 'label' => $data['cta_text']])
    @endif
@endsection
