<?php
// ---------- ЗАДАНИЕ 3 ----------

// 1) Вложенные циклы с break 2
$k = 0;
$result1 = [];

for ($i = 1; $i <= 10; $i++) {
    $result1[] = "Внешний цикл: i = $i";
    for ($j = 1; $j <= 10; $j++) {
        $result1[] = "j = $j (счётчик k = $k)";
        $k++;
        if ($k == 10) {
            $result1[] = "❌ Прерывание: break 2 (i = $i, j = $j, k = $k)";
            break 2; // выход сразу из двух циклов
        }
    }
}

// 2) while — печатаем чётные числа
$i = 1;
$result2 = [];
while ($i < 10) {
    if ($i % 2 == 0) $result2[] = $i;
    $i++;
}

// 3) Альтернативный синтаксис (for...endfor)
$result3 = [];
for ($i = 1; $i <= 5; $i++):
    $result3[] = "куб числа $i = " . pow($i, 3);
endfor;

// 4) foreach для массива
$names = ["Александра", "Петр", "Игорь"];
$result4a = [];
foreach ($names as $val) {
    $result4a[] = "Здравствуйте, $val";
}
$result4b = [];
foreach ($names as $k => $val) {
    $result4b[] = "Здравствуйте, $val! В списке Вы под номером $k";
}

// 5) Проверка условия для трёхзначных чисел
$result5 = [];
for ($i = 100; $i <= 999; $i++) {
    $a = intdiv($i, 100);
    $b = intdiv($i, 10) % 10;
    $c = $i % 10;
    if ($i == 100 * $c + 10 * $b + $c) {
        $result5[] = $i;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Задание 3</title>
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
      padding: 8px 16px;
    }
    th { background: #333; color: white; }
    tr:nth-child(even) { background: #f2f2f2; }
  </style>
</head>
<body>

  <h2>Часть 1. Вложенные циклы с break 2</h2>
  <table>
    <tr><th>Результат</th></tr>
    <?php foreach ($result1 as $line): ?>
      <tr><td><?= $line ?></td></tr>
    <?php endforeach; ?>
  </table>

  <h2>Часть 2. Цикл while (чётные числа до 10)</h2>
  <table>
    <tr><th>Число</th></tr>
    <?php foreach ($result2 as $num): ?>
      <tr><td><?= $num ?></td></tr>
    <?php endforeach; ?>
  </table>

  <h2>Часть 3. Альтернативный синтаксис for...endfor</h2>
  <table>
    <tr><th>Результат</th></tr>
    <?php foreach ($result3 as $line): ?>
      <tr><td><?= $line ?></td></tr>
    <?php endforeach; ?>
  </table>

  <h2>Часть 4. Foreach (массив имён)</h2>
  <table>
    <tr><th>Приветствие</th></tr>
    <?php foreach ($result4a as $line): ?>
      <tr><td><?= $line ?></td></tr>
    <?php endforeach; ?>
  </table>

  <table>
    <tr><th>Приветствие с номером</th></tr>
    <?php foreach ($result4b as $line): ?>
      <tr><td><?= $line ?></td></tr>
    <?php endforeach; ?>
  </table>

  <h2>Часть 5. Трёхзначные числа, удовлетворяющие условию</h2>
  <table>
    <tr><th>Число</th></tr>
    <?php foreach ($result5 as $num): ?>
      <tr><td><?= $num ?></td></tr>
    <?php endforeach; ?>
  </table>

</body>
</html>
