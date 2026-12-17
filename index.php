<?php
ini_set('error_reporting', E_ALL);
error_reporting(E_ALL);

$SERVER['DOCUMENT_ROOT'] = dirname(__FILE__);

scandir($SERVER['DOCUMENT_ROOT']);

$recursos = [
        "PHP" => [
                "year" => 1995,
                "descripcion" => "Desarrollo web en el servidor",
                "imagen" => "img/php.svg",
                "web" => "https://www.php.net"
        ],
        "Java" => [
                "year" => 1995,
                "descripcion" => "Aplicaciones multiplataforma",
                "imagen" => "img/java.svg",
                "web" => "https://www.java.com"
        ],
        "Python" => [
                "year" => 1991,
                "descripcion" => "Inteligencia artificial y automatización",
                "imagen" => "img/python.svg",
                "web" => "https://www.python.org"
        ],
        "JavaScript" => [
                "year" => 1995,
                "descripcion" => "Aplicaciones web interactivas",
                "imagen" => "img/javascript.svg",
                "web" => "https://developer.mozilla.org/es/docs/Web/JavaScript"
        ],
        "C" => [
                "year" => 1972,
                "descripcion" => "Programación de sistemas",
                "imagen" => "img/c.svg",
                "web" => "https://www.open-std.org/jtc1/sc22/wg14/"
        ],
        "Kotlin" => [
                "year" => 2011,
                "descripcion" => "Aplicaciones Android y multiplataforma",
                "imagen" => "img/kotlin.svg",
                "web" => "https://kotlinlang.org"
        ]
];


    $tarjetaRecurso.=<<<HTML
    <div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">

                    <div class="display-4"><img src="$imagen" alt=""></div>

                    <h5 class="card-title">$nombreRecurso</h5>

                    <p class="card-text text-secondary">
                        $tipoRecurso
                    </p>

                </div>
            </div>
        </div>
HTML;

?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Explorador de ficheros</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<!-- Presentación de resultados (Output) -->

