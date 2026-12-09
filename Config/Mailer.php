<?php
/**
 * Fancy Italian Soda - Envío de correos a clientes (SMTP con PHPMailer) - Config/Mailer.php
 *
 * InfinityFree no permite mail() de PHP, por eso se envía por SMTP (Gmail).
 * Los datos de la cuenta van en Config/correo.php (ver Config/correo.example.php).
 * Si ese archivo no existe o está incompleto, no se envía nada y la página sigue funcionando.
 *
 * Correos que se envían (solo a clientes):
 *   1. Bienvenida al registrarse            -> enviarCorreoBienvenida()
 *   2. Pedido entregado (estado final)      -> enviarCorreoPedidoEntregado()
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

require_once __DIR__ . '/../Libs/PHPMailer/Exception.php';
require_once __DIR__ . '/../Libs/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../Libs/PHPMailer/SMTP.php';

/**
 * Lee la configuración SMTP. Devuelve null si no está lista.
 */
function obtenerConfigCorreo(): ?array
{
    $archivo = __DIR__ . '/correo.php';
    if (!is_file($archivo)) {
        return null;
    }
    $cfg = require $archivo;
    if (!is_array($cfg) || empty($cfg['usuario']) || empty($cfg['password'])
        || strpos((string)$cfg['password'], 'PEGA_AQUI') !== false) {
        return null;
    }
    return $cfg;
}

/**
 * Envía un correo HTML. Nunca lanza errores: si falla, lo registra y devuelve false.
 */
