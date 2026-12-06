<?php
require __DIR__ . "/common.php";
require __DIR__ . "/db.php";

$limit = PAGE_SIZE + 1;

$lastId = filter_input(INPUT_GET, "last_id", FILTER_VALIDATE_INT);

if (!$lastId || $lastId <= 0) {
    http_response_code(400);
    die("Получен неверный last_id");
}

$sql = "select id, title, path, date_create from photo where id < :last_id order by id desc limit :limit";

$result = $pdo->prepare($sql);
$result->bindParam(":last_id", $lastId, PDO::PARAM_INT);
$result->bindParam(":limit", $limit, PDO::PARAM_INT);
$result->execute();

$photos = $result->fetchAll(PDO::FETCH_ASSOC);
$hasMore = count($photos) > PAGE_SIZE;
$photos = array_slice($photos, 0, PAGE_SIZE);

header("X-Has-More: " . ($hasMore ? "1" : "0"));

require __DIR__ . "/cards.php";