<div class="container mt-4">

    <h1>Explorador de ficheros</h1>

    <p>Directorio: /var/www/html</p>

    <div class="row g-3">

        <div class="col-6">
            <div class="card border-warning text-center">
                <div class="card-body">
                    <h2>33</h2>
                    <p>Directorios</p>
                </div>
            </div>
        </div>

        <div class="col-6">
            <div class="card border-primary text-center">
                <div class="card-body">
                    <h2>6</h2>
                    <p>Ficheros</p>
                </div>
            </div>
        </div>

    </div>

    <hr>

    <div class="row g-3">

        <div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">

                    <div class="display-4">📁</div>

                    <h5 class="card-title">000_Presentacion</h5>

                    <p class="card-text text-secondary">
                        Directorio
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">

                    <div class="display-4">📁</div>

                    <h5 class="card-title">01_Presentacion</h5>

                    <p class="card-text text-secondary">
                        Directorio
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">

                    <div class="display-4">📁</div>

                    <h5 class="card-title">01_contenidos</h5>

                    <p class="card-text text-secondary">
                        Directorio
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">

                    <div class="display-4">📁</div>

                    <h5 class="card-title">02_Web</h5>

                    <p class="card-text text-secondary">
                        Directorio
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">

                    <div class="display-4">📁</div>

                    <h5 class="card-title">02_Web_old</h5>

                    <p class="card-text text-secondary">
                        Directorio
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">

                    <div class="display-4">📁</div>

                    <h5 class="card-title">03_Programacion</h5>

                    <p class="card-text text-secondary">
                        Directorio
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">

                    <div class="display-4">📁</div>

                    <h5 class="card-title">03_Programación</h5>

                    <p class="card-text text-secondary">
                        Directorio
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">

                    <div class="display-4">📁</div>

                    <h5 class="card-title">04_Scratch</h5>

                    <p class="card-text text-secondary">
                        Directorio
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">

                    <div class="display-4">📁</div>

                    <h5 class="card-title">04_entornos_herramientas</h5>

                    <p class="card-text text-secondary">
                        Directorio
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">

                    <div class="display-4">📁</div>

                    <h5 class="card-title">04_php</h5>

                    <p class="card-text text-secondary">
                        Directorio
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">

                    <div class="display-4">📁</div>

                    <h5 class="card-title">05_PHP</h5>

                    <p class="card-text text-secondary">
                        Directorio
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">

                    <div class="display-4">📁</div>

                    <h5 class="card-title">06_Laravel</h5>

                    <p class="card-text text-secondary">
                        Directorio
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-primary">
                <div class="card-body text-center">

                    <div class="display-4">📄</div>

                    <h5 class="card-title">404.html</h5>

                    <p class="card-text text-secondary">
                        Fichero
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">

                    <div class="display-4">📁</div>

                    <h5 class="card-title">En_Desarrollo</h5>

                    <p class="card-text text-secondary">
                        Directorio
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">

                    <div class="display-4">📁</div>

                    <h5 class="card-title">arquitectura</h5>

                    <p class="card-text text-secondary">
                        Directorio
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">

                    <div class="display-4">📁</div>

                    <h5 class="card-title">arquitectura-web</h5>

                    <p class="card-text text-secondary">
                        Directorio
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">

                    <div class="display-4">📁</div>

                    <h5 class="card-title">assets</h5>

                    <p class="card-text text-secondary">
                        Directorio
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-primary">
                <div class="card-body text-center">

                    <div class="display-4">📄</div>

                    <h5 class="card-title">construccion.html</h5>

                    <p class="card-text text-secondary">
                        Fichero
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">

                    <div class="display-4">📁</div>

                    <h5 class="card-title">contenido</h5>

                    <p class="card-text text-secondary">
                        Directorio
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">

                    <div class="display-4">📁</div>

                    <h5 class="card-title">daws_css</h5>

                    <p class="card-text text-secondary">
                        Directorio
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">

                    <div class="display-4">📁</div>

                    <h5 class="card-title">docker</h5>

                    <p class="card-text text-secondary">
                        Directorio
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">

                    <div class="display-4">📁</div>

                    <h5 class="card-title">documentos</h5>

                    <p class="card-text text-secondary">
                        Directorio
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">

                    <div class="display-4">📁</div>

                    <h5 class="card-title">ejercicios</h5>

                    <p class="card-text text-secondary">
                        Directorio
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">

                    <div class="display-4">📁</div>

                    <h5 class="card-title">ejercicios-php</h5>

                    <p class="card-text text-secondary">
                        Directorio
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">

                    <div class="display-4">📁</div>

                    <h5 class="card-title">entornos</h5>

                    <p class="card-text text-secondary">
                        Directorio
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">

                    <div class="display-4">📁</div>

                    <h5 class="card-title">entornos-herramientas</h5>

                    <p class="card-text text-secondary">
                        Directorio
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">

                    <div class="display-4">📁</div>

                    <h5 class="card-title">fundamentos-web</h5>

                    <p class="card-text text-secondary">
                        Directorio
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-primary">
                <div class="card-body text-center">

                    <div class="display-4">📄</div>

                    <h5 class="card-title">hashmap.json</h5>

                    <p class="card-text text-secondary">
                        Fichero
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">

                    <div class="display-4">📁</div>

                    <h5 class="card-title">herramientas</h5>

                    <p class="card-text text-secondary">
                        Directorio
                    </p>

                </div>
            </div>
        </div><div class="col-4">
            <div class="card h-100 border-primary">
                <div class="card-body text-center">

                    <div class="display-4">📄</div>

                    <h5 class="card-title">horario_curso_2026_2027.pdf</h5>

                    <p class="card-text text-secondary">
                        Fichero
                    </p>

                </div>
            </div>
        </div>

        <div class="col-4">
            <div class="card h-100 border-primary">
                <div class="card-body text-center">
                    <div class="display-4">📄</div>
                    <h5 class="card-title">index.html</h5>
                    <p class="card-text text-secondary">
                        Fichero
                    </p>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">
                    <div class="display-4">📁</div>
                    <h5 class="card-title">php</h5>
                    <p class="card-text text-secondary">
                        Directorio
                    </p>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">
                    <div class="display-4">📁</div>
                    <h5 class="card-title">php_</h5>
                    <p class="card-text text-secondary">
                        Directorio
                    </p>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">
                    <div class="display-4">📁</div>
                    <h5 class="card-title">php_old</h5>
                    <p class="card-text text-secondary">
                        Directorio
                    </p>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">
                    <div class="display-4">📁</div>
                    <h5 class="card-title">practicas</h5>
                    <p class="card-text text-secondary">
                        Directorio
                    </p>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">
                    <div class="display-4">📁</div>
                    <h5 class="card-title">presentacion</h5>
                    <p class="card-text text-secondary">
                        Directorio
                    </p>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">
                    <div class="display-4">📁</div>
                    <h5 class="card-title">scratch</h5>
                    <p class="card-text text-secondary">
                        Directorio
                    </p>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card h-100 border-primary">
                <div class="card-body text-center">
                    <div class="display-4">📄</div>
                    <h5 class="card-title">vp-icons.css</h5>
                    <p class="card-text text-secondary">
                        Fichero
                    </p>
                </div>
            </div>
        </div>
    </div>

</div>

</body>
</html>