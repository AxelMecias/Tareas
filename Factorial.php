<html>
<head>
<meta charset="utf-8">
<title>Ejercicio 3 - Factorial</title>
</head>
<body>

<h2>Calcular factorial</h2>

<form method="get">
  Ingrese n: <input type="number" name="n" min="0">
  <input type="submit" value="Calcular factorial">
</form>

<?php
if (isset($_GET["n"])) {
  $n = (int) $_GET["n"];
  if ($n == 0) {
    $fact = 1;
  } else {
    $fact = 1;
    $i = 1;
    do {
      $fact *= $i;
      $i++;
    } while ($i <= $n);
  }
  echo "<p>El factorial de $n es $fact.</p>";
}
?>

</body>
</html>
