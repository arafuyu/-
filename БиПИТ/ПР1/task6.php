<?php
$countIntegers = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $a = $_POST['a'];
    $b = $_POST['b'];
    $c = $_POST['c'];

    $numbers = [$a, $b, $c];
    $countIntegers = 0;

    foreach ($numbers as $num) {
        // проверяем, является ли число целым
        if (filter_var($num, FILTER_VALIDATE_INT) !== false) {
            $countIntegers++;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Задание 6</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 40px; }
    form {
      margin: 0 auto 30px auto;
      width: 400px;
      padding: 20px;
      border: 1px solid #333;
      border-radius: 8px;
      background: #f9f9f9;
    }
    label { display: block; margin-top: 10px; }
    input { width: 100px; padding: 5px; margin-left: 10px; }
    button { margin-top: 20px; padding: 10px 20px; cursor: pointer; }
    table {
      margin: 20px auto;
      border-collapse: collapse;
      text-align: center;
      min-width: 300px;
    }
    th, td {
      border: 1px solid #333;
      padding: 8px 16px;
    }
    th { background: #333; color: white; }
    tr:nth-child(even) { background: #f2f2f2; }
    p.result { text-align: center; font-weight: bold; }
  </style>
</head>
<body>

  <h2>Задание 6. Подсчёт количества целых чисел среди трёх заданных</h2>

  <form method="post">
    <label>Число 1: <input type="text" name="a" required></label>
    <label>Число 2: <input type="text" name="b" required></label>
    <label>Число 3: <input type="text" name="c" required></label>
    <button type="submit">Проверить</button>
  </form>

  <?php if ($countIntegers !== null): ?>
    <p class="result">Количество целых чисел: <?= $countIntegers ?> из 3</p>
  <?php endif; ?>

</body>
</html>
