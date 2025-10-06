<?php
$result = null;
$a = null;
$n = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $a = (float)$_POST['a'];
    $n = (int)$_POST['n']; // гарантируем целое n

    $P = 1;
    for ($k = 0; $k <= $n; $k++) {
        $P *= ($a - $k * $n);
    }

    $result = $P;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Задание 7</title>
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

    .field {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin: 10px 0;
    }

    label {
      flex: 1;
      font-weight: bold;
    }

    input {
      flex: 1;
      max-width: 150px;
      padding: 5px;
    }

    button {
      margin-top: 20px;
      padding: 10px 20px;
      cursor: pointer;
      width: 100%;
      font-size: 16px;
      font-weight: bold;
    }

    p.result {
      text-align: center;
      font-weight: bold;
      font-size: 20px;
      margin-top: 20px;
    }
  </style>
</head>
<body>

  <h2><h2>Задание 7. Вычисление .. . че это? 🗿 P=a⋅(a−n)⋅(a−2n)⋅…⋅(a−n^2)</h2></h2>

  <form method="post">
    <div class="field">
      <label>Введите действительное число a:</label>
      <input type="number" step="0.01" name="a" value="<?= $a ?? '' ?>" required>
    </div>

    <div class="field">
      <label>Введите натуральное число n:</label>
      <input type="number" name="n" value="<?= $n ?? '' ?>" min="1" step="1" required>
    </div>

    <button type="submit">Вычислить</button>
  </form>

  <?php if ($result !== null): ?>
    <p class="result">P = <?= round($result, 2) ?></p>
  <?php endif; ?>

</body>
</html>
