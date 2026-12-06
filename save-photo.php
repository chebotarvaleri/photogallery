<?php
require __DIR__ . "/common.php";
require __DIR__ . "/db.php";

requirePost();
requireAuthJson();

const MAX_PHOTO_SIZE = 3 * 1024 * 1024;

$description = trim($_POST["description"] ?? "");
$file = $_FILES["photo"] ?? null;

$errors = [];

if ($description === "") {
    $errors["description"] = "Введите описание";
} elseif (mb_strlen($description) > 200) {
    $errors["description"] = "Описание не длиннее 200 символов";
}

if (!$file || $file["error"] === UPLOAD_ERR_NO_FILE) {
    $errors["photo"] = "Загрузите фотографию";
} elseif ($file["error"] === UPLOAD_ERR_INI_SIZE || $file["error"] === UPLOAD_ERR_FORM_SIZE
    || $file["size"] > MAX_PHOTO_SIZE) {
    $errors["photo"] = "Максимальный размер файла — 3 Мб";
} elseif ($file["error"] !== UPLOAD_ERR_OK) {
    $errors["photo"] = "Не удалось загрузить файл";
} elseif (finfo_file(finfo_open(FILEINFO_MIME_TYPE), $file["tmp_name"]) !== "image/jpeg"
    || getimagesize($file["tmp_name"]) === false) {
    $errors["photo"] = "Допустимый формат файла — jpg";
}

if (!empty($errors)) {
    sendJson(["errors" => $errors]);
}

$dir = __DIR__ . "/img/uploads";
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}

$fileName = bin2hex(random_bytes(16)) . ".jpg"; // имя генерируем сами, имя от пользователя не берём
if (!move_uploaded_file($file["tmp_name"], $dir . "/" . $fileName)) {
    sendJson(["errors" => ["photo" => "Не удалось сохранить файл"]]);
}

$path = "img/uploads/" . $fileName;
$userId = (int) $_SESSION["userId"];

$sql = "insert into photo (user_id, title, path) values (:user_id, :title, :path)";
$result = $pdo->prepare($sql);
$result->bindParam(":user_id", $userId, PDO::PARAM_INT);
$result->bindParam(":title", $description);
$result->bindParam(":path", $path);
$result->execute();

sendJson(["success" => true, "id" => (int) $pdo->lastInsertId()]);