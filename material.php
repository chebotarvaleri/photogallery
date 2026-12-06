<?php
require __DIR__ . "/common.php";
require __DIR__ . "/db.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Получен неверный id");
}

$sql = "select p.user_id, p.title, p.path, p.date_create, u.name as author,
        count(r.id) as rating_count, coalesce(avg(r.value), 0) as rating_avg
    from photo p
    inner join gallery_user u on u.id = p.user_id
    left join rating r on r.photo_id = p.id
    where p.id = :id
    group by p.id, p.user_id, p.title, p.path, p.date_create, u.name";
$result = $pdo->prepare($sql);
$result->bindParam(":id", $id, PDO::PARAM_INT);
$result->execute();

$photo = $result->fetch(PDO::FETCH_ASSOC);

// оценка текущего пользователя (false, если ещё не оценивал)
$myRating = false;
if ($photo && $authUser) {
    $sql = "select value from rating where photo_id = :photo_id and user_id = :user_id";
    $result = $pdo->prepare($sql);
    $result->bindParam(":photo_id", $id, PDO::PARAM_INT);
    $result->bindParam(":user_id", $authUser["id"], PDO::PARAM_INT);
    $result->execute();
    $myRating = $result->fetchColumn();
}

if (!$photo) {
    http_response_code(404);
}

$pageTitle = ($photo ? $photo["title"] : "Фотография не найдена") . " — Фотогалерея";

require __DIR__ . "/header.php";
?>
    <main class="photo">
      <?php if ($photo): ?>
        <div class="photo__img">
          <img id="photo-img" src="<?= htmlspecialchars($photo['path']) ?>" alt="<?= htmlspecialchars($photo['title']) ?>">
        </div>
      <?php endif; ?>

      <div class="photo__content">
        <div class="photo__head">
          <h1 class="photo__title" id="photo-title">
            <?= $photo ? htmlspecialchars($photo["title"]) : "Фотография не найдена" ?>
          </h1>
          <a href="index.php" class="btn btn--outline btn--collapse btn--back">
            <svg width="20" height="20" aria-hidden="true"><use href="#i-back"/></svg>
            <span class="btn__text">Назад</span>
          </a>
        </div>

        <?php if ($photo): ?>
          <div class="photo__info" id="photo-info">
            <span id="photo-date">Добавлено <?= formatDate($photo["date_create"], true) ?></span>
            <i class="photo__dot" aria-hidden="true"></i>
            <span id="photo-author"><?= htmlspecialchars($photo['author']) ?></span>
          </div>

          <div class="photo__panels" id="photo-panels">
            <div class="panel panel--rating">
              <p class="panel__label">Рейтинг</p>
              <p class="panel__value" id="rating-value">
                <?= number_format((float) $photo["rating_avg"], 1, ".", "") ?>
              </p>
              <p class="panel__count" id="rating-count">
                <?= (int) $photo["rating_count"] ?>
                <?= pluralize((int) $photo["rating_count"], ["оценка", "оценки", "оценок"]) ?>
              </p>
            </div>

            <div class="panel panel--rate" id="rate-panel">
              <?php if (!$authUser): ?>
                <p class="panel__label">Оценивать фотографии могут только авторизованные пользователи</p>
                <button type="button" class="btn btn--primary btn--login" data-open-modal="login">Войти</button>
              <?php elseif ($authUser["id"] === (int) $photo["user_id"]): ?>
                <p class="panel__label">Свою фотографию оценить нельзя</p>
              <?php elseif ($myRating !== false): ?>
                <p class="panel__label panel__label--done">Вы оценили фотографию</p>
                <div class="stars is-readonly">
                  <?php for ($n = 1; $n <= 5; $n++): ?>
                    <button type="button" class="star<?= $n <= $myRating ? ' is-on' : '' ?>" tabindex="-1">
                      <svg viewBox="0 0 32 32" aria-hidden="true"><use href="#i-star"/></svg>
                    </button>
                  <?php endfor; ?>
                </div>
              <?php else: ?>
                <form class="rate-form" id="rate-form" novalidate>
                  <input type="hidden" name="photo_id" value="<?= $photo['id'] ?? $id ?>">
                  <input type="hidden" name="rating" value="">
                  <p class="panel__label">Оцените фотографию</p>
                  <div class="stars" role="radiogroup" aria-label="Оценка">
                    <?php for ($n = 1; $n <= 5; $n++): ?>
                      <button type="button" class="star" data-value="<?= $n ?>" aria-label="<?= $n ?> из 5">
                        <svg viewBox="0 0 32 32" aria-hidden="true"><use href="#i-star"/></svg>
                      </button>
                    <?php endfor; ?>
                  </div>
                  <p class="panel__error" role="alert" hidden>Выберите оценку</p>
                  <button type="submit" class="btn btn--primary btn--rate" disabled>
                    <span class="spinner" aria-hidden="true"></span>Оценить
                  </button>
                </form>
              <?php endif; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </main>
<?php require __DIR__ . "/footer.php"; ?>