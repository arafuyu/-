<?php
// ---------- ЗАДАНИЕ 4 ----------

// Случайное число от 10 до 99
$n = rand(10, 99);

// Сохраняем подходящие числа в массив
$results = [];
for ($i = 100; $i <= 999; $i += 2) { // идём только по чётным
    if ($i % $n == 0) {
        $results[] = $i;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Задание 4</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 40px; }
    h2 { margin: 20px 0 10px 10%; }
    table {
      margin: 0 auto 30px auto;
      border-collapse: collapse;
      text-align: center;
      min-width: 200px;
    }
    th, td {
      border: 1px solid #333;
      padding: 8px 16px;
    }
    th { background: #333; color: white; }
    tr:nth-child(even) { background: #f2f2f2; }
  </style>
</head>
<body>

  <h2>Задание 4. Трёхзначные чётные числа, кратные <?= $n ?></h2>

  <table>
    <tr><th>Число</th></tr>
    <?php if (count($results) > 0): ?>
      <?php foreach ($results as $value): ?>
        <tr><td><?= $value ?></td></tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr><td>Нет подходящих чисел</td></tr>
    <?php endif; ?>
  </table>

</body>
</html>
