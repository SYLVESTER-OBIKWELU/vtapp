{{-- Newsletter broadcast (App\Mail\NewsLetter) --}}
@extends('mail.layouts.base')

@section('title', $data['subject'])
@section('preheader', \Illuminate\Support\Str::limit(strip_tags($data['body'] ?? ''), 110))
@section('header_label', 'Newsletter')

@section('content')
    <p style="margin:0; font-size:12px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:#2f5bff;">
        VTAPP Insights · {{ now()->format('F Y') }}
    </p>
    <h1 style="margin:10px 0 0; font-size:26px; line-height:1.25; font-weight:600; letter-spacing:-0.015em; color:#0c0f17;">{{ $data['subject'] }}</h1>

    @if (!empty($data['image']))
        <img src="{{ $data['image'] }}" alt="" width="520"
            style="display:block; width:100%; max-width:520px; height:auto; margin:24px 0 0; border:1px solid #e4e6eb; border-radius:10px;">
    @endif

    @if (!empty($data['body']))
        <div style="margin:24px 0 0; font-size:15px; line-height:1.75; color:#3d4350;">
            {!! nl2br(e($data['body'])) !!}
        </div>
    @endif

    @include('mail.partials.button', ['href' => rtrim(config('app.url'), '/'), 'label' => 'Visit our website'])

    {{-- Contact band --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:32px 0 0; background:#070b24; border-radius:10px;">
        <tr>
            <td style="padding:22px 24px;">
                <p style="margin:0; font-size:15px; font-weight:600; color:#ffffff;">Planning a new project?</p>
                <p style="margin:4px 0 0; font-size:13px; color:#9ba1ad;">
                    Reply to this email or write to
                    <a href="mailto:hello@vtapp.com.ng" style="color:#8fa2ff; text-decoration:none;">hello@vtapp.com.ng</a>
                    and we will respond within one business day.
                </p>
            </td>
        </tr>
    </table>
@endsection

@section('footer_extra')
    <p style="margin:10px 0 0;">
        You are receiving this email because you subscribed on our website.
        <a href="{{ route('unsubscribe') }}" style="color:#5a6170; text-decoration:underline;">Unsubscribe</a>
    </p>
@endsection
