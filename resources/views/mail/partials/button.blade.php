{{-- Bulletproof button: works in Outlook and webmail --}}
<table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:{{ $margin ?? '28px 0 0' }};">
    <tr>
        <td align="center" bgcolor="{{ $bg ?? '#1c2687' }}" style="border-radius:8px; background:{{ $bg ?? '#1c2687' }}; border:1px solid {{ $border ?? ($bg ?? '#1c2687') }};">
            <a href="{{ $href }}" target="_blank"
                style="display:inline-block; padding:13px 24px; font-family:'Geist', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; font-size:14px; font-weight:600; color:{{ $color ?? '#ffffff' }}; text-decoration:none; border-radius:8px;">
                {{ $label }}&nbsp;&rarr;
            </a>
        </td>
    </tr>
</table>
