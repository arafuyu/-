<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Анкета по курсу</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 40px; }
    form {
      margin: 0 auto;
      width: 400px;
      padding: 20px;
      border: 1px solid #333;
      border-radius: 8px;
      background: #f9f9f9;
    }
    label { display: block; margin: 10px 0 5px; font-weight: bold; }
    input, select {
      width: 100%; padding: 6px; margin-bottom: 10px;
    }
    button {
      padding: 10px 20px; font-size: 16px;
      cursor: pointer; width: 100%;
    }
  </style>
</head>
<body>

  <h2>Анкета по завершении курсов</h2>

  <form action="hello2.php" method="post">
    <label>Ваше имя:</label>
    <input type="text" name="name" required>

    <label>Курс:</label>
    <select name="course" required>
      <option value="PHP">PHP</option>
      <option value="JavaScript">JavaScript</option>
      <option value="Python">Python</option>
    </select>

    <label>Оцените курс:</label>
    <input type="radio" name="rating" value="5" required> 5  
    <input type="radio" name="rating" value="4"> 4  
    <input type="radio" name="rating" value="3"> 3  

    <label>
      <input type="checkbox" name="recommend" value="yes"> Рекомендую друзьям
    </label>

    <input type="hidden" name="hidden_data" value="Анкета завершена">

    <button type="submit">Отправить</button>
  </form>

</body>
</html>
