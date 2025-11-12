<html>
<head>
<meta charset="utf-8">
<title>Ejercicio 2 - Contar letras</title>
</head>
<body>

<h2>Contar cuántas letras "a" tiene una palabra</h2>

<form method="get">
  Ingrese palabra: <input type="text" name="pal">
  <input type="submit" value="Contar">
</form>

<?php
if (isset($_GET["pal"])) {
  $palabra = $_GET["pal"];
  $contador = 0;
  for ($i = 0; $i < strlen($palabra); $i++) {
    if ($palabra[$i] == 'a') {
      $contador++;
    }
  }
  echo "<p>La palabra '$palabra' tiene $contador letras 'a'.</p>";
}
?>

</body>
</html>
