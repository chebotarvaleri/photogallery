<?php
require __DIR__ . "/common.php";
require __DIR__ . "/db.php";

requirePost();

$name = trim($_POST["name"] ?? "");
$email = mb_strtolower(trim($_POST["email"] ?? ""));
$phone = trim($_POST["phone"] ?? "");
$password = $_POST["password"] ?? "";
$passwordConfirm = $_POST["passwordConfirm"] ?? "";
$digits = preg_replace("/\D/", "", $phone);

$errors = [];

if ($name === "") {
    $errors["name"] = "Введите имя";
} elseif (mb_strlen($name) > 100 || !preg_match('/^[А-Яа-яЁё\s-]+$/u', $name)) {
    $errors["name"] = "Только русские буквы, пробелы и дефисы";
}

if ($email === "") {
    $errors["email"] = "Введите email";
} elseif (mb_strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Введите корректный email";
}

if ($phone === "") {
    $errors["phone"] = "Введите телефон";
} elseif (!preg_match('/^[+\d\s()-]+$/', $phone) || !preg_match('/^[78]9\d{9}$/', $digits)) {
    $errors["phone"] = "Введите мобильный номер, например +7 912 345-67-89";
}

if ($password === "") {
    $errors["password"] = "Введите пароль";
} elseif (strlen($password) < 6 || strlen($password) > 72) {
    $errors["password"] = "Пароль от 6 до 72 символов";
} elseif (ctype_digit($password)) {
    $errors["password"] = "Пароль не может состоять только из цифр";
}

if ($passwordConfirm === "") {
    $errors["passwordConfirm"] = "Повторите пароль";
} elseif ($passwordConfirm !== $password) {
    $errors["passwordConfirm"] = "Пароли не совпадают";
}

if (empty($_POST["agree"])) {
    $errors["form"] = "Необходимо согласие на обработку персональных данных";
}

// пользователь с таким email уже есть?
if (!isset($errors["email"])) {
    $sql = "select id from gallery_user where email = :email";
    $result = $pdo->prepare($sql);
    $result->bindParam(":email", $email);
    $result->execute();

    if ($result->fetch()) {
        $errors["email"] = "Пользователь с таким email уже зарегистрирован";
    }
}

if (!empty($errors)) {
    sendJson(["errors" => $errors]);
}

$phone = "+7" . substr($digits, 1);
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$sql = "insert into gallery_user (name, email, phone, password_hash)
    values (:name, :email, :phone, :password_hash)";
$result = $pdo->prepare($sql);
$result->bindParam(":name", $name);
$result->bindParam(":email", $email);
$result->bindParam(":phone", $phone);
$result->bindParam(":password_hash", $passwordHash);

try {
    $result->execute();
} catch (PDOException $exception) {
    // две одновременные регистрации с одним email: сработал unique-индекс
    if ($exception->getCode() === "23000") {
        sendJson(["errors" => ["email" => "Пользователь с таким email уже зарегистрирован"]]);
    }
    throw $exception;
}

loginUser((int) $pdo->lastInsertId(), $name, "user");

sendJson(["success" => true]);
