<?php
require __DIR__ . "/common.php";
require __DIR__ . "/db.php";

$limit = PAGE_SIZE + 1; // на одну запись больше, чтобы понять, есть ли ещё записи

$sql = "select id, title, path, date_create from photo order by id desc limit :limit";

$result = $pdo->prepare($sql);
$result->bindParam(":limit", $limit, PDO::PARAM_INT);
$result->execute();

$photos = $result->fetchAll(PDO::FETCH_ASSOC);
$hasMore = count($photos) > PAGE_SIZE;
$photos = array_slice($photos, 0, PAGE_SIZE);

$monthTitle = $photos ? formatMonthTitle($photos[0]["date_create"]) : "Фотографии";
$pageTitle = "Фотографии — Фотогалерея";

require __DIR__ . "/header.php";
?>
    <main>
      <div class="page-head">
        <h1 class="page-head__title" id="month-title"><?= $monthTitle ?></h1>
        <?php if ($authUser): ?>
          <a href="add-photo.php" class="btn btn--primary btn--collapse" aria-label="Добавить фото">
        <?php else: ?>
          <a href="#" class="btn btn--primary btn--collapse" data-open-modal="login" aria-label="Добавить фото">
        <?php endif; ?>
          <svg width="20" height="20" aria-hidden="true"><use href="#i-plus"/></svg>
          <span class="btn__text">Добавить фото</span>
        </a>
      </div>

      <ul class="cards" id="cards">
        <?php require __DIR__ . "/cards.php"; ?>
      </ul>

      <button type="button" class="btn btn--outline btn--more" id="show-more"<?= $hasMore ? "" : " hidden" ?>>
        <svg width="20" height="20" aria-hidden="true"><use href="#i-arrow"/></svg>
        Показать еще
      </button>
    </main>
<?php require __DIR__ . "/footer.php"; ?>