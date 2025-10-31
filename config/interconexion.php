<?php
include 'conexion.php';

if (!$conn) {
    die("Error de conexión a la base de datos: " . mysqli_connect_error());
}

if(isset($_POST["btn"])){

    $nombre = mysqli_real_escape_string($conn, trim($_POST["nombre"]));
    $correo = mysqli_real_escape_string($conn, trim($_POST["correo"]));
    $celular = mysqli_real_escape_string($conn, trim($_POST["celular"]));
    $mensaje = mysqli_real_escape_string($conn, trim($_POST["mensaje"]));
    
    if(empty($nombre) || empty($correo) || empty($celular) || empty($mensaje)){
        echo "<!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Error</title>
            <style>
                body { font-family: Arial, sans-serif; padding: 20px; text-align: center; }
                .error { color: red; }
                a { display: inline-block; margin-top: 20px; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; }
            </style>
        </head>
        <body>
            <h2 class='error'>Por favor completa todos los campos</h2>
            <a href='contacto.html'>Volver al formulario</a>
        </body>
        </html>";
        exit();
    }
    
    if(!filter_var($correo, FILTER_VALIDATE_EMAIL)){
        echo "<!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <title>Error</title>
            <style>
                body { font-family: Arial, sans-serif; padding: 20px; text-align: center; }
                .error { color: red; }
                a { display: inline-block; margin-top: 20px; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; }
            </style>
        </head>
        <body>
            <h2 class='error'> El formato del correo electrónico no es válido</h2>
            <a href='contacto.html'>Volver al formulario</a>
        </body>
        </html>";
        exit();
    }
    
    $sql = "INSERT INTO clientes (nombre, correo, celular, mensaje) 
            VALUES ('$nombre', '$correo', '$celular', '$mensaje')";
    
    $ejecutar = mysqli_query($conn, $sql);
    
    if($ejecutar){
         header("Location: ../contact.html?success=1");
        mysqli_close($conn);
    } else {
        echo "<!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <title>Error</title>
            <style>
                body { font-family: Arial, sans-serif; padding: 20px; text-align: center; }
                .error { color: red; }
                a { display: inline-block; margin-top: 20px; padding: 10px 20px; background: #dc3545; color: white; text-decoration: none; border-radius: 5px; }
            </style>
        </head>
        <body>
            <h2 class='error'>Error al guardar la información</h2>
            <p>Error: " . mysqli_error($conn) . "</p>
            <a href='contacto.html'>Volver al formulario</a>
        </body>
        </html>";
    }
    
    mysqli_close($conn);
} else {
    echo "<!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <title>Acceso Denegado</title>
        <style>
            body { font-family: Arial, sans-serif; padding: 20px; text-align: center; }
            .warning { color: orange; }
            a { display: inline-block; margin-top: 20px; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; }
        </style>
    </head>
    <body>
        <h2 class='warning'> Acceso no autorizado</h2>
        <a href='contacto.html'>Volver al formulario</a>
    </body>
    </html>";
}
?>