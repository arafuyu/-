<?php
// ---------- ЗАДАНИЕ 2 ----------

// 1) Арифметические операции
$a = 12;
$b = 5;

$sum  = $a + $b;
$diff = $a - $b;
$mult = $a * $b;
$div  = $a / $b;  // результат не округляется
$mod  = $a % $b;

// 2) Инкремент/декремент, присваивание цепочкой
$c = $d = 0;          // цепочкой
$d = 8 + ($c = 3);    // присваивание "на лету"
$inc = ++$a;          // префиксный инкремент
$dec = $b--;          // постфиксный декремент

// 3) Сравнение
$x = $y = 0;
$compareEqual = ($x == $y); // true

// 4) Условный оператор
$condition = "";
if ($sum > 10) {
    $condition = "Сумма больше 10";
} else {
    $condition = "Сумма меньше или равна 10";
}

// 5) Подавление ошибки (деление на ноль)
// В PHP 8 @ больше не гасит DivisionByZeroError, поэтому делаем проверку
$z = 0;
$m = 7;
if ($z != 0) {
    $m /= $z;
} else {
    $m = "деление на ноль невозможно";
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Задание 2</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 40px; }
    h2 { margin: 20px 0 10px 10%; }
    table {
      margin: 0 auto 30px auto;
      border-collapse: collapse;
      text-align: center;
      min-width: 400px;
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
    p.result {
      text-align: center;
      font-weight: bold;
      margin-top: 20px;
    }
  </style>
</head>
<body>

  <h2>Часть 1. Арифметические операции</h2>
  <table>
    <tr><th>Операция</th><th>Результат</th></tr>
    <tr><td>a + b</td><td><?= $sum ?></td></tr>
    <tr><td>a - b</td><td><?= $diff ?></td></tr>
    <tr><td>a * b</td><td><?= $mult ?></td></tr>
    <tr><td>a / b</td><td><?= $div ?></td></tr>
    <tr><td>a % b</td><td><?= $mod ?></td></tr>
  </table>

  <h2>Часть 2. Инкремент, декремент и присваивание</h2>
  <table>
    <tr><th>Выражение</th><th>Результат</th></tr>
    <tr><td>$c = $d = 0</td><td><?= "c=$c, d=$d" ?></td></tr>
    <tr><td>$d = 8 + ($c = 3)</td><td><?= "c=$c, d=$d" ?></td></tr>
    <tr><td>++a</td><td><?= $inc ?></td></tr>
    <tr><td>b--</td><td><?= $dec ?></td></tr>
  </table>

  <h2>Часть 3. Сравнение</h2>
  <table>
    <tr><th>Выражение</th><th>Результат</th></tr>
    <tr><td>x == y</td><td><?= $compareEqual ? "true (1)" : "false (0)" ?></td></tr>
  </table>

  <h2>Часть 4. Условный оператор if...else</h2>
  <p class="result"><?= $condition ?></p>

  <h2>Часть 5. Деление с проверкой (оператор @ заменён)</h2>
  <table>
    <tr><th>Выражение</th><th>Результат</th></tr>
    <tr><td>$m /= $z</td><td><?= $m ?></td></tr>
  </table>

</body>
</html>
