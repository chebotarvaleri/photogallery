<?php
require __DIR__ . "/db.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Получен неверный id");
}

$sql = "select p.title, p.path, p.date_create, u.name as author,
        count(r.id) as rating_count, coalesce(avg(r.value), 0) as rating_avg
    from photo p
    inner join gallery_user u on u.id = p.user_id
    left join rating r on r.photo_id = p.id
    where p.id = :id
    group by p.id, p.title, p.path, p.date_create, u.name";
$result = $pdo->prepare($sql);
$result->bindParam(":id", $id, PDO::PARAM_INT);
$result->execute();

$photo = $result->fetch(PDO::FETCH_ASSOC);

$months = [
    "января", "февраля", "марта", "апреля", "мая", "июня",
    "июля", "августа", "сентября", "октября", "ноября", "декабря",
];

if ($photo) {
    $time = strtotime($photo["date_create"]);
    $date = date("j", $time) . " " . $months[date("n", $time) - 1];
    if (date("Y", $time) !== date("Y")) {
        $date .= " " . date("Y", $time);
    }

    $count = (int) $photo["rating_count"];
    if ($count % 10 === 1 && $count % 100 !== 11) {
        $countWord = "оценка";
    } elseif ($count % 10 >= 2 && $count % 10 <= 4 && ($count % 100 < 10 || $count % 100 >= 20)) {
        $countWord = "оценки";
    } else {
        $countWord = "оценок";
    }
} else {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $photo ? $photo["title"] : "Фотография не найдена" ?> — Фотогалерея</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap&subset=cyrillic" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- Иконки (спрайт) -->
  <svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <symbol id="i-logo" viewBox="0 0 40 40"><rect x="2" y="2" width="36" height="36" rx="8" fill="none" stroke="currentColor" stroke-width="4"/><path d="M2 27 L11.88 17.12 Q14 15 16.12 17.12 L19.88 20.88 Q22 23 24.30 21.08 L25.70 19.92 Q28 18 30.23 20.01 L38 27" fill="none" stroke="currentColor" stroke-width="4" stroke-linejoin="round"/><circle cx="28" cy="10" r="2" fill="currentColor"/></symbol>
    <symbol id="i-plus" viewBox="0 0 20 20"><rect x="2" y="9" width="16" height="2" rx="1" fill="currentColor"/><rect x="9" y="2" width="2" height="16" rx="1" fill="currentColor"/></symbol>
    <symbol id="i-arrow" viewBox="0 0 20 20"><path d="M4 7l6 6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="miter"/></symbol>
    <symbol id="i-back" viewBox="0 0 20 20"><path d="M13 4L7 10l6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="miter"/></symbol>
    <symbol id="i-close" viewBox="0 0 20 20"><path d="M4 4l12 12M16 4L4 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></symbol>
    <symbol id="i-info" viewBox="0 0 20 20"><circle cx="10" cy="10" r="7" fill="none" stroke="currentColor" stroke-width="2"/><rect x="9" y="6" width="2" height="5" rx="1" fill="currentColor"/><rect x="9" y="12" width="2" height="2" rx="1" fill="currentColor"/></symbol>
    <symbol id="i-clock" viewBox="0 0 12 12"><circle cx="6" cy="6" r="5" fill="none" stroke="currentColor" stroke-width="2"/><path d="M6 4v2h2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="miter"/></symbol>
    <symbol id="i-trash" viewBox="0 0 20 20"><path d="M4 8v7a3 3 0 0 0 3 3h6a3 3 0 0 0 3-3V8" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><rect x="3" y="3" width="14" height="2" rx="1" fill="currentColor"/><rect x="9" y="1" width="2" height="3" rx="1" fill="currentColor"/><rect x="7" y="7" width="2" height="8" rx="1" fill="currentColor"/><rect x="11" y="7" width="2" height="8" rx="1" fill="currentColor"/></symbol>
  </svg>

  <div class="container">

    <header class="header">
      <a href="index.php" class="logo" aria-label="Фотогалерея">
        <svg class="logo__icon" width="40" height="40" aria-hidden="true"><use href="#i-logo"/></svg>
        <span class="logo__text">Фотогалерея</span>
      </a>
      <nav class="header__nav" aria-label="Аккаунт">
        <button type="button" class="header__link" data-open-modal="register">Регистрация</button>
        <button type="button" class="header__link" data-open-modal="login">Вход</button>
      </nav>
    </header>

    <main class="photo">
  <?php if ($photo): ?>
    <div class="photo__img"><img id="photo-img" src="<?= $photo['path'] ?>" alt="<?= $photo['title'] ?>"></div>
  <?php endif; ?>

  <div class="photo__content">
    <div class="photo__head">
      <h1 class="photo__title" id="photo-title"><?= $photo ? $photo["title"] : "Фотография не найдена" ?></h1>
      <a href="index.php" class="btn btn--outline btn--collapse btn--back">
        <svg width="20" height="20" aria-hidden="true"><use href="#i-back"/></svg>
        <span class="btn__text">Назад</span>
      </a>
    </div>

    <?php if ($photo): ?>
      <div class="photo__info" id="photo-info">
        <span id="photo-date">Добавлено <?= $date ?></span>
        <i class="photo__dot" aria-hidden="true"></i>
        <span id="photo-author"><?= $photo['author'] ?></span>
      </div>

      <div class="photo__panels" id="photo-panels">
        <div class="panel panel--rating">
          <p class="panel__label">Рейтинг</p>
          <p class="panel__value" id="rating-value"><?= number_format($photo["rating_avg"], 1, ".", "") ?></p>
          <p class="panel__count" id="rating-count"><?= $count ?> <?= $countWord ?></p>
        </div>
        <div class="panel panel--rate" id="rate-panel">
          <p class="panel__label">Оценивать фотографии могут только авторизованные пользователи</p>
          <button type="button" class="btn btn--primary btn--login" data-open-modal="login">Войти</button>
        </div>
      </div>
    <?php endif; ?>
  </div>
</main>


    <footer class="footer">
      <a href="mailto:info@gmail.com" class="footer__mail">info@gmail.com</a>
      <a href="#" class="footer__dev">Информация о разработчике</a>
    </footer>

  </div>

  <!-- Модальное окно: регистрация / авторизация -->
  <div class="modal" id="auth-modal" aria-hidden="true">
    <div class="modal__dialog" role="dialog" aria-modal="true" aria-label="Регистрация и вход">
      <button type="button" class="modal__close" data-close-modal aria-label="Закрыть">
        <svg width="20" height="20" aria-hidden="true"><use href="#i-close"/></svg>
      </button>

      <div class="tabs" role="tablist">
        <button type="button" class="tabs__btn" role="tab" data-tab="register">Регистрация</button>
        <button type="button" class="tabs__btn" role="tab" data-tab="login">Авторизация</button>
      </div>

      <!-- Регистрация -->
      <form class="form" id="register-form" data-form="register" novalidate hidden>
        <div class="form__grid form__grid--register">
          <div class="field field--name">
            <input class="field__input" type="text" id="reg-name" name="name" placeholder=" " autocomplete="name" data-rule="name" required>
            <label class="field__label" for="reg-name">Ваше имя</label>
            <span class="field__error" aria-live="polite"></span>
          </div>
          <div class="field field--email">
            <input class="field__input" type="email" id="reg-email" name="email" placeholder=" " autocomplete="email" data-rule="email" required>
            <label class="field__label" for="reg-email">Email</label>
            <span class="field__error" aria-live="polite"></span>
          </div>
          <div class="field field--phone">
            <input class="field__input" type="tel" id="reg-phone" name="phone" placeholder=" " autocomplete="tel" data-rule="phone" required>
            <label class="field__label" for="reg-phone">Мобильный телефон</label>
            <span class="field__error" aria-live="polite"></span>
          </div>
          <div class="field field--password">
            <input class="field__input" type="password" id="reg-password" name="password" placeholder=" " autocomplete="new-password" data-rule="password" required>
            <label class="field__label" for="reg-password">Пароль</label>
            <span class="field__error" aria-live="polite"></span>
          </div>
          <div class="field field--confirm">
            <input class="field__input" type="password" id="reg-confirm" name="passwordConfirm" placeholder=" " autocomplete="new-password" data-rule="confirm" required>
            <label class="field__label" for="reg-confirm">Повторите пароль</label>
            <span class="field__error" aria-live="polite"></span>
          </div>
        </div>

        <label class="check">
          <input type="checkbox" name="agree" id="reg-agree">
          <span class="check__box" aria-hidden="true"></span>
          <span>Согласен на обработку <a href="http://slavdom10.dev.skillum.ru/law/" target="_blank" rel="noopener">персональных данных</a></span>
        </label>

        <p class="form__alert" role="alert" hidden></p>
        <button type="submit" class="btn btn--primary btn--block form__submit" id="reg-submit" disabled>Зарегистрироваться</button>

        <p class="form__note">
          <svg width="20" height="20" aria-hidden="true"><use href="#i-info"/></svg>
          Все поля обязательны<br class="br-m"> для заполнения
        </p>
      </form>

      <!-- Авторизация -->
      <form class="form" id="login-form" data-form="login" novalidate hidden>
        <div class="form__grid form__grid--login">
          <div class="field">
            <input class="field__input" type="email" id="login-email" name="email" placeholder=" " autocomplete="email" data-rule="email" required>
            <label class="field__label" for="login-email">Email</label>
            <span class="field__error" aria-live="polite"></span>
          </div>
          <div class="field">
            <input class="field__input" type="password" id="login-password" name="password" placeholder=" " autocomplete="current-password" data-rule="login-password" required>
            <label class="field__label" for="login-password">Пароль</label>
            <span class="field__error" aria-live="polite"></span>
          </div>
        </div>

        <p class="form__alert" role="alert" hidden></p>
        <button type="submit" class="btn btn--primary btn--block form__submit" disabled>Войти</button>

        <p class="form__note">
          <svg width="20" height="20" aria-hidden="true"><use href="#i-info"/></svg>
          Все поля обязательны<br class="br-m"> для заполнения
        </p>
      </form>
    </div>
  </div>

  <script src="main.js"></script>
</body>
</html>
