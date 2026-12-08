<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>О сайте</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <img src="logo.png" width="130" height="80" alt="Наш логотип" class="logo">
    <span class="slogan">приходите к нам учиться</span>
  </header>
  <section>
    <h1>О нашем сайте</h1>
    <p>Сайт создан на общественных началах и управляется на некоммерческой основе. Все фотографии и материалы предоставлены и используются с ведома и при участии администрации школы.</p>
    <h3>Цели создания проекта</h3>
    <ol>
      <li>поднятие престижа нашей школы;</li>
      <li>информирование родителей будущих учеников нашей школы;</li>
      <li>возобновление связей между выпускниками и учителями;</li>
      <li>общение учеников во внеурочное время.</li>
    </ol>
    <h3>Советы и предупреждения</h3>
    <p>Сайт оптимизирован под современные браузеры и различные размеры экранов.</p>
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
