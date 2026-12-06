{{--
    Base email layout.

    Light colours are inlined so every client renders them; the m-* classes switch to
    the dark palette when the reader's system uses dark mode (Apple Mail, iOS Mail,
    Outlook for Mac and Outlook.com via [data-ogsc]/[data-ogsb]). Gmail applies its own
    dark mode on top of the light design.

    Sections: title, preheader, header_label, hero_badge, hero_title, hero_lead,
    content, signature (optional, shown when defined), footer_extra.
--}}
@php
    $font = "'Geist', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif";
    $mono = "'Geist Mono', ui-monospace, SFMono-Regular, Menlo, Consolas, monospace";
    $site = rtrim(config('app.url'), '/');
    $host = preg_replace('#^https?://#', '', $site);
    $hero = asset('mail/hero.jpg');

    // Dark palette, applied by class with !important over the inline light styles.
    $dark = [
        '.m-page' => 'background:#0b0d12 !important;',
        '.m-card' => 'background:#12151c !important; border-color:#232836 !important;',
        '.m-panel' => 'background:#181c25 !important; border-color:#262b38 !important;',
        '.m-strong' => 'color:#f3f5f9 !important;',
        '.m-body' => 'color:#b3b9c6 !important;',
        '.m-muted' => 'color:#7c8393 !important;',
        '.m-line' => 'border-color:#262b38 !important;',
        '.m-accent' => 'color:#8ea1ff !important;',
        '.m-chip' => 'background:#1c2550 !important; color:#aebcff !important;',
        '.m-dot' => 'background:#2f5bff !important; color:#ffffff !important;',
        '.m-rail' => 'border-color:#2b3350 !important;',
        '.m-btn2' => 'background:#181c25 !important; border-color:#323847 !important;',
        '.m-btn2 a' => 'color:#f3f5f9 !important;',
    ];