function enviarCorreo(string $paraEmail, string $paraNombre, string $asunto, string $html): bool
{
    $cfg = obtenerConfigCorreo();
    if ($cfg === null || !filter_var($paraEmail, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = $cfg['host'] ?? 'smtp.gmail.com';
        $mail->Port       = (int)($cfg['puerto'] ?? 587);
        $mail->SMTPAuth   = true;
        $mail->Username   = $cfg['usuario'];
        $mail->Password   = $cfg['password'];
        $mail->SMTPSecure = ((int)$mail->Port === 465) ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Timeout    = 12;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom($cfg['usuario'], $cfg['nombre_remitente'] ?? 'Fancy Italian Soda');
        $mail->addAddress($paraEmail, $paraNombre);

        $mail->isHTML(true);
        $mail->Subject = $asunto;
        $mail->Body    = $html;
        $mail->AltBody = trim(html_entity_decode(strip_tags(str_replace(['<br>', '</p>', '</tr>'], "\n", $html)), ENT_QUOTES, 'UTF-8'));

        $mail->send();
        return true;
    } catch (PHPMailerException $e) {
        error_log('Correo no enviado a ' . $paraEmail . ': ' . $e->getMessage());
        return false;
    } catch (\Throwable $e) {
        error_log('Correo no enviado a ' . $paraEmail . ': ' . $e->getMessage());
        return false;
    }
}

/**
 * Plantilla común con los colores de la marca (vino y dorado).
 */
function plantillaCorreo(string $titulo, string $contenidoHtml): string
{
    $tituloSeguro = htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8');
    return '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"></head>'
        . '<body style="margin:0;padding:0;background:#fceef2;font-family:Arial,Helvetica,sans-serif;color:#2b0b14;">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#fceef2;padding:24px 0;"><tr><td align="center">'
        . '<table role="presentation" width="560" cellpadding="0" cellspacing="0" style="max-width:560px;width:100%;background:#ffffff;border-radius:18px;overflow:hidden;">'
        . '<tr><td style="background:#7a1238;padding:26px 28px;text-align:center;">'
        . '<div style="font-family:Georgia,serif;font-style:italic;font-weight:bold;font-size:28px;color:#ffffff;">Fancy Italian <span style="color:#e3c575;">Soda</span></div>'
        . '</td></tr>'
        . '<tr><td style="height:4px;background:#d9b45a;"></td></tr>'
        . '<tr><td style="padding:28px;">'
        . '<h1 style="margin:0 0 14px;font-family:Georgia,serif;font-size:22px;color:#7a1238;">' . $tituloSeguro . '</h1>'
        . $contenidoHtml
        . '</td></tr>'
        . '<tr><td style="background:#fdf1d8;padding:16px 28px;text-align:center;font-size:12px;color:#7a5560;">'
        . 'Refrescantes, frutales y personalizables · Fancy Italian Soda'
        . '</td></tr>'
        . '</table></td></tr></table></body></html>';
}

/**
 * 1. Correo de bienvenida al registrarse.
 */
function enviarCorreoBienvenida(string $email, string $nombre): bool
{
    $nombreSeguro = htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8');
    $contenido = '<p style="font-size:15px;line-height:1.6;margin:0 0 12px;">Hola <strong>' . $nombreSeguro . '</strong>,</p>'
        . '<p style="font-size:15px;line-height:1.6;margin:0 0 12px;">¡Gracias por registrarte! Tu cuenta ya está lista. '
        . 'Ahora puedes pedir tus sodas italianas favoritas, guardar favoritos y acumular puntos con cada compra.</p>'
        . '<p style="font-size:15px;line-height:1.6;margin:0;">¡Te esperamos para tu primera soda! 🍓</p>';

    return enviarCorreo($email, $nombre, '¡Bienvenido/a a Fancy Italian Soda!', plantillaCorreo('¡Bienvenido/a!', $contenido));
}

/**
 * 2. Correo cuando el pedido pasa a "Entregado".
 * $pedido: fila de Pedido::buscarPorId (con items)
 */
function enviarCorreoPedidoEntregado(array $pedido, array $items): bool
{
    $email = (string)($pedido['usuario_email'] ?? '');
    $nombre = (string)($pedido['cliente_nombre'] ?? 'Cliente');
    $codigo = (string)($pedido['codigo_pedido'] ?? ('PED-' . ($pedido['id'] ?? '')));

    $filas = '';
    foreach ($items as $it) {
        $cant = (int)($it['cantidad'] ?? 1);
        $nom = htmlspecialchars((string)($it['producto_nombre'] ?? 'Soda Italiana'), ENT_QUOTES, 'UTF-8');
        $sub = (float)($it['subtotal'] ?? ($cant * (float)($it['precio_unitario'] ?? 0)));
        $filas .= '<tr>'
            . '<td style="padding:8px 0;border-bottom:1px solid #f3dde5;font-size:14px;">' . $cant . ' × ' . $nom . '</td>'
            . '<td style="padding:8px 0;border-bottom:1px solid #f3dde5;font-size:14px;text-align:right;">$ ' . number_format($sub, 0, ',', '.') . '</td>'
            . '</tr>';
    }
    $total = (float)($pedido['total'] ?? 0);

    $contenido = '<p style="font-size:15px;line-height:1.6;margin:0 0 12px;">Hola <strong>' . htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') . '</strong>,</p>'
        . '<p style="font-size:15px;line-height:1.6;margin:0 0 16px;">Tu pedido <strong>' . htmlspecialchars($codigo, ENT_QUOTES, 'UTF-8') . '</strong> fue <strong style="color:#15803d;">entregado</strong>. ¡Esperamos que lo disfrutes!</p>'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:0 0 12px;">' . $filas
        . '<tr><td style="padding:12px 0 0;font-size:16px;font-weight:bold;color:#7a1238;">Total</td>'
        . '<td style="padding:12px 0 0;font-size:16px;font-weight:bold;color:#7a1238;text-align:right;">$ ' . number_format($total, 0, ',', '.') . '</td></tr>'
        . '</table>'
        . '<p style="font-size:15px;line-height:1.6;margin:16px 0 0;">¡Gracias por tu compra! 💛</p>';

    return enviarCorreo($email, $nombre, 'Tu pedido ' . $codigo . ' fue entregado', plantillaCorreo('¡Pedido entregado!', $contenido));
}
