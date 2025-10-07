<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "registrarse";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$usuario = $_POST['nombre'];
$email = $_POST['correo'];
$clave = $_POST['contrasena'];

// Valida el formato del email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "El correo no es válido.";
    $conn->close();
    exit;
}

// Verificar si el usuario o el email ya existen
$query = "SELECT * FROM usuarios WHERE usuario = '$usuario' OR email = '$email'";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    echo "El nombre de usuario o el correo ya están registrados.";
} else {
    $query = "INSERT INTO usuarios (usuario, email, password) VALUES ('$usuario', '$email', '$clave')";
    $result = $conn->query($query);

    if ($result) {
        echo "Registro exitoso.";
    } else {
        echo "Error al registrar.";
    }
}

$conn->close();
?>