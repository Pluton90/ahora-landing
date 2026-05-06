<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Información del formulario
$nombre = $_POST['nombre'];
$email = $_POST['email'];
$celular = $_POST['celular'];
$categoria = $_POST['categoria'];


// Construir el mensaje
$mensaje = "Este mensaje fue enviado por " . $nombre . ",\r\n";
$mensaje .= "Su email es: " . $email . ",\r\n";
$mensaje .= "Su teléfono es: " . $celular . ",\r\n";
$mensaje .= "Le interesa participar en: " . $categoria . ",\r\n";

// Definir mail de recepción y asunto
$destinatario = "sumate@ahorapba.com";
$asunto = "Hola quiero contactarme con Ahora!";

// Construir las cabeceras
$headers = "From: " . $email . "\r\n" .
           "Reply-To: " . $email . "\r\n" .
           "X-Mailer: PHP/" . phpversion() . "\r\n" .
           "MIME-Version: 1.0\r\n" .
           "Content-Type: text/plain; charset=utf-8\r\n";

// Enviar el correo
if (mail($destinatario, $asunto, $mensaje, $headers)) {
// Redirigir después de enviar el formulario
    header("Location: https://ahorapba.com"); // Asegúrate de que la URL sea correcta
    exit();  // Asegúrate de detener el script después de la redirección
} else {
    echo "Error al enviar el correo.";
}