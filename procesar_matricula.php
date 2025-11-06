<?php
// procesar_matricula.php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recoger y sanitizar los datos del formulario
    $grado = htmlspecialchars($_POST['grado']);
    $grupo = htmlspecialchars($_POST['grupo']);
    
    // Información del estudiante
    $tipo_identificacion = htmlspecialchars($_POST['tipo_identificacion']);
    $numero_identificacion = htmlspecialchars($_POST['numero_identificacion']);
    $nombres_completos = htmlspecialchars($_POST['nombres_completos']);
    $limitaciones = isset($_POST['limitaciones']) ? $_POST['limitaciones'] : [];
    $cual_limitacion = htmlspecialchars($_POST['cual_limitacion']);
    $fecha_nacimiento = htmlspecialchars($_POST['fecha_nacimiento']);
    $genero = htmlspecialchars($_POST['genero']);
    $municipio_nacimiento = htmlspecialchars($_POST['municipio_nacimiento']);
    $depto_nacimiento = htmlspecialchars($_POST['depto_nacimiento']);
    
    // Ubicación del estudiante
    $direccion_residencia = htmlspecialchars($_POST['direccion_residencia']);
    $barrio = htmlspecialchars($_POST['barrio']);
    $localidad = htmlspecialchars($_POST['localidad']);
    $telefono = htmlspecialchars($_POST['telefono']);
    $celular = htmlspecialchars($_POST['celular']);
    $estrato = htmlspecialchars($_POST['estrato']);
    $nivel_sisben = htmlspecialchars($_POST['nivel_sisben']);
    $puntaje_sisben = htmlspecialchars($_POST['puntaje_sisben']);
    
    // Situación académica
    $situacion_academica = isset($_POST['situacion_academica']) ? $_POST['situacion_academica'] : [];
    $depto_expulsor = htmlspecialchars($_POST['depto_expulsor']);
    $municipio_expulsor = htmlspecialchars($_POST['municipio_expulsor']);
    
    // Información de padres y acudientes
    $padre = htmlspecialchars($_POST['padre']);
    $cc_padre = htmlspecialchars($_POST['cc_padre']);
    $tel_padre = htmlspecialchars($_POST['tel_padre']);
    $madre = htmlspecialchars($_POST['madre']);
    $cc_madre = htmlspecialchars($_POST['cc_madre']);
    $tel_madre = htmlspecialchars($_POST['tel_madre']);
    $acudiente = htmlspecialchars($_POST['acudiente']);
    $cc_acudiente = htmlspecialchars($_POST['cc_acudiente']);
    $tel_acudiente = htmlspecialchars($_POST['tel_acudiente']);
    
    // Información de salud
    $eps = htmlspecialchars($_POST['eps']);
    $ars = htmlspecialchars($_POST['ars']);
    $ips = htmlspecialchars($_POST['ips']);
    $grupo_sanguineo = htmlspecialchars($_POST['grupo_sanguineo']);
    $rh = htmlspecialchars($_POST['rh']);
    
    // Historia académica
    $historia_anio = $_POST['historia_anio'];
    $historia_grado = $_POST['historia_grado'];
    $historia_institucion = $_POST['historia_institucion'];
    $historia_tipo = $_POST['historia_tipo'];
    
    // Aceptación
    $aceptacion = isset($_POST['aceptacion']) ? "Sí" : "No";
    
    // Aquí puedes procesar los datos como necesites:
    // 1. Guardar en base de datos
    // 2. Enviar por correo
    // 3. Generar un PDF
    // 4. etc.
    
    // Por ahora, solo mostraremos un mensaje de éxito
    echo "<h1>Formulario de Matrícula Procesado</h1>";
    echo "<p>Los datos del estudiante <strong>$nombres_completos</strong> han sido recibidos correctamente.</p>";
    echo "<p>Se ha matriculado en el grado <strong>$grado</strong>.</p>";
    echo "<p><a href='index.html'>Volver al formulario</a></p>";
    
    // En un caso real, aquí guardarías los datos en una base de datos
    // y posiblemente enviarías un correo de confirmación
}
?>