{{--
    Bulletproof button for Outlook and webmail.
    $href, $label; optional $variant ('primary' | 'secondary'), $margin.
--}}
@php
    $secondary = ($variant ?? 'primary') === 'secondary';
    $bg = $secondary ? '#ffffff' : '#2f5bff';
    $border = $secondary ? '#cfd3db' : '#2f5bff';
    $color = $secondary ? '#0c0f17' : '#ffffff';
@endphp
<table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:{{ $margin ?? '28px 0 0' }}; border-collapse:separate;">
    <tr>
        <td align="center" bgcolor="{{ $bg }}" class="{{ $secondary ? 'm-btn2' : '' }}" style="border-radius:10px; background:{{ $bg }}; border:1px solid {{ $border }};">
            <a href="{{ $href }}" target="_blank" class="m-hover"
                style="display:inline-block; padding:13px 22px; font-family:'Geist', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; font-size:14px; font-weight:600; line-height:1; color:{{ $color }}; text-decoration:none; border-radius:10px;">
                {{ $label }}&nbsp;&nbsp;&rarr;
            </a>
        </td>
    </tr>
</table>
