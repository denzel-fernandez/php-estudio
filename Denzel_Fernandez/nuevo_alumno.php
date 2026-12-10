<?php 
session_start();
$_SESSION['ultimoAlumno'];
$numericos = ['u1', 'u2' , 'u3', 'u4', 'u5'];
$datosCorrectos;
$listaLlena;


if(!isset($_SESSION['listaAlumnos'])){
    $_SESSION["listaAlummnos"];
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
        foreach($_POST as $dato => $valor){
            if(in_array($dato, $numericos)){
                if(is_nan($valor)){
                    $datosCorrectos = false;
                    break;
                }elseif($valor >10 || $valor<0){
                    $datosCorrectos = false;
                    break;
                }
                 
            }
            if(isset($_SESSION["ultimoAlumno"])) unset($_SESSION['ultimoAlumno']);
            

        }
    $_SESSION['ultimoAlumno'] =
    [
        "nombre" => $_POST["nombre"],
        'u1' => $_POST['u1'],
        'u2' => $_POST['u2'],
        'u3' => $_POST['u3'],
        'u4' => $_POST['u4'],
        'u5' => $_POST['u5'],
    ];
    $_SESSION['listaAlumnos'][$_POST["nombre"]] = [
        'u1' => $_POST['u1'],
        'u2' => $_POST['u2'],
        'u3' => $_POST['u3'],
        'u4' => $_POST['u4'],
        'u5' => $_POST['u5'],
    ];
        
    }else{
        $listaLlena = true;
    }
    header("Location: menu.php");

?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Nuevo alumno</title>
</head>

<body>
    <h1>Nuevo alumno</h1>
     <?php if($datosCorrectos = false){?>
    <div>Error de validacion</div>
    <?php }?>

    <form action="nuevo_alumno.php" method="post">
        <label for="nombre">Nombre del alumno</label><input id="nombre" name="nombre" required><br>
        <label for="u1">Nota Unidad 1</label><input id="u1" name="u1" type="text" required><br>
        <label for="u2">Nota Unidad 2</label><input id="u2" name="u2" type="text" required><br>
        <label for="u3">Nota Unidad 3</label><input id="u3" name="u3" type="text" required><br>
        <label for="u4">Nota Unidad 4</label><input id="u4" name="u4" type="text" required><br>
        <label for="u5">Nota Unidad 5</label><input id="u5" name="u5" type="text" required><br>
        <button type="submit">Guardar</button>
    </form>
    <p><a href="menu.php">Volver al menú</a></p>
</body>

</html>