<?php 
session_start();

    function media($alumno){
        $numericos = ['u1', 'u2' , 'u3', 'u4', 'u5'];
        $media;
        foreach($alumno as $nota => $nn){
            if(in_array($nota, $numericos)){
                $media += $nn; 
            }
        }
        $media = (float) $media / count($media);
        return $media;
    }


    function ponderada($alumno){
        $pond; 
        $pond += $alumno['u1']*0.1;
        $pond += $alumno['u2']*0.2;
        $pond += $alumno['u3']*0.2;
        $pond += $alumno['u4']*0.3;
        $pond += $alumno['u5']*0.2;
        return $pond;
    }

    function res($ponderada){
    $nota = round($ponderada);
    switch($nota){
        case 1:
            case 2:
                case 3:
                    case 4:
                        return "INSUFICIENTE";
        case 5:
            return "SUFICIENTE";
            case 6:
                return "BIEN";
        case 7:
            case 8:
                return "NOTABLE";
        case 9:
            case 10:
                return "SOBRESALIENTE";

    }
    }
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Estadísticas</title>
</head>

<body>
    <h1>Estadísticas del último alumno</h1>
    <p>Alumno: <strong> <?php echo $_SESSION["ultimoAlumno"]["nombre"]?></strong></p>
    <table>
        <tr>
            <th>Media de las cinco notas</th>
            <td>[<?php echo media($_SESSION["ultimoAlumno"]);?> ]</td>
        </tr>
        <tr>
            <th>Nota total ponderada</th>
            <td>[<?php echo ponderada($_SESSION["ultimoAlumno"]);?> ]</td>
        </tr>
        <tr>
            <th>Nota final (redondeada)</th>
            <td>[ <?php echo round(ponderada($_SESSION["ultimoAlumno"]));?>]</td>
        </tr>
        <tr>
            <th>Calificación</th>
            <td>[<?php echo res(ponderada($_SESSION["ultimoAlumno"]));?> ]</td>
        </tr>
    </table>
    <p><a href="menu.php">Volver al menú</a></p>
</body>

</html>