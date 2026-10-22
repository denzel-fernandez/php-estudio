<?php
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["nota"])){
    $nota = $_GET["nota"] +0;
    if ($nota >= 0 && $nota <= 10){

        switch($nota){
            case 0: 
                case 1:
                    case 2:
                        case 3:
                            case 4: 
                                echo "suspenso";
                                break;
            case 5:
                case 6:
                    echo "aprobado";
                    break;
            case 7: 
                case 8:
                    echo "Notable";
                    break;
                    case 9:
                        case 10:
                            echo "Sobresaliente";
                            break;
                            default:
                            echo "Nota no válida?";
                            break;
        }
        echo "<br>";
    } 
}