<html>
<head>
<meta charset="utf-8">
<title>Ejercicio  4 - Número mayor</title>
</head>
<body>

<h2>Mostrar el mayor número</h2>

<form method="get">
  Ingrese números separados por coma: <input type="text" name="nums">
  <input type="submit" value="Buscar mayor">
</form>

<?php
if (isset($_GET["nums"])) {
  $cadena = $_GET["nums"];
  $partes = explode(",", $cadena);
  $i = 0;
  $mayor = (int) $partes[0];
  do {
    $num = (int) trim($partes[$i]);
    if ($num > $mayor) {
      $mayor = $num;
    }
    $i++;
  } while ($i < count($partes));
  echo "<p>El número mayor es $mayor.</p>";
}
?>

</body>
</html>
