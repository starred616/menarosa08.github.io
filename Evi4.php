<?php
function encriptarCadena($cadena) {
    return sha1($cadena);
}

if ($_POST) {
    $nombre = $_POST['nombre'];
    $fecha = $_POST['fecha'];

    $actual = new DateTime();
    $nacimiento = new DateTime($fecha);
    $diferencia = $actual->diff($nacimiento);

    $dias = $diferencia->days;
    $horas = $dias * 24;
    $minutos = $horas * 60;
    $segundos = $minutos * 60;
    $semanas = floor($dias / 7);

    $nombreEncriptado = encriptarCadena($nombre);

    echo '
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Resultado</title>
        <link rel="stylesheet" href="estilos.css">
    </head>
    <body>
        <div class="contenedor">
            <h1>Resultado</h1>
            <p>Nombre: '.$nombre.'</p>
            <p>Nombre encriptado: '.$nombreEncriptado.'</p>
            <p>Edad en días: '.$dias.'</p>
            <p>Edad en semanas: '.$semanas.'</p>
            <p>Edad en horas: '.$horas.'</p>
            <p>Edad en minutos: '.$minutos.'</p>
            <p>Edad en segundos: '.$segundos.'</p>
            <a href="index.html">Volver</a>
        </div>
    </body>
    </html>
    ';
}
?>