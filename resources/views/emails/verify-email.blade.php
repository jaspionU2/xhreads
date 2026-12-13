<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifique seu e-mail</title>
</head>
<body style="margin:0;padding:0;background-color:#F8FAFC;font-family:Arial,Helvetica,sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#F8FAFC;padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="520" cellpadding="0" cellspacing="0" style="background-color:#ffffff;border:1px solid #E2E8F0;border-radius:10px;padding:32px;">
                    <tr>
                        <td style="font-size:22px;font-weight:bold;color:#0F172A;">
                            Fórum <span style="color:#1D4ED8;">web-develop</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding-top:16px;font-size:18px;font-weight:bold;color:#0F172A;">
                            Olá, {{ $user->name ?? 'visitante' }}! Confirme seu e-mail
                        </td>
                    </tr>
                    <tr>
                        <td style="padding-top:12px;font-size:14px;line-height:1.6;color:#475569;">
                            Falta só um passo para ativar sua conta. Clique no botão abaixo para verificar
                            seu endereço de e-mail:
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding-top:24px;padding-bottom:24px;">
                            <a href="{{ $url }}" style="display:inline-block;background-color:#1D4ED8;color:#ffffff;font-size:14px;font-weight:bold;text-decoration:none;padding:12px 28px;border-radius:10px;">
                                Verificar e-mail
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size:13px;line-height:1.6;color:#64748B;">
                            Se o botão não funcionar, copie e cole este link no navegador:
                            <br>
                            <a href="{{ $url }}" style="color:#1D4ED8;word-break:break-all;">{{ $url }}</a>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding-top:16px;font-size:13px;line-height:1.6;color:#64748B;">
                            Este link expira em 60 minutos. Se você não criou uma conta, ignore este e-mail.
                        </td>
                    </tr>
                </table>
                <p style="font-size:12px;color:#94A3B8;">Fórum web-develop · mensagem automática, não responda.</p>
            </td>
        </tr>
    </table>
</body>
</html>
