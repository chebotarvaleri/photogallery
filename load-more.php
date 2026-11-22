<?php
require __DIR__ . "/db.php";
$pageSize = 8;
$limit = $pageSize + 1;
$lastId = filter_input(INPUT_GET, "last_id", FILTER_VALIDATE_INT);
if (!$lastId || $lastId <= 0) {
    http_response_code(400);
    die("Получен неверный last_id");
}
$months = [
    "января", "февраля", "марта", "апреля", "мая", "июня",
    "июля", "августа", "сентября", "октября", "ноября", "декабря",
];
$sql = "select id, title, path, date_create from photo where id < :last_id order by id desc limit :limit";
$result = $pdo->prepare($sql);
$result->bindParam(":last_id", $lastId, PDO::PARAM_INT);
$result->bindParam(":limit", $limit, PDO::PARAM_INT);
$result->execute();
$photos = $result->fetchAll(PDO::FETCH_ASSOC);
$hasMore = count($photos) > $pageSize;
$photos = array_slice($photos, 0, $pageSize);
header("X-Has-More: " . ($hasMore ? "1" : "0"));
?>
<?php foreach ($photos as $photo): ?>
    <?php $time = strtotime($photo["date_create"]); ?>
    <li>
        <article class="card" data-id="<?= $photo['id'] ?>">
            <img class="card__img" src="<?= $photo['path'] ?>" alt="" loading="lazy">
            <div class="card__body">
                <h2 class="card__title">
                    <a class="card__link" href="material.php?id=<?= $photo['id'] ?>">
                        <?= $photo['title'] ?>
                    </a>
                </h2>
                <p class="card__date">
                    <svg class="card__clock" width="12" height="12" aria-hidden="true"><use href="#i-clock"/></svg>
                    <span class="card__prefix">Добавлено </span>
                    <?= date("j", $time) . " " . $months[date("n", $time) - 1] ?>
                </p>
            </div>
        </article>
    </li>
<?php endforeach; ?>