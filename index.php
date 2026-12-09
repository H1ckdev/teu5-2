<?php
function calcula_volumen($radio) {
    return (4/3) * M_PI * $radio ** 3;
}
function calcula_densidad($masa, $radio) {
    return $masa / calcula_volumen($radio);
}

$masa  = 5.97E24;   // kg
$radio = 6378e3;    // m (6 378 km)

// a) datos originales
$volA = calcula_volumen($radio);
$dA   = calcula_densidad($masa, $radio);

// b) el radio se reduce a una tercera parte y la masa no cambia
$volB = calcula_volumen($radio / 3);
$dB   = calcula_densidad($masa, $radio / 3);

// c) el radio y la masa se reducen a una tercera parte
$dC   = calcula_densidad($masa / 3, $radio / 3);
?>
<!DOCTYPE html>
<html lang="es-mx">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>IntroPhp7 Grupo X__</title>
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
        <li><a href="index.php" class="current">Inicio</a></li>
        <li><a href="acercade.php">Acerca de</a></li>
      </ul>
    </nav>
  </header>

  <section id="contenedor">
    <section class="problema">
      <h2>Problema: Calcular la densidad de la Tierra</h2>
      <p>Descripción:</p>
      <p>El radio de la Tierra es 6 378 km y su masa es 5.97E24 kg. <br>
      a) ¿Cuál es la densidad promedio de la Tierra?<br>
      b) Si el radio de la Tierra se redujera a una tercera parte y su masa no cambiara, ¿cuál sería su densidad?<br>
      c) Si el radio de la Tierra y su masa se redujeran a una tercera parte, ¿su densidad sería la misma? ¿Por qué?</p>
    </section>

    <section class="formulas">
      <h2>Fórmulas</h2>
      Densidad = Masa / Volumen<br>
      Volumen = (4/3) &middot; &pi; &middot; r&sup3;
    </section>

    <section class="datos">
      <h2>Datos:</h2>
      m = 5.97E24 kg <br>
      r = 6378 km = 6 378 000 m
    </section>

    <section class="calculos">
      <h2>Solución</h2>
      <p>a) Volumen = (4/3) &middot; &pi; &middot; (6 378 000)&sup3; = <?= sprintf('%.4e', $volA) ?> m&sup3;<br>
      Densidad = 5.97E24 / <?= sprintf('%.4e', $volA) ?> = <?= number_format($dA, 2) ?> kg/m&sup3;</p>
      <p>b) Radio = 6 378 000 / 3 = <?= number_format($radio / 3, 0) ?> m<br>
      Volumen = <?= sprintf('%.4e', $volB) ?> m&sup3;<br>
      Densidad = 5.97E24 / <?= sprintf('%.4e', $volB) ?> = <?= number_format($dB, 2) ?> kg/m&sup3;</p>
      <p>c) Masa = 5.97E24 / 3 = <?= sprintf('%.2e', $masa / 3) ?> kg<br>
      Densidad = <?= sprintf('%.2e', $masa / 3) ?> / <?= sprintf('%.4e', $volB) ?> = <?= number_format($dC, 2) ?> kg/m&sup3;</p>
    </section>

    <section class="resultado">
      <h2>Resultado:</h2>
      <?php
      print "<h3>a) densidad = " . number_format($dA, 2) . " kg/m<sup>3</sup></h3>";
      print "<h3>b) densidad = " . number_format($dB, 2) . " kg/m<sup>3</sup> (" . round($dB / $dA) . " veces mayor)</h3>";
      print "<h3>c) densidad = " . number_format($dC, 2) . " kg/m<sup>3</sup> (" . round($dC / $dA) . " veces mayor)</h3>";
      ?>
      <p>En el inciso c la densidad <strong>no es la misma</strong>: el volumen depende del radio al cubo,
      así que al reducir el radio a la tercera parte el volumen se reduce 27 veces, mientras que la masa
      solo se reduce 3 veces. Por eso la densidad aumenta 27 / 3 = 9 veces.</p>
    </section>
  </section>

  <footer class="pie">
    Creative Commons versión 3.0 SciSoft 2025
  </footer>
</section>
</body>
</html>