<?php 
session_start();
if($_SESSION["usuario"] != "profe") {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Menú</title>
</head>

<body>
    <h1>Cuaderno del profesor</h1>
    <p>Profesor: <strong>[<?php echo $_SESSION['usuario']?>]</strong></p>
    <div>Mensaje informativo</div>
    <nav>
        <a href="nuevo_alumno.php">1. Introducir datos de un nuevo alumno</a><br>
        <a href="estadisticas.php">2. Ver estadísticas del último alumno</a><br>
        <a href="pesos.php">3. Ver los pesos de cada unidad</a><br>
        <a href="buscar_alumno.php">4. Buscar un alumno por nombre</a><br>
        <a href="salir.php">5. Salir</a><br>
    </nav>
</body>

</html>