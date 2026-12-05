{{-- Key/value detail table. $rows = [['Label', 'Value'], ...] --}}
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
    style="margin:{{ $margin ?? '24px 0 0' }}; border:1px solid #e4e6eb; border-radius:10px; border-collapse:separate; background:#f6f7f9;">
    @if (!empty($title))
        <tr>
            <td colspan="2" style="padding:14px 18px 4px; font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:#8a909c;">{{ $title }}</td>
        </tr>
    @endif
    @foreach ($rows as $i => [$label, $value])
        <tr>
            <td style="padding:10px 18px; {{ $i ? 'border-top:1px solid #e4e6eb;' : '' }} font-size:13px; color:#8a909c; width:120px; vertical-align:top;">{{ $label }}</td>
            <td style="padding:10px 18px; {{ $i ? 'border-top:1px solid #e4e6eb;' : '' }} font-size:14px; font-weight:500; color:#0c0f17; word-break:break-word;">{!! $value !!}</td>
        </tr>
    @endforeach
</table>
