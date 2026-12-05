@php
    $font = "'Geist', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif";
    $site = rtrim(config('app.url'), '/');
@endphp
<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>@yield('title', config('app.name'))</title>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; padding: 0; width: 100% !important; background: #f4f5f8; -webkit-text-size-adjust: 100%; }
        a { color: #2f5bff; }
        @media only screen and (max-width: 620px) {
            .container { width: 100% !important; }
            .px { padding-left: 24px !important; padding-right: 24px !important; }
            .stack { display: block !important; width: 100% !important; text-align: left !important; }
        }
    </style>
</head>

<body style="margin:0; padding:0; background:#f4f5f8;">
    {{-- Preheader (inbox preview text) --}}
    <div style="display:none; max-height:0; overflow:hidden; opacity:0; color:transparent;">
        @yield('preheader')&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f4f5f8;">
        <tr>
            <td align="center" style="padding:32px 12px;">
                <table role="presentation" class="container" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px; max-width:600px;">

                    {{-- Header --}}
                    <tr>
                        <td style="background:#070b24; border-radius:12px 12px 0 0; padding:22px 40px;" class="px">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td class="stack" style="vertical-align:middle;">
                                        <a href="{{ $site }}" style="text-decoration:none;">
                                            <img src="{{ asset('home/img/logo.png') }}" width="30" alt="VTAPP" style="display:inline-block; vertical-align:middle; border:0; height:auto;">
                                            <span style="display:inline-block; vertical-align:middle; margin-left:10px; font-family:{!! $font !!}; font-size:16px; font-weight:600; letter-spacing:-0.01em; color:#ffffff;">VTAPP</span>
                                        </a>
                                    </td>
                                    <td class="stack" align="right" style="vertical-align:middle; font-family:{!! $font !!}; font-size:12px; color:#9ba1ad;">
                                        @yield('header_label', 'Digital product agency')
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#2f5bff; height:3px; line-height:3px; font-size:0;">&nbsp;</td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="background:#ffffff; border:1px solid #e4e6eb; border-top:0; border-radius:0 0 12px 12px; padding:40px; font-family:{!! $font !!}; font-size:15px; line-height:1.65; color:#5a6170;" class="px">
                            @yield('content')
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td align="center" style="padding:28px 24px 8px; font-family:{!! $font !!}; font-size:12px; line-height:1.7; color:#8a909c;">
                            <p style="margin:0 0 6px;">
                                <strong style="color:#5a6170;">Virtual Tech Applications (VTAPP)</strong> · Awka / Abuja, Nigeria
                            </p>
                            <p style="margin:0 0 6px;">
                                <a href="{{ $site }}" style="color:#5a6170; text-decoration:underline;">{{ preg_replace('#^https?://#', '', $site) }}</a>
                                &nbsp;·&nbsp;
                                <a href="mailto:hello@vtapp.com.ng" style="color:#5a6170; text-decoration:underline;">hello@vtapp.com.ng</a>
                                &nbsp;·&nbsp;
                                <a href="tel:+2347018508896" style="color:#5a6170; text-decoration:none;">+234 701 850 8896</a>
                            </p>
                            @yield('footer_extra')
                            <p style="margin:10px 0 0; color:#a3a8b2;">&copy; {{ date('Y') }} Virtual Tech Applications. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
