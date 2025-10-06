<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prácticas de POO - Laboratorio</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Prácticas de Programación Orientada a Objetos</h1>
            <p>Ing. Irina Fong</p>
        </header>

        <main>
            <!-- Sección de Figuras Geométricas -->
            <section class="section" id="seccionFiguras">
                <h2>Figuras Geométricas</h2>
                
                <!-- Formulario para ingresar medidas -->
                <div class="figures-form-container">
                    <form method="POST" class="figures-form" id="formFiguras">
                        <div class="form-row">
                            <!-- Rectángulo -->
                            <div class="figure-input-group">
                                <h3>🔷 Rectángulo</h3>
                                <div class="input-group">
                                    <label>Largo:</label>
                                    <input type="number" name="rect_largo" step="0.1" min="0.1" 
                                           value="<?php echo $_POST['rect_largo'] ?? '5'; ?>" required>
                                </div>
                                <div class="input-group">
                                    <label>Ancho:</label>
                                    <input type="number" name="rect_ancho" step="0.1" min="0.1" 
                                           value="<?php echo $_POST['rect_ancho'] ?? '3'; ?>" required>
                                </div>
                            </div>

                            <!-- Triángulo -->
                            <div class="figure-input-group">
                                <h3>🔺 Triángulo</h3>
                                <div class="input-group">
                                    <label>Base:</label>
                                    <input type="number" name="tri_base" step="0.1" min="0.1" 
                                           value="<?php echo $_POST['tri_base'] ?? '4'; ?>" required>
                                </div>
                                <div class="input-group">
                                    <label>Altura:</label>
                                    <input type="number" name="tri_altura" step="0.1" min="0.1" 
                                           value="<?php echo $_POST['tri_altura'] ?? '6'; ?>" required>
                                </div>
                            </div>

                            <!-- Círculo -->
                            <div class="figure-input-group">
                                <h3>⭕ Círculo</h3>
                                <div class="input-group">
                                    <label>Radio:</label>
                                    <input type="number" name="cir_radio" step="0.1" min="0.1" 
                                           value="<?php echo $_POST['cir_radio'] ?? '3'; ?>" required>
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" name="calcular" class="btn btn-calculate">Calcular Figuras</button>
                    </form>
                </div>

                <!-- Resultados de las figuras -->
                <div class="figures-container">
                    <?php
                    // Incluir las clases de figuras geométricas
                    require_once 'classes/Figura.php';
                    require_once 'classes/Rectangulo.php';
                    require_once 'classes/Triangulo.php';
                    require_once 'classes/Circulo.php';

                    // Procesar el formulario de figuras
                    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calcular'])) {
                        // Obtener valores del formulario con valores por defecto
                        $rect_largo = $_POST['rect_largo'] ?? 5;
                        $rect_ancho = $_POST['rect_ancho'] ?? 3;
                        $tri_base = $_POST['tri_base'] ?? 4;
                        $tri_altura = $_POST['tri_altura'] ?? 6;
                        $cir_radio = $_POST['cir_radio'] ?? 3;

                        // Crear instancias de las figuras con las medidas ingresadas
                        $rectangulo = new Rectangulo($rect_largo, $rect_ancho);
                        $triangulo = new Triangulo($tri_base, $tri_altura);
                        $circulo = new Circulo($cir_radio);

                        // Mostrar información de las figuras
                        echo $rectangulo->mostrarInformacion();
                        echo $triangulo->mostrarInformacion();
                        echo $circulo->mostrarInformacion();
                    } else {
                        // Valores por defecto al cargar la página
                        $rectangulo = new Rectangulo(5, 3);
                        $triangulo = new Triangulo(4, 6);
                        $circulo = new Circulo(3);

                        echo $rectangulo->mostrarInformacion();
                        echo $triangulo->mostrarInformacion();
                        echo $circulo->mostrarInformacion();
                    }
                    ?>
                </div>
            </section>

            <!-- Sección de Saludos por Idioma -->
            <section class="section" id="seccionSaludos">
                <h2>Sistema de Saludos</h2>
                <div class="greeting-container">
                    <?php
                    // Incluir las clases de saludos
                    require_once 'classes/Saludo.php';
                    require_once 'classes/SaludoEspanol.php';
                    require_once 'classes/SaludoIngles.php';

                    // Procesar el formulario de saludos
                    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['saludar'])) {
                        $idioma = $_POST['idioma'];
                        $nombre = $_POST['nombre'] ?? 'Usuario';
                        
                        if ($idioma === 'espanol') {
                            $saludo = new SaludoEspanol();
                        } else {
                            $saludo = new SaludoIngles();
                        }
                        
                        echo '<div class="resultado-saludo">';
                        echo $saludo->saludar($nombre);
                        echo '</div>';
                    }
                    ?>

                    <form method="POST" class="greeting-form" id="formSaludos">
                        <div class="form-group">
                            <label for="nombre">Nombre:</label>
                            <input type="text" id="nombre" name="nombre" placeholder="Ingresa tu nombre" value="Usuario">
                        </div>
                        
                        <div class="form-group">
                            <label>Idioma:</label>
                            <div class="radio-group">
                                <label>
                                    <input type="radio" name="idioma" value="espanol" checked>
                                    Español
                                </label>
                                <label>
                                    <input type="radio" name="idioma" value="ingles">
                                    English
                                </label>
                            </div>
                        </div>
                        
                        <button type="submit" name="saludar" class="btn">Obtener Saludo</button>
                    </form>
                </div>
            </section>
        </main>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> - Laboratorio de POO</p>
        </footer>
    </div>

    <!-- Script para mantener el scroll -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Configurar formulario de figuras
        const formFiguras = document.getElementById('formFiguras');
        if (formFiguras) {
            formFiguras.addEventListener('submit', function() {
                localStorage.setItem('scrollPosition', window.pageYOffset);
                localStorage.setItem('activeForm', 'figuras');
            });
        }

        // Configurar formulario de saludos
        const formSaludos = document.getElementById('formSaludos');
        if (formSaludos) {
            formSaludos.addEventListener('submit', function() {
                localStorage.setItem('scrollPosition', window.pageYOffset);
                localStorage.setItem('activeForm', 'saludos');
            });
        }

        // Restaurar scroll después de cargar
        const savedPosition = localStorage.getItem('scrollPosition');
        const activeForm = localStorage.getItem('activeForm');
        
        if (savedPosition) {
            // Pequeño delay para asegurar que el DOM esté completamente cargado
            setTimeout(function() {
                window.scrollTo(0, parseInt(savedPosition));
                
                // Enfocar en la sección activa si es necesario
                if (activeForm === 'saludos') {
                    const seccionSaludos = document.getElementById('seccionSaludos');
                    if (seccionSaludos) {
                        seccionSaludos.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }
                
                // Limpiar el almacenamiento
                localStorage.removeItem('scrollPosition');
                localStorage.removeItem('activeForm');
            }, 100);
        }

        // Smooth scroll para anclas internas
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    });
    </script>
</body>
</html>