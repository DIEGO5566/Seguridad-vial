<?php
// ============================================
//  CONEXIÓN A LA BASE DE DATOS
// ============================================
$host     = "localhost";
$usuario  = "root";
$password = "";
$base     = "formulario_db";

$conn = mysqli_connect($host, $usuario, $password, $base);
if (!$conn) {
    die("❌ Error de conexión: " . mysqli_connect_error());
}

// ============================================
//  RECIBIR DATOS DEL FORMULARIO
// ============================================
$apellido_materno = mysqli_real_escape_string($conn, $_POST['apellido_materno']);
$apellido_paterno = mysqli_real_escape_string($conn, $_POST['apellido_paterno']);
$nombres          = mysqli_real_escape_string($conn, $_POST['nombres']);
$telefono         = mysqli_real_escape_string($conn, $_POST['telefono']);
$direccion        = mysqli_real_escape_string($conn, $_POST['direccion']);
$genero           = mysqli_real_escape_string($conn, $_POST['genero']);
$nombre_tutor     = mysqli_real_escape_string($conn, $_POST['nombre_tutor']);
$edad             = (int) $_POST['edad'];
$matricula        = mysqli_real_escape_string($conn, $_POST['matricula']);

// Convertir fecha al formato correcto AAAA-MM-DD
$fecha_raw = isset($_POST['fecha_nacimiento']) ? trim($_POST['fecha_nacimiento']) : '';
if (!empty($fecha_raw)) {
    $fecha_obj = date_create($fecha_raw);
    $fecha_nacimiento = $fecha_obj ? date_format($fecha_obj, 'Y-m-d') : '2000-01-01';
} else {
    $fecha_nacimiento = '2000-01-01';
}

// ============================================
//  GUARDAR EN LA BASE DE DATOS
// ============================================
$sql = "INSERT INTO alumnos 
        (matricula, apellido_paterno, apellido_materno, nombres, 
         fecha_nacimiento, edad, genero, telefono, direccion, nombre_tutor)
        VALUES 
        ('$matricula', '$apellido_paterno', '$apellido_materno', '$nombres',
         '$fecha_nacimiento', '$edad', '$genero', '$telefono', '$direccion', '$nombre_tutor')";

if (mysqli_query($conn, $sql)) {
    echo "<!DOCTYPE html>
    <html><head><meta charset='UTF-8'>
    <style>
        body { font-family: Arial; text-align: center; padding: 50px; background: #f0f8ff; }
        .ok  { color: green; font-size: 2em; }
        .botones { display:flex; justify-content:center; gap:15px; flex-wrap:wrap; margin-top:25px; }
        a { display:inline-block; padding:12px 25px;
            color:white; text-decoration:none; border-radius:8px; font-weight:bold; }
        .btn-verde  { background:#4CAF50; }
        .btn-azul   { background:#2196F3; }
    </style></head><body>
    <p class='ok'>✅ ¡Registro guardado correctamente!</p>
    <p>Alumno: <b>$apellido_paterno $apellido_materno, $nombres</b></p>
    <p>Matrícula: <b>$matricula</b></p>
    <div class='botones'>
        <a href='formulario.html' class='btn-verde'>← Registrar otro alumno</a>
        <a href='index.html' class='btn-azul'>🏠 Ir al inicio</a>
    </div>
    </body></html>";
} else {
    echo "<!DOCTYPE html>
    <html><head><meta charset='UTF-8'>
    <style>
        body { font-family: Arial; text-align: center; padding: 50px; background: #fff0f0; }
        .err { color: red; font-size: 1.5em; }
        .botones { display:flex; justify-content:center; gap:15px; flex-wrap:wrap; margin-top:25px; }
        a { display:inline-block; padding:12px 25px;
            color:white; text-decoration:none; border-radius:8px; font-weight:bold; }
        .btn-rojo { background:#f44336; }
        .btn-azul { background:#2196F3; }
    </style></head><body>
    <p class='err'>❌ Error al guardar</p>
    <p>" . mysqli_error($conn) . "</p>
    <div class='botones'>
        <a href='formulario.html' class='btn-rojo'>← Volver al formulario</a>
        <a href='index.html' class='btn-azul'>🏠 Ir al inicio</a>
    </div>
    </body></html>";
}

mysqli_close($conn);
?>