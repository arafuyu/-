<?php
// Функция для длины стороны между двумя точками
function distance($x1, $y1, $x2, $y2) {
    return sqrt(($x2 - $x1) ** 2 + ($y2 - $y1) ** 2);
}

// Инициализация результатов
$perimeter = null;
$area = null;
$error = null;

// Обработка формы
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $x1 = $_POST['x1'];
    $y1 = $_POST['y1'];
    $x2 = $_POST['x2'];
    $y2 = $_POST['y2'];
    $x3 = $_POST['x3'];
    $y3 = $_POST['y3'];

    // Стороны
    $AB = distance($x1, $y1, $x2, $y2);
    $BC = distance($x2, $y2, $x3, $y3);
    $CA = distance($x3, $y3, $x1, $y1);

    // Проверка существования треугольника
    if ($AB + $BC > $CA && $AB + $CA > $BC && $BC + $CA > $AB) {
        // Периметр
        $perimeter = $AB + $BC + $CA;

        // Площадь (формула Шоэра)
        $area = 0.5 * abs(
            $x1 * ($y2 - $y3) +
            $x2 * ($y3 - $y1) +
            $x3 * ($y1 - $y2)
        );
    } else {
        $error = "❌ Ошибка. Треугольник с такими вершинами не существует! 🤓";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Задание 5</title>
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
    p.error { color: red; font-weight: bold; text-align: center; font-size: 34px}
  </style>
</head>
<body>

  <h2>Задание 5. Периметр и площадь треугольника по координатам</h2>

  <form method="post">
    <label>Вершина A: X <input type="number" name="x1" required> Y <input type="number" name="y1" required></label>
    <label>Вершина B: X <input type="number" name="x2" required> Y <input type="number" name="y2" required></label>
    <label>Вершина C: X <input type="number" name="x3" required> Y <input type="number" name="y3" required></label>
    <button type="submit">Вычислить</button>
  </form>

  <?php if ($error): ?>
    <p class="error"><?= $error ?></p>
  <?php elseif ($perimeter !== null && $area !== null): ?>
    <table>
      <tr><th>Периметр</th><th>Площадь</th></tr>
      <tr>
        <td><?= round($perimeter, 2) ?></td>
        <td><?= round($area, 2) ?></td>
      </tr>
    </table>
  <?php endif; ?>

</body>
</html>
