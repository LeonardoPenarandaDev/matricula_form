<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Matrícula - EMUNAH</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container" id="formulario-matricula">
        <div class="header">
            <div class="logo-container">
                <img src="img/logo.png" alt="Logo del Colegio" class="logo" id="school-logo">
                <div class="school-info">
                    <h1 class="school-name" id="school-name">INSTITUCION EDUCATIVA EMUNAH</h1>
                    <p class="school-details">
                    Resolución de aprobación n. 002292 del 20 de marzo del 2025<br>
                     Aprobada Por secretaria de Educacion Departamental de Norte de Santander<br>
                    Dane: 354405000195<br>
                    CALLE 17N KDX153-1D-BARRIO TORCOROMA 313-333 6388</p>
                </div>
            </div>
        </div>
        
        <h2 class="form-title">HOJA DE MATRÍCULA</h2>
        
        <form id="matricula-form">
            <!-- Información básica -->
            <div class="form-section">
                <h3 class="section-title">Información Básica</h3>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="grado">GRADO</label>
                            <input type="text" id="grado" name="grado">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="sede">SEDE</label>
                            <input type="text" id="sede" name="sede">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Información del estudiante -->
            <div class="form-section">
                <h3 class="section-title">Información del Estudiante</h3>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label>TIPO DE IDENTIFICACIÓN</label>
                            <div class="form-row">
                                <div class="form-col-small">
                                    <div class="checkbox-group">
                                        <input type="radio" id="nuip" name="tipo_identificacion" value="NUIP">
                                        <label for="nuip">NUIP</label>
                                    </div>
                                </div>
                                <div class="form-col-small">
                                    <div class="checkbox-group">
                                        <input type="radio" id="TI" name="tipo_identificacion" value="TI">
                                        <label for="TI">TARJETA DE IDENTIDAD</label>
                                    </div>
                                </div>
                                <div class="form-col-small">
                                    <div class="checkbox-group">
                                        <input type="radio" id="cedula" name="tipo_identificacion" value="CÉDULA">
                                        <label for="cedula">CÉDULA</label>
                                    </div>
                                </div>
                                <div class="form-col-small">
                                    <div class="checkbox-group">
                                        <input type="radio" id="ppt" name="tipo_identificacion" value="PPT">
                                        <label for="ppt">PPT</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="numero_identificacion">Nº DE IDENTIFICACIÓN</label>
                            <input type="text" id="numero_identificacion" name="numero_identificacion">
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="nombres_completos">APELLIDOS Y NOMBRES COMPLETOS</label>
                    <input type="text" id="nombres_completos" name="nombres_completos">
                </div>
                
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="cual_limitacion">LIMITACIONES (ESPECIFICAR)</label>
                            <input type="text" id="cual_limitacion" name="cual_limitacion" placeholder="CUÁL">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="fecha_nacimiento">FECHA DE NACIMIENTO</label>
                            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label>GÉNERO</label>
                            <div class="form-row">
                                <div class="form-col-small">
                                    <div class="checkbox-group">
                                        <input type="radio" id="masculino" name="genero" value="M">
                                        <label for="masculino">M</label>
                                    </div>
                                </div>
                                <div class="form-col-small">
                                    <div class="checkbox-group">
                                        <input type="radio" id="femenino" name="genero" value="F">
                                        <label for="femenino">F</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="municipio_nacimiento">MUNICIPIO DE NACIMIENTO</label>
                            <input type="text" id="municipio_nacimiento" name="municipio_nacimiento">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="depto_nacimiento">DEPTO DE NACIMIENTO</label>
                            <input type="text" id="depto_nacimiento" name="depto_nacimiento">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Ubicación del estudiante -->
            <div class="form-section">
                <h3 class="section-title">Ubicación del Estudiante</h3>
                <div class="form-group">
                    <label for="direccion_residencia">DIRECCIÓN DE RESIDENCIA</label>
                    <input type="text" id="direccion_residencia" name="direccion_residencia">
                </div>
                
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="barrio">BARRIO</label>
                            <input type="text" id="barrio" name="barrio">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="localidad">CIUDAD</label>
                            <input type="text" id="localidad" name="localidad">
                        </div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="telefono">TELÉFONO</label>
                            <input type="tel" id="telefono" name="telefono">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="celular">CEL</label>
                            <input type="tel" id="celular" name="celular">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="estrato">ESTRATO</label>
                            <select id="estrato" name="estrato">
                                <option value="">Seleccionar</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                                <option value="6">6</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="nivel_sisben">NIVEL SISBEN</label>
                            <input type="text" id="nivel_sisben" name="nivel_sisben">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="puntaje_sisben">PUNTAJE</label>
                            <input type="text" id="puntaje_sisben" name="puntaje_sisben">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Historia académica -->
            <div class="form-section">
                <h3 class="section-title">Colegio o escuela del que proviene</h3>
                <table class="compact-table">
                    <thead>
                        <tr>
                            <th>AÑO QUE ESTUDIÓ</th>
                            <th>GRADO APROBADO</th>
                            <th>INSTITUCIÓN</th>
                            <th>PRIVADO O PUBLICO</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input type="text" name="historia_anio[]"></td>
                            <td><input type="text" name="historia_grado[]"></td>
                            <td><input type="text" name="historia_institucion[]"></td>
                            <td><input type="text" name="historia_tipo[]"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <!-- SECCIÓN DE PADRES OPTIMIZADA -->
            <div class="form-section parents-section">
                <h3 class="section-title">Información de los Padres y Acudientes</h3>
                
                <div class="parents-grid">
                    <!-- Padre -->
                    <div class="parent-card">
                        <div class="parent-header">PADRE</div>
                        <div class="form-group">
                            <input type="text" id="padre" name="padre" placeholder="Nombre completo">
                        </div>
                        <div class="parent-fields">
                            <div class="form-group">
                                <label for="cc_padre">C.C.</label>
                                <input type="text" id="cc_padre" name="cc_padre">
                            </div>
                            <div class="form-group">
                                <label for="tel_padre">TEL</label>
                                <input type="tel" id="tel_padre" name="tel_padre">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Madre -->
                    <div class="parent-card">
                        <div class="parent-header">MADRE</div>
                        <div class="form-group">
                            <input type="text" id="madre" name="madre" placeholder="Nombre completo">
                        </div>
                        <div class="parent-fields">
                            <div class="form-group">
                                <label for="cc_madre">C.C.</label>
                                <input type="text" id="cc_madre" name="cc_madre">
                            </div>
                            <div class="form-group">
                                <label for="tel_madre">TEL</label>
                                <input type="tel" id="tel_madre" name="tel_madre">
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Acudiente -->
                <div class="acudiente-card">
                    <div class="acudiente-header">ACUDIENTE</div>
                    <div class="form-group">
                        <input type="text" id="acudiente" name="acudiente" placeholder="Nombre completo">
                    </div>
                    <div class="parent-fields">
                        <div class="form-group">
                            <label for="cc_acudiente">C.C.</label>
                            <input type="text" id="cc_acudiente" name="cc_acudiente">
                        </div>
                        <div class="form-group">
                            <label for="tel_acudiente">TEL</label>
                            <input type="tel" id="tel_acudiente" name="tel_acudiente">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Información de salud -->
            <div class="form-section">
                <h3 class="section-title">Información de Salud</h3>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="eps">EPS</label>
                            <input type="text" id="eps" name="eps">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="ars">ARS</label>
                            <input type="text" id="ars" name="ars">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="ips">IPS</label>
                            <input type="text" id="ips" name="ips">
                        </div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="grupo_sanguineo">GRUPO SANGUINEO</label>
                            <select id="grupo_sanguineo" name="grupo_sanguineo">
                                <option value="">Seleccionar</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="AB">AB</option>
                                <option value="O">O</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="rh">RH</label>
                            <select id="rh" name="rh">
                                <option value="">Seleccionar</option>
                                <option value="+">+</option>
                                <option value="-">-</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Aceptación -->
            <div class="form-section">
                <div class="form-group">
                    <div class="checkbox-group">
                        <input type="checkbox" id="aceptacion" name="aceptacion">
                        <label for="aceptacion">ACEPTAMOS EL PROYECTO EDUCATIVO INSTITUCIONAL (PEI) Y CUMPLIR CON EL MANUAL DE CONVIVENCIA Y DEMÁS PLANES, PROGRAMAS, NORMAS Y DISPOSICIONES DE LA INSTITUCIÓN EDUCATIVA</label>
                    </div>
                </div>
            </div>
            
            <!-- Firmas -->
                     <div class="form-section">
            <table class="firmas-table">
                <tr>
                    <td class="firma-cell">
                        <div class="linea-firma"></div>
                        <div class="texto-firma">FIRMA DEL ALUMNO</div>
                    </td>
                    <td class="firma-cell">
                        <div class="linea-firma"></div>
                        <div class="texto-firma">FIRMA DEL PADRE O ACUDIENTE</div>
                    </td>
                    <td class="firma-cell">
                        <div class="linea-firma"></div>
                        <div class="texto-firma">FIRMA DEL RECTOR</div>
                    </td>
                    <td class="firma-cell">
                        <div class="linea-firma"></div>
                        <div class="texto-firma">FIRMA DEL SECRETARIO</div>
                    </td>
                </tr>
            </table>
        </div>

      </form>
        
        <div class="btn-container">
            <button type="button" class="btn btn-generate" id="generate-pdf">Generar PDF</button>
            <button type="button" class="btn btn-print" id="print-form">Imprimir Formulario</button>
        </div>
    </div>

    <script>
        // Generar PDF
        document.getElementById('generate-pdf').addEventListener('click', function() {
        const element = document.getElementById('formulario-matricula');
        const btn = this;
        
        btn.disabled = true;
        btn.textContent = 'Generando PDF...';
        
        const opt = {
            margin: 5,
            filename: 'formulario_matricula.pdf',
            image: { type: 'jpeg', quality: 1 },
            html2canvas: { 
                scale: 3, // Aumentar esto si el PDF se ve pixelado
                useCORS: true,
                logging: false,
                width: 1000, // Ancho fijo
                height: element.scrollHeight
            },
            jsPDF: { 
                unit: 'mm', 
                format: 'a4', 
                orientation: 'portrait'
            }
        };
        
        html2pdf().set(opt).from(element).save().finally(() => {
            btn.disabled = false;
            btn.textContent = 'Generar PDF';
        });
    });
        
        // Imprimir formulario
        document.getElementById('print-form').addEventListener('click', function() {
            window.print();
        });
    </script>
</body>
</html>