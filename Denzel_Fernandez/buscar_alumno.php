
<?php 
session_start();
require_once('estadisticas.php');
$alumno;
    if($_SERVER["REQUEST_METHOD" === "POST"]){
        if(array_key_exists($_POST["nombre"], $_SESSION['listaAlumnos'])){
            $alumno  = $_SESSION[$_POST['nombre']];
        }
        
    }

?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Buscar alumno</title>
</head>

<body>
    <h1>Buscar alumno</h1>
    <p>Alumnos guardados: <strong>[ ]</strong> de 30</p>
    <div>Alumno no encontrado</div>
    <form action="buscar_alumno.php" method="post">
        <label for="nombre">Nombre del alumno</label><input id="nombre" name="nombre" required>
        <button type="submit">Buscar</button>
    </form>
    <h2>Alumno: <?php echo $alumno['nombre']?></h2>
    <table>
        <tr>
            <th>Unidad 1</th>
            <td>[<?php echo $alumno['u1']?> ]</td>
        </tr>
        <tr>
            <th>Unidad 2</th>
            <td>[<?php echo $alumno['u2']?> ]</td>
        </tr>
        <tr>
            <th>Unidad 3</th>
            <td>[<?php echo $alumno['u3']?> ]</td>
        </tr>
        <tr>
            <th>Unidad 4</th>
            <td>[<?php echo $alumno['u4']?> ]</td>
        </tr>
        <tr>
            <th>Unidad 5</th>
            <td>[<?php echo $alumno['u5']?> ]</td>
        </tr>
        <tr>
            <th>Media</th>
            <td>[<?php echo media()?> ]</td>
        </tr>
    </table>
    <p><a href="menu.php">Volver al menú</a></p>
</body>

</html>