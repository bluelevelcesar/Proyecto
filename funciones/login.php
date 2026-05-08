<?php
session_start();

include __DIR__ . '/conexion.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "success" => false,
        "msg" => "Método no permitido"
    ]);
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if (empty($email) || empty($password)) {
    echo json_encode([
        "success" => false,
        "msg" => "Complete todos los campos"
    ]);
    exit;
}

$sql = "SELECT * FROM usuario WHERE email = ? OR usuario = ?";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    echo json_encode([
        "success" => false,
        "msg" => "Error en la consulta SQL"
    ]);
    exit;
}

$stmt->bind_param("ss", $email, $email);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {

    $usuario = $resultado->fetch_assoc();

    if (password_verify($password, $usuario['contrasena'])) {

        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        $_SESSION['email'] = $usuario['email'];
        $_SESSION['id_rol'] = $usuario['id_rol'];
        $_SESSION['usuario'] = $usuario['usuario'];

        $rol = "otro";

        if ($usuario['id_rol'] == 1) {
            $rol = "admin";
        } elseif ($usuario['id_rol'] == 2) {
            $rol = "cliente";
        } elseif ($usuario['id_rol'] == 3) {
            $rol = "tecnico";
        }

        echo json_encode([
            "success" => true,
            "rol" => $rol,
            "usuario" => $usuario['usuario']
        ]);

    } else {

        echo json_encode([
            "success" => false,
            "msg" => "Contraseña incorrecta"
        ]);
    }

} else {

    echo json_encode([
        "success" => false,
        "msg" => "Usuario no encontrado"
    ]);
}

$stmt->close();
$conexion->close();
?>