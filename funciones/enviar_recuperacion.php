<?php

header('Content-Type: text/plain');

require_once 'conexion.php';

require_once '../PHPMailer/src/PHPMailer.php';
require_once '../PHPMailer/src/SMTP.php';
require_once '../PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Método no permitido');
}

$email = trim($_POST['email'] ?? '');

if (empty($email)) {
    exit('no_encontrado');
}

$mail = new PHPMailer(true);

try {

    // BUSCAR USUARIO
    $sql = "SELECT id_usuario, usuario
            FROM usuario
            WHERE email = ?";

    $stmt = $conexion->prepare($sql);

    if (!$stmt) {
        exit('error: ' . $conexion->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $resultado = $stmt->get_result();
    $usuario = $resultado->fetch_assoc();

    if (!$usuario) {
        exit('no_encontrado');
    }

    // GENERAR TOKEN
    $token = bin2hex(random_bytes(32));
    $expiracion = date('Y-m-d H:i:s', strtotime('+1 hour'));

    // GUARDAR TOKEN
    $sql = "UPDATE usuario
            SET reset_token = ?, reset_expira = ?
            WHERE id_usuario = ?";

    $stmt = $conexion->prepare($sql);

    if (!$stmt) {
        exit('error: ' . $conexion->error);
    }

    $stmt->bind_param(
        "ssi",
        $token,
        $expiracion,
        $usuario['id_usuario']
    );

    $stmt->execute();

    // CREAR ENLACE
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        ? "https://"
        : "http://";

    $host = $_SERVER['HTTP_HOST'];

    $enlace = $protocol .
        $host .
            '/ChangoVision/html/reset_contra.php?token=' .
        $token;

    // CONFIGURAR SMTP
    $mail->SMTPDebug = SMTP::DEBUG_OFF;
    $mail->isSMTP();

    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;

    
    //tenemos que tener activada la verificacion de 2 pasos; C. 
    //https://myaccount.google.com/apppasswords <-- para colocar la contraseña de aplicacion de Google y poder hacer que funcione Mailer

    // CORREO DEL SISTEMA
    $mail->Username = 'chagovision.system@gmail.com';

    // CONTRASEÑA DE APLICACIÓN DE GOOGLE SIN ESPACIOS
    $mail->Password = 'jonqhfkqidoblbyx';

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->CharSet = 'UTF-8';

    $mail->SMTPOptions = [
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        ]
    ];

    // REMITENTE
    $mail->setFrom(
        'chagovision.system@gmail.com',
        'Chago Vision'
    );

    // DESTINATARIO AUTOMÁTICO
    $mail->addAddress(
        $email,
        $usuario['usuario']
    );

    // CONTENIDO
    $mail->isHTML(true);

    $mail->Subject = 'Recuperación de contraseña - Chago Vision';

    $mail->Body = "
        <html>
        <body style='font-family: Arial, sans-serif; background:#f4f4f4; padding:20px;'>

            <div style='max-width:600px; margin:auto; background:#ffffff; padding:25px; border-radius:12px;'>

                <h2 style='color:#1b4f6e;'>Recuperación de contraseña</h2>

                <p>Hola <strong>{$usuario['usuario']}</strong>,</p>

                <p>Recibimos una solicitud para restablecer tu contraseña en <strong>Chago Vision</strong>.</p>

                <p>Haz clic en el siguiente botón para crear una nueva contraseña:</p>

                <p style='text-align:center;'>
                    <a href='$enlace'
                       style='
                            background:#1b4f6e;
                            color:white;
                            padding:12px 20px;
                            text-decoration:none;
                            border-radius:6px;
                            display:inline-block;
                       '>
                        Restablecer contraseña
                    </a>
                </p>

                <p>O copia este enlace en tu navegador:</p>

                <p>
                    <a href='$enlace'>$enlace</a>
                </p>

                <p><strong>Este enlace expirará en 1 hora.</strong></p>

                <p>Si no solicitaste este cambio, ignorá este mensaje.</p>

            </div>

        </body>
        </html>
    ";

    $mail->AltBody = "
Recuperación de contraseña - Chago Vision

Hola {$usuario['usuario']}

Recibimos una solicitud para restablecer tu contraseña.

Link:
$enlace

Este enlace expirará en 1 hora.

Si no solicitaste este cambio, ignorá este mensaje.
    ";

    $mail->send();

    echo 'enviado';

} catch (Exception $e) {

    echo 'error: ' . $mail->ErrorInfo;

} catch (Throwable $e) {

    echo 'error: ' . $e->getMessage();
}

?>