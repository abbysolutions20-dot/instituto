<?php
// 🔹 Datos de conexión
$host = "localhost";
$usuario = "root";
$contrasena = ""; // coloca tu contraseña si tienes
$basedatos = "instituto";

// 🔹 Crear conexión
$conn = new mysqli($host, $usuario, $contrasena, $basedatos);

// 🔹 Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// 🔹 Configurar UTF-8
$conn->set_charset("utf8");

// 🔹 Recibir datos del formulario
$nombre   = $_POST['nombre'] ?? '';
$apellido = $_POST['apellido'] ?? '';
$dni      = $_POST['dni'] ?? '';
$correo   = $_POST['correo'] ?? '';
$curso    = $_POST['curso'] ?? '';
$mensaje  = $_POST['mensaje'] ?? '';

// 🔹 Validación básica
if (empty($nombre) || empty($apellido) || empty($dni) || empty($correo) || empty($curso)) {
    die("Todos los campos obligatorios deben completarse.");
}

// 🔹 Preparar consulta (segura)
$sql = "INSERT INTO inscripciones (nombre, apellido, dni, correo, curso, mensaje)
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

// 🔹 Vincular parámetros
$stmt->bind_param("ssssss", $nombre, $apellido, $dni, $correo, $curso, $mensaje);

// 🔹 Ejecutar
if ($stmt->execute()) {

    echo "<script>
            alert('Inscripción guardada correctamente');
            window.location='index.html#inscripcion';
          </script>";

} else {
    echo "Error al guardar: " . $stmt->error;
}

// 🔹 Cerrar conexión
$stmt->close();
$conn->close();
?>