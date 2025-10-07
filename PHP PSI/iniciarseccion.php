<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "registrarse";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$email = $_POST['correo'];
$clave = $_POST['contrasena'];

// Buscar el correo en la base de datos
$query = "SELECT password FROM usuarios WHERE email = '$email'";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if ($row['password'] === $clave) {
        echo "Inicio de sesión exitoso.";
    } else {
        echo "<p style='color:red;'>Contraseña incorrecta, inténtelo de nuevo.</p>";
    }
} else {
    echo "<p style='color:red;'>El correo no existe.</p>";
}

$conn->close();
?>