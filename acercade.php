<?php
$proyecto = "teu5-2";
$nombre   = "Rosales Alvarado Valdemar";
$control  = "23091031";
$foto     = "images/selfie.jpg";
?>
<!DOCTYPE html>
<html lang="es-mx">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Acerca de</title>
<link rel="stylesheet" href="css/estilos.css"/>
<link rel="stylesheet" href="css/menu.css"/>
<link rel="stylesheet" href="css/problemas.css"/>
<link href="https://fonts.googleapis.com/css?family=Rambla" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Comfortaa" rel="stylesheet">
</head>
<body>
<section class="wrapper">
  <header>
    <h1 class="logo"><a href="index.php">phpStem</a></h1>
    <nav>
      <ul>
        <li><a href="index.php">Inicio</a></li>
        <li><a href="acercade.php" class="current">Acerca de</a></li>
      </ul>
    </nav>
  </header>

  <section class="acercade">
    <h2>Acerca de</h2>
    <img src="<?= $foto ?>" alt="Selfie de <?= htmlspecialchars($nombre) ?>">
    <p><strong>Nombre del proyecto:</strong> <?= htmlspecialchars($proyecto) ?></p>
    <p><strong>Nombre del estudiante:</strong> <?= htmlspecialchars($nombre) ?></p>
    <p><strong>No. de control:</strong> <?= htmlspecialchars($control) ?></p>
  </section>

  <footer class="pie">
    Creative Commons versión 3.0 SciSoft 2025
  </footer>
</section>
</body>
</html>