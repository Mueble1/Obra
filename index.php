<?php 
// Procesar formulario via AJAX
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $campos = [
        'pregunta1' => 'Nombre del proyecto',
        'pregunta2' => 'Nombre del Instalador o Detallador',
        'pregunta3' => 'Puertas instaladas',
        'pregunta4' => 'Closet instalados',
        'pregunta5' => 'Enchapes instalados',
        'pregunta6' => 'Muebles de baños',
        'pregunta7' => 'Cielos instalados',
        'pregunta8' => 'Muebles en nichos',
        'pregunta9' => 'Zócalos instalados',
        'pregunta10' => 'Vestieres',
        'pregunta11' => 'Cocinas Instaladas',
        'pregunta12' => 'Reprocesos en obras',
        'fecha' => 'Fecha',
        'pregunta13' => 'OBSERVACIÓN',
    ];

    foreach(array_keys($campos) as $campo) {
        if(!isset($_POST[$campo])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Por favor responde todas las preguntas antes de enviar.']);
            exit;
        }
    }

    $datos = [];
    foreach(array_keys($campos) as $campo) {
        $datos[] = htmlspecialchars($_POST[$campo]);
    }

    $archivo = 'respuestas_form.csv';
    $encabezados = array_values($campos);
    $archivoValido = true;

    if (!file_exists($archivo) || filesize($archivo) === 0) {
        $archivoValido = false;
    } else {
        $handle = fopen($archivo, 'r');
        if ($handle !== false) {
            $primerFila = fgetcsv($handle);
            fclose($handle);
            if ($primerFila !== $encabezados) {
                $contenidoExistente = file_get_contents($archivo);
                if ($primerFila === ['Valoracion', 'Motivo', 'Area']) {
                    $lineas = explode("\n", $contenidoExistente);
                    array_shift($lineas);
                    $contenidoExistente = implode("\n", $lineas);
                    if ($contenidoExistente !== '' && substr($contenidoExistente, -1) !== "\n") {
                        $contenidoExistente .= "\n";
                    }
                }
                $fpRewrite = fopen($archivo, 'w');
                fputcsv($fpRewrite, $encabezados);
                if ($contenidoExistente !== false) {
                    fwrite($fpRewrite, $contenidoExistente);
                }
                fclose($fpRewrite);
                $archivoValido = true;
            }
        } else {
            $archivoValido = false;
        }
    }

    $fp = fopen($archivo, 'a');
    if (!$archivoValido) {
        fputcsv($fp, $encabezados);
    }
    fputcsv($fp, $datos);
    fclose($fp);

    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'message' => '¡Encuesta enviada correctamente!']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INFORMES DE AVANCES DE OBRAS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="shortcut icon" href="./favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="./vacantes_landing.css">
    <style>
        .survey-container {
            max-width: 700px;
            margin: 3rem auto;
            padding: 2rem;
        }

        .survey-card {
            background: var(--white);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 6px 24px var(--shadow-light);
            border: 2px solid var(--primary-red);
        }

        .survey-card h2 {
            color: var(--wine-red);
            margin-bottom: 0.5rem;
            font-size: 1.8rem;
        }

        .survey-card > p {
            color: var(--gray-600);
            margin-bottom: 2rem;
            font-size: 0.95rem;
        }

        .survey-question {
            margin-bottom: 2.5rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .survey-question:last-of-type {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .survey-question label {
            display: block;
            color: var(--gray-800);
            font-weight: 600;
            margin-bottom: 1rem;
            font-size: 1.05rem;
        }

        .rating-group {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .rating-btn {
            width: 45px;
            height: 45px;
            border: 2px solid var(--gray-300);
            background: var(--white);
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1rem;
            color: var(--gray-600);
            transition: all 0.3s ease;
        }

        .rating-btn:hover {
            border-color: var(--primary-red);
            background: rgba(220, 38, 38, 0.05);
            transform: scale(1.05);
        }

        .rating-btn.selected {
            background: linear-gradient(135deg, var(--primary-red) 0%, var(--wine-red) 100%);
            color: var(--white);
            border-color: var(--wine-red);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        }

        .rating-labels {
            display: flex;
            justify-content: space-between;
            margin-top: 0.5rem;
            font-size: 0.75rem;
            color: var(--gray-400);
        }

        .survey-submit {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .survey-btn {
            flex: 1;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .submit-btn {
            background: linear-gradient(135deg, var(--primary-red) 0%, var(--wine-red) 100%);
            color: var(--white);
            box-shadow: 0 4px 15px rgba(128, 38, 41, 0.3);
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(128, 38, 41, 0.4);
        }

        .cancel-btn {
            background: var(--gray-200);
            color: var(--gray-700);
        }

        .cancel-btn:hover {
            background: var(--gray-300);
        }

        .success-message {
            display: none;
            padding: 1rem;
            background: #d1fae5;
            color: #065f46;
            border-radius: 8px;
            margin-top: 1rem;
            text-align: center;
            font-weight: 600;
        }

        .text-input, .select-input {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid var(--gray-300);
            border-radius: 8px;
            font-family: inherit;
            font-size: 0.95rem;
            color: var(--gray-800);
            transition: all 0.3s ease;
        }

        .text-input:focus, .select-input:focus {
            outline: none;
            border-color: var(--primary-red);
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
        }

        .text-input::placeholder {
            color: var(--gray-400);
        }

        .text-input {
            min-height: 120px;
            resize: vertical;
        }
    </style>
</head>
<body>
    <header class="main-header">
        <nav class="navbar">
            <div class="logo">
                <img src="./logo-muebleideas.png" alt="Muebleideas Logo">
            </div>
         
        </nav>
    </header>

    <div class="hero-section">
        <div class="hero-content">
            <h1>INFORMES DE AVANCES DE OBRAS</h1>
                
                <br>
            <p>Al finalizar la jornada de trabajo el instalador líder deberá reportar el avance de las actividades asignadas en las obras</p>
        </div>
    </div>

    <div class="survey-container">
        <div class="survey-card">
            <h2><i class="fas fa-clipboard-list" style="color: var(--primary-red); margin-right: 0.5rem;"></i>Avances</h2>
           

            <form id="surveyForm">
                <!-- Preguntas del formulario -->
                <div class="survey-question">
                    <label for="pregunta1">
                        <i class="fas fa-clipboard" style="color: var(--primary-red);"></i> Nombre del proyecto *
                    </label>
                    <input class="select-input" type="text" id="pregunta1" name="pregunta1" placeholder="Escribe el nombre del proyecto">
                </div>
                <div class="survey-question">
                    <label for="pregunta2">
                        <i class="fas fa-user-tie" style="color: var(--primary-red);"></i> Nombre del Instalador o Detallador *
                    </label>
                    <input class="select-input" type="text" id="pregunta2" name="pregunta2" placeholder="Escribe el nombre del instalador o detallador">
                </div>
                <div class="survey-question">
                    <label for="pregunta3">
                        <i class="fas fa-door-open" style="color: var(--primary-red);"></i> Puertas instaladas *
                    </label>
                    <input class="select-input" type="text" id="pregunta3" name="pregunta3" placeholder="Escribe la cantidad o descripción">
                </div>
                <div class="survey-question">
                    <label for="pregunta4">
                        <i class="fas fa-boxes-stacked" style="color: var(--primary-red);"></i> Closet instalados *
                    </label>
                    <input class="select-input" type="text" id="pregunta4" name="pregunta4" placeholder="Escribe la cantidad o descripción">
                </div>
                <div class="survey-question">
                    <label for="pregunta5">
                        <i class="fas fa-shower" style="color: var(--primary-red);"></i> Enchapes instalados *
                    </label>
                    <input class="select-input" type="text" id="pregunta5" name="pregunta5" placeholder="Escribe la cantidad o descripción">
                </div>
                <div class="survey-question">
                    <label for="pregunta6">
                        <i class="fas fa-bath" style="color: var(--primary-red);"></i> Muebles de baños *
                    </label>
                    <input class="select-input" type="text" id="pregunta6" name="pregunta6" placeholder="Escribe la cantidad o descripción">
                </div>
                <div class="survey-question">
                    <label for="pregunta7">
                        <i class="fas fa-cloud" style="color: var(--primary-red);"></i> Cielos instalados *
                    </label>
                    <input class="select-input" type="text" id="pregunta7" name="pregunta7" placeholder="Escribe la cantidad o descripción">
                </div>
                <div class="survey-question">
                    <label for="pregunta8">
                        <i class="fas fa-cubes" style="color: var(--primary-red);"></i> Muebles en nichos *
                    </label>
                    <input class="select-input" type="text" id="pregunta8" name="pregunta8" placeholder="Escribe la cantidad o descripción">
                </div>
                <div class="survey-question">
                    <label for="pregunta9">
                        <i class="fas fa-border-all" style="color: var(--primary-red);"></i> Zócalos instalados *
                    </label>
                    <input class="select-input" type="text" id="pregunta9" name="pregunta9" placeholder="Escribe la cantidad o descripción">
                </div>
                <div class="survey-question">
                    <label for="pregunta10">
                        <i class="fas fa-warehouse" style="color: var(--primary-red);"></i> Vestieres *
                    </label>
                    <input class="select-input" type="text" id="pregunta10" name="pregunta10" placeholder="Escribe la cantidad o descripción">
                </div>
                <div class="survey-question">
                    <label for="pregunta11">
                        <i class="fas fa-utensils" style="color: var(--primary-red);"></i> Cocinas Instaladas *
                    </label>
                    <input class="select-input" type="text" id="pregunta11" name="pregunta11" placeholder="Escribe la cantidad o descripción">
                </div>
                <div class="survey-question">
                    <label for="pregunta12">
                        <i class="fas fa-tools" style="color: var(--primary-red);"></i> Reprocesos en obras *
                    </label>
                    <input class="select-input" type="text" id="pregunta12" name="pregunta12" placeholder="Escribe la cantidad o descripción">
                </div>
                <div class="survey-question">
                    <label for="fecha">
                        <i class="fas fa-calendar-alt" style="color: var(--primary-red);"></i> Fecha *
                    </label>
                    <input class="select-input" type="date" id="fecha" name="fecha">
                </div>
                <div class="survey-question">
                    <label for="pregunta13">
                        <i class="fas fa-pen-fancy" style="color: var(--primary-red);"></i> OBSERVACIÓN *
                    </label>
                    <textarea 
                        class="text-input"
                        id="pregunta13" 
                        name="pregunta13" 
                        placeholder="Escribe tu observación aquí..."></textarea>
                </div>

                <div class="survey-submit">
                    <button type="submit" class="survey-btn submit-btn">
                        <i class="fas fa-paper-plane"></i> Enviar Respuestas
                    </button>
                    <button type="reset" class="survey-btn cancel-btn">
                        <i class="fas fa-redo"></i> Limpiar
                    </button>
                </div>

                <div class="success-message" id="successMessage">
                    <i class="fas fa-check-circle"></i> ¡Gracias por tu respuesta! Tu encuesta ha sido enviada correctamente.
                </div>
            </form>
        </div>
    </div>

    <footer class="main-footer">
        <div class="footer-content">
            <div class="footer-section">
                <img src="./logo-muebleideas.png" alt="Muebleideas Logo" class="footer-logo">
                <p>Creando oportunidades y diseñando futuros profesionales en el mundo del mobiliario.</p>
            </div>
            <div class="footer-section">
                <h3>Contacto</h3>
                <p><i class="fas fa-envelope"></i> recursoshumanos@muebleideas.com</p>
                <p><i class="fas fa-phone"></i> (311) 763 2969</p>
                <p><i class="fas fa-map-marker-alt"></i> Medellín, Colombia</p>
            </div>
            <div class="footer-section">
                <h3>Síguenos</h3>
                <div class="social-links">
                    <a href="https://www.instagram.com/muebleideas_/" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Muebleideas. Todos los derechos reservados.</p>
        </div>
    </footer>

    <script>
        // Rating system functionality
        document.querySelectorAll('.rating-group').forEach(group => {
            group.addEventListener('click', function(e) {
                if (e.target.classList.contains('rating-btn')) {
                    // Remove selected class from all buttons in this group
                    this.querySelectorAll('.rating-btn').forEach(btn => {
                        btn.classList.remove('selected');
                    });
                    
                    // Add selected class to clicked button
                    e.target.classList.add('selected');
                    
                    // Store value in hidden input
                     const value = e.target.dataset.value;

                    document.getElementById('pregunta1-value').value = value;
                }
            });
        });

        // Form submission
        document.getElementById('surveyForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Check if all visible questions are answered
            let allAnswered = true;
            const hiddenInputs = this.querySelectorAll('input[type="hidden"]');
            const textInputs = this.querySelectorAll('.text-input:not([style*="display: none"])');
            const selectInputs = this.querySelectorAll('.select-input:not([style*="display: none"])');
            
            // Check rating questions
            hiddenInputs.forEach(input => {
                if (!input.value) {
                    allAnswered = false;
                }
            });
            
            // Check text inputs
            textInputs.forEach(input => {
                if (!input.value.trim()) {
                    allAnswered = false;
                }
            });
            
            // Check select inputs
            selectInputs.forEach(input => {
                if (!input.value) {
                    allAnswered = false;
                }
            });
            
            if (!allAnswered) {
                alert('Por favor responde todas las preguntas antes de enviar.');
                return;
            }

            // Enviar datos via AJAX
            const formData = new FormData(this);
            const submitBtn = this.querySelector('.submit-btn');
            const originalHTML = submitBtn.innerHTML;
            
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enviando...';
            submitBtn.disabled = true;

            fetch(window.location.href, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    // Show success message
                    const successMsg = document.getElementById('successMessage');
                    submitBtn.innerHTML = '<i class="fas fa-check"></i> ¡Enviado!';
                    submitBtn.style.background = 'linear-gradient(135deg, #10b981 25%, #059669 100%)';
                    successMsg.style.display = 'block';
                    
                    // Reset form after 3 seconds
                    setTimeout(() => {
                        submitBtn.innerHTML = originalHTML;
                        submitBtn.style.background = 'linear-gradient(135deg, var(--primary-red) 0%, var(--wine-red) 100%)';
                        submitBtn.disabled = false;
                        this.reset();
                        successMsg.style.display = 'none';
                        
                        // Remove selected class from all buttons
                        document.querySelectorAll('.rating-btn.selected').forEach(btn => {
                            btn.classList.remove('selected');
                        });

                        // Redirigir a agr_form.php
                        window.location.href = 'agr_form.php';
                    }, 1000);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Hubo un error al enviar la encuesta. Por favor intenta nuevamente.');
                submitBtn.innerHTML = originalHTML;
                submitBtn.style.background = 'linear-gradient(135deg, var(--primary-red) 0%, var(--wine-red) 100%)';
                submitBtn.disabled = false;
            });
        });
    </script>
</body>
</html>