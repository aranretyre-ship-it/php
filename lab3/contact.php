<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Контакты</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <img src="logo.png" width="130" height="80" alt="Наш логотип" class="logo">
    <span class="slogan">приходите к нам учиться</span>
  </header>
  <section>
    <h1>Обратная связь</h1>
    <h3>Адрес</h3>
    <address>123456 Москва, Малый Американский переулок 21</address>
    <h3>Задайте вопрос</h3>
    <p>Форма обратной связи в этом макете приведена как пример разметки.</p>
    <form method="post" action="">
      <label for="subject">Тема письма:</label><br>
      <input id="subject" name="subject" type="text" size="50"><br>
      <label for="body">Содержание:</label><br>
      <textarea id="body" name="body" cols="50" rows="10"></textarea><br><br>
      <input type="submit" value="Отправить">
    </form>
  </section>
  <nav>
    <h2>Навигация по сайту</h2>
    <ul>
      <li><a href="index.php">Домой</a></li>
      <li><a href="about.php">О нас</a></li>
      <li><a href="contact.php">Контакты</a></li>
      <li><a href="table.php">Таблица умножения</a></li>
    </ul>
  </nav>
  <footer>&copy; Учебный макет сайта, 2000 &ndash; <?= (int) date('Y') ?></footer>
</body>
</html>
