<html>
<head>
<meta charset="utf-8">
<title>Ejercio 1 - Enfermedades</title>
</head>
<body>

<h2>Buscar enfermedad y mostrar recomendación</h2>

<form method="get">
  Ingrese enfermedad: <input type="text" name="enf">
  <input type="submit" value="Buscar">
</form>

<?php
$enfermedad = [
  ["gripe", "evitar el frio directo", 2],
  ["dolor de barriga", "evitar lacteos y comida que produzca gases",1],
  ["irritación de la piel", "evitar cremas y quimicos con ph alto que afecte la piel",3],
  ["fiebre", "descanso",4]
];

if (isset($_GET["enf"])) {
  $buscar = strtolower(trim($_GET["enf"]));
  $encontrado = false;
  foreach ($enfermedad as $e) {
    if ($buscar == strtolower($e[0])) {
      echo "<p><b>Enfermedad:</b> $e[0]</p>";
      echo "<p><b>Recomendación médica:</b> $e[1]</p>";
      echo "<p><b>Días de descanso:</b> $e[2]</p>";
      $encontrado = true;
      break;
    }
  }
  if (!$encontrado) {
    echo "<p>La enfermedad no se encuentra registrada.</p>";
  }
}
?>

</body>
</html>

