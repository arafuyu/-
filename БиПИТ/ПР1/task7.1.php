<?php
// task7.php — P = a · (a − n) · (a − 2n)

$result = null;
$a = null;
$n = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $a = (float)($_POST['a'] ?? 0);
    $n = (int)($_POST['n'] ?? 1); // n — натуральное

    // По условию: три множителя — a, (a - n), (a - 2n)
    $result = $a * ($a - $n) * ($a - 2*$n);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <title>Задание 7</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 40px; }
    form {
      margin: 0 auto 30px auto;
      width: 420px;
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
      gap: 12px;
    }
    label { flex: 1; font-weight: bold; }
    input { flex: 1; max-width: 160px; padding: 6px; }
    button {
      margin-top: 16px; padding: 10px 20px; width: 100%;
      font-size: 16px; font-weight: bold; cursor: pointer;
    }
    p.result { text-align: center; font-weight: bold; font-size: 20px; margin-top: 18px; }
    .hint { text-align:center; color:#555; margin-bottom:10px; }
  </style>
</head>
<body>

  <h2><h2>Задание 7. Вычисление .. . че это? 🗿</h2></h2>
  <div class="hint">Формула: P = a · (a − n) · (a − 2n)</div>

  <form method="post">
    <div class="field">
      <label>Введите действительное число a:</label>
      <input type="number" step="0.01" name="a" value="<?= htmlspecialchars($a ?? '') ?>" required>
    </div>

    <div class="field">
      <label>Введите натуральное число n:</label>
      <input type="number" name="n" value="<?= htmlspecialchars($n ?? '') ?>" min="1" step="1" required>
    </div>

    <button type="submit">Вычислить</button>
  </form>

  <?php if ($result !== null): ?>
    <p class="result">
      P = <?= round($result, 2) ?>
      <?php // при желании можно показать развёрнутый вид:
            // echo "<br><small>=$a · (" . ($a - $n) . ") · (" . ($a - 2*$n) . ")</small>";
      ?>
    </p>
  <?php endif; ?>

</body>
</html>
