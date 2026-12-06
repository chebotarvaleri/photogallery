<?php
require __DIR__ . "/common.php";
require __DIR__ . "/db.php";

requirePost();
requireAuthJson();

$photoId = filter_var($_POST["photo_id"] ?? null, FILTER_VALIDATE_INT);
$value = filter_var($_POST["rating"] ?? null, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 5]]);

if (!$photoId || !$value) {
    sendJson(["errors" => ["form" => "Выберите оценку от 1 до 5"]]);
}

$sql = "select user_id from photo where id = :id";
$result = $pdo->prepare($sql);
$result->bindParam(":id", $photoId, PDO::PARAM_INT);
$result->execute();
$ownerId = $result->fetchColumn();

if ($ownerId === false) {
    sendJson(["errors" => ["form" => "Фотография не найдена"]]);
}

if ((int) $ownerId === (int) $_SESSION["userId"]) {
    sendJson(["errors" => ["form" => "Свою фотографию оценить нельзя"]]);
}

$userId = (int) $_SESSION["userId"];
$sql = "insert into rating (photo_id, user_id, value) values (:photo_id, :user_id, :value)";
$result = $pdo->prepare($sql);
$result->bindParam(":photo_id", $photoId, PDO::PARAM_INT);
$result->bindParam(":user_id", $userId, PDO::PARAM_INT);
$result->bindParam(":value", $value, PDO::PARAM_INT);

try {
    $result->execute();
} catch (PDOException $exception) {
    // unique-индекс (photo_id, user_id): повторная оценка
    if ($exception->getCode() === "23000") {
        sendJson(["errors" => ["form" => "Вы уже оценили эту фотографию"]]);
    }
    throw $exception;
}

sendJson(["success" => true]);