<?php
// ---------- ЗАДАНИЕ 1 ----------

// Переменные разных типов
$a = 5;          // integer
$b = "String";   // string
$c = 3.14;       // float
$d = true;       // boolean
$e = [1, 2, 3];  // array
$f = null;       // null

// Присваивание по ссылке
$var = "test";
$var2 = &$var; // $var2 указывает на $var
$var2 = "changed"; // меняем через ссылку

// Переменные переменных
$varName = "x";
$$varName = 100; // создаётся переменная $x = 100

// Константы
define("LOGIN", "admin");
define("PASSWORD", "12345");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Задание 1</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 40px; }
    h2 { margin: 20px 0 10px 10%; }
    table {
      margin: 0 auto 30px auto;
      border-collapse: collapse;
      text-align: center;
    }
    th, td {
      border: 1px solid #333;
      padding: 10px 20px;
    }
    th {
      background: #333;
      color: white;
    }
    tr:nth-child(even) { background: #f2f2f2; }
  </style>
</head>
<body>

  <h2>Часть 1. Переменные разных типов</h2>
  <table>
    <tr><th>Имя</th><th>Значение</th><th>Тип</th></tr>
    <tr><td>a</td><td><?= $a ?></td><td><?= gettype($a) ?></td></tr>
    <tr><td>b</td><td><?= $b ?></td><td><?= gettype($b) ?></td></tr>
    <tr><td>c</td><td><?= $c ?></td><td><?= gettype($c) ?></td></tr>
    <tr><td>d</td><td><?= $d ? "true" : "false" ?></td><td><?= gettype($d) ?></td></tr>
    <tr><td>e</td><td><?= implode(", ", $e) ?></td><td><?= gettype($e) ?></td></tr>
    <tr><td>f</td><td><?= $f ?></td><td><?= gettype($f) ?></td></tr>
  </table>

  <h2>Часть 2. Присваивание по ссылке</h2>
  <table>
    <tr><th>Переменная</th><th>Значение</th></tr>
    <tr><td>$var</td><td><?= $var ?></td></tr>
    <tr><td>$var2 (ссылка)</td><td><?= $var2 ?></td></tr>
  </table>

  <h2>Часть 3. Переменные переменных</h2>
  <table>
    <tr><th>Имя</th><th>Значение</th></tr>
    <tr><td>$varName</td><td><?= $varName ?></td></tr>
    <tr><td>$$varName (т.е. $x)</td><td><?= $x ?></td></tr>
  </table>

  <h2>Часть 4. Константы</h2>
  <table>
    <tr><th>Имя</th><th>Значение</th></tr>
    <tr><td>LOGIN</td><td><?= LOGIN ?></td></tr>
    <tr><td>PASSWORD</td><td><?= PASSWORD ?></td></tr>
  </table>

</body>
</html>
