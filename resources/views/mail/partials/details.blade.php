{{-- Key/value summary panel. $rows = [['Label', 'Value (HTML)'], ...]; optional $title, $margin. --}}
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="m-panel"
    style="margin:{{ $margin ?? '28px 0 0' }}; border:1px solid #e4e6eb; border-radius:12px; border-collapse:separate; background:#f6f7f9;">
    @if (!empty($title))
        <tr>
            <td colspan="2" class="m-muted" style="padding:16px 20px 6px; font-size:11px; font-weight:600; letter-spacing:0.12em; text-transform:uppercase; color:#8a909c;">{{ $title }}</td>
        </tr>
    @endif
    @foreach ($rows as $i => [$label, $value])
        <tr>
            <td class="m-muted m-line" style="padding:11px 20px; {{ $i ? 'border-top:1px solid #e4e6eb;' : '' }} font-size:13px; color:#8a909c; width:110px; vertical-align:top;">{{ $label }}</td>
            <td class="m-strong m-line" style="padding:11px 20px; {{ $i ? 'border-top:1px solid #e4e6eb;' : '' }} font-size:14px; font-weight:500; color:#0c0f17; word-break:break-word;">{!! $value !!}</td>
        </tr>
    @endforeach
</table>
