{{-- An email sent without the VTAPP template (App\Mail\Message with template = false): just the message, like any mail app. --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @if (empty($data['preview']))
        <meta name="color-scheme" content="light dark">
        <meta name="supported-color-schemes" content="light dark">
    @else
        <style>body { padding: 18px 22px !important; }</style>
    @endif
    <title>{{ $data['subject'] }}</title>
</head>
<body style="margin:0; padding:0;">
    <div style="font-family:Arial, Helvetica, sans-serif; font-size:14px; line-height:1.6;">
        {!! \App\Support\EmailHtml::forPlainEmail($data['body'] ?? '') !!}

        @if (!empty($data['image']))
            <p><img src="{{ $data['image'] }}" alt="" style="max-width:100%; height:auto;"></p>
        @endif

        @if (!empty($data['cta_link']) && !empty($data['cta_text']))
            <p><a href="{{ $data['cta_link'] }}" target="_blank">{{ $data['cta_text'] }}</a></p>
        @endif
    </div>
</body>
</html>