@endphp
<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <meta name="format-detection" content="telephone=no, date=no, address=no, email=no">
    <meta name="color-scheme" content="light dark">
    <meta name="supported-color-schemes" content="light dark">
    <title>@yield('title', config('app.name'))</title>
    <!--[if mso]><noscript><xml><o:OfficeDocumentSettings><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml></noscript><![endif]-->
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=Geist+Mono:wght@500&display=swap" rel="stylesheet">
    <style>
        :root { color-scheme: light dark; supported-color-schemes: light dark; }
        body { margin: 0; padding: 0; width: 100% !important; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table { border-collapse: collapse; mso-table-lspace: 0; mso-table-rspace: 0; }
        img { border: 0; outline: none; text-decoration: none; -ms-interpolation-mode: bicubic; }
        a { color: #2f5bff; }
        .m-hover:hover { opacity: .88; }
        @media only screen and (max-width: 620px) {
            .container { width: 100% !important; }
            .px { padding-left: 22px !important; padding-right: 22px !important; }
            .hero-pad { padding: 28px 22px 34px !important; }
            .hero-title { font-size: 26px !important; }
            .stack { display: block !important; width: 100% !important; text-align: left !important; }
            .stack-gap { padding: 0 0 14px !important; }
            .hide-sm { display: none !important; }
        }
        @media (prefers-color-scheme: dark) {
            @foreach ($dark as $selector => $rules)
                {{ $selector }} { {!! $rules !!} }
            @endforeach
        }
        @foreach ($dark as $selector => $rules)
            [data-ogsc] {{ $selector }}, [data-ogsb] {{ $selector }} { {!! $rules !!} }
        @endforeach
    </style>
</head>

<body class="m-page" style="margin:0; padding:0; background:#eef0f4;">
    {{-- Preheader (inbox preview text) --}}
    <div style="display:none; max-height:0; overflow:hidden; opacity:0; color:transparent; mso-hide:all;">
        @yield('preheader')&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;
    </div>

    <table role="presentation" class="m-page" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#eef0f4;">
        <tr>
            <td align="center" style="padding:32px 12px 24px;">
                <table role="presentation" class="container" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px; max-width:600px; border-collapse:separate;">

                    {{-- Hero: navy in both themes --}}
                    <tr>
                        <td background="{{ $hero }}" bgcolor="#070b24" valign="top"
                            style="background:#070b24 url('{{ $hero }}') center / cover no-repeat; border-radius:16px 16px 0 0;">
                            <!--[if gte mso 9]><v:rect xmlns:v="urn:schemas-microsoft-com:vml" fill="true" stroke="false" style="width:600px;"><v:fill type="frame" src="{{ $hero }}" color="#070b24" /><v:textbox inset="0,0,0,0"><![endif]-->
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td class="hero-pad" style="padding:30px 44px 42px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td style="vertical-align:middle;">
                                                    <a href="{{ $site }}" style="text-decoration:none;">
                                                        <img src="{{ asset('home/img/logo.png') }}" width="30" alt="VTAPP" style="display:inline-block; vertical-align:middle; height:auto;">
                                                        <span style="display:inline-block; vertical-align:middle; margin-left:10px; font-family:{!! $font !!}; font-size:16px; font-weight:600; letter-spacing:-0.01em; color:#ffffff;">VTAPP</span>
                                                    </a>
                                                </td>
                                                <td align="right" class="hide-sm" style="vertical-align:middle;">
                                                    <span style="display:inline-block; padding:5px 12px; border:1px solid #2a3368; border-radius:999px; font-family:{!! $font !!}; font-size:11px; font-weight:500; letter-spacing:0.04em; color:#b6bfd9;">
                                                        @yield('header_label', 'Digital product agency')
                                                    </span>
                                                </td>
                                            </tr>
                                        </table>

                                        @hasSection('hero_badge')
                                            <p style="margin:38px 0 0;">
                                                <span style="display:inline-block; padding:6px 13px; border-radius:999px; background:#1b2a6b; font-family:{!! $font !!}; font-size:12px; font-weight:600; color:#c3ceff;">
                                                    @yield('hero_badge')
                                                </span>
                                            </p>
                                        @endif
                                        <h1 class="hero-title" style="margin:{{ View::hasSection('hero_badge') ? '16px' : '38px' }} 0 0; font-family:{!! $font !!}; font-size:30px; line-height:1.2; font-weight:600; letter-spacing:-0.02em; color:#ffffff;">
                                            @yield('hero_title', config('app.name'))
                                        </h1>
                                        @hasSection('hero_lead')
                                            <p style="margin:14px 0 0; max-width:460px; font-family:{!! $font !!}; font-size:15px; line-height:1.65; color:#b6bfd9;">
                                                @yield('hero_lead')
                                            </p>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                            <!--[if gte mso 9]></v:textbox></v:rect><![endif]-->
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#2f5bff; height:3px; line-height:3px; font-size:0;">&nbsp;</td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td class="m-card m-body px" style="background:#ffffff; border:1px solid #e4e6eb; border-top:0; border-radius:0 0 16px 16px; padding:38px 44px 40px; font-family:{!! $font !!}; font-size:15px; line-height:1.65; color:#4a5160;">
                            @yield('content')

                            @hasSection('signature')
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:36px 0 0;">
                                    <tr>
                                        <td class="m-line" style="border-top:1px solid #e4e6eb; padding-top:24px;">
                                            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                                <tr>
                                                    <td align="center" bgcolor="#070b24" style="width:44px; height:44px; border-radius:12px; background:#070b24; vertical-align:middle;">
                                                        <img src="{{ asset('home/img/logo.png') }}" width="24" alt="VTAPP" style="display:inline-block; width:24px; height:auto; vertical-align:middle;">
                                                    </td>
                                                    <td style="padding-left:14px; vertical-align:middle; font-family:{!! $font !!};">
                                                        <p class="m-muted" style="margin:0; font-size:13px; color:#8a909c;">Kind regards,</p>
                                                        <p class="m-strong" style="margin:2px 0 0; font-size:15px; font-weight:600; color:#0c0f17;">@yield('signature')</p>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            @endif
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td align="center" class="m-muted" style="padding:30px 24px 8px; font-family:{!! $font !!}; font-size:12px; line-height:1.7; color:#8a909c;">
                            <p style="margin:0 0 12px;">
                                <a href="{{ $site }}" class="m-body" style="color:#4a5160; text-decoration:none; font-weight:500;">Website</a>
                                <span style="padding:0 8px;">·</span>
                                <a href="{{ $site }}/#work" class="m-body" style="color:#4a5160; text-decoration:none; font-weight:500;">Our work</a>
                                <span style="padding:0 8px;">·</span>
                                <a href="{{ $site }}/profile" class="m-body" style="color:#4a5160; text-decoration:none; font-weight:500;">Founder</a>
                                <span style="padding:0 8px;">·</span>
                                <a href="mailto:hello@vtapp.com.ng" class="m-body" style="color:#4a5160; text-decoration:none; font-weight:500;">Email us</a>
                            </p>
                            <p style="margin:0 0 4px;">
                                <strong class="m-body" style="color:#4a5160;">Virtual Tech Applications (VTAPP)</strong> · Awka / Abuja, Nigeria
                            </p>
                            <p style="margin:0;">
                                <a href="mailto:hello@vtapp.com.ng" class="m-muted" style="color:#8a909c; text-decoration:none;">hello@vtapp.com.ng</a>
                                &nbsp;·&nbsp;
                                <a href="tel:+2347018508896" class="m-muted" style="color:#8a909c; text-decoration:none;">+234 701 850 8896</a>
                                &nbsp;·&nbsp;
                                <a href="{{ $site }}" class="m-muted" style="color:#8a909c; text-decoration:none;">{{ $host }}</a>
                            </p>
                            @yield('footer_extra')
                            <p style="margin:14px 0 0; color:#a3a8b2;">&copy; {{ date('Y') }} Virtual Tech Applications. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
