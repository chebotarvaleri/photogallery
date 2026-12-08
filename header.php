<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap&subset=cyrillic" rel="stylesheet">
  <link rel="stylesheet" href="style.css?v=2">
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
    <symbol id="i-star" viewBox="0 0 32 32"><path d="M14.2311 3.35268 C14.9815 1.93038 17.0185 1.93039 17.7689 3.35268 L20.4315 8.39921 C20.7209 8.9477 21.2483 9.33091 21.8594 9.43664 L27.4817 10.4094 C29.0663 10.6836 29.6957 12.6209 28.5749 13.7741 L24.5982 17.8658 C24.166 18.3105 23.9645 18.9306 24.0528 19.5444 L24.865 25.1922 C25.0939 26.7839 23.4459 27.9812 22.0028 27.2716 L16.8825 24.7539 C16.326 24.4803 15.674 24.4803 15.1175 24.7539 L9.99715 27.2716 C8.55406 27.9812 6.90612 26.7839 7.13503 25.1922 L7.94723 19.5444 C8.0355 18.9306 7.83403 18.3105 7.40181 17.8658 L3.42506 13.7741C2.30427 12.6209 2.93373 10.6836 4.5183 10.4094 L10.1406 9.43664 C10.7517 9.33091 11.2791 8.94769 11.5685 8.3992 L14.2311 3.35268 Z" fill="currentColor"/></symbol>
  </svg>
    <div class="container">

    <header class="header">
      <a href="index.php" class="logo" aria-label="Фотогалерея">
        <svg class="logo__icon" width="40" height="40" aria-hidden="true"><use href="#i-logo"/></svg>
        <span class="logo__text">Фотогалерея</span>
      </a>
       <nav class="header__nav" aria-label="Аккаунт">
        <?php if ($authUser): ?>
          <span class="header__hello">
            <span class="header__hello-pre">Привет, </span><?= htmlspecialchars($authUser["name"]) ?>
          </span>
          <?php if (in_array($authUser["role"], ["admin", "moderator"], true)): ?>
        <a href="admin.php" class="header__link">Админка</a>
      <?php endif; ?>
          <a href="logout.php" class="header__link header__link--muted">Выход</a>
        <?php else: ?>
          <button type="button" class="header__link" data-open-modal="register">Регистрация</button>
          <button type="button" class="header__link" data-open-modal="login">Вход</button>
        <?php endif; ?>
      </nav>
    </header>