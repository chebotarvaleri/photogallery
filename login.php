<?php
require __DIR__ . "/common.php";
require __DIR__ . "/db.php";

requirePost();

$email = mb_strtolower(trim($_POST["email"] ?? ""));
$password = $_POST["password"] ?? "";

$errors = [];

if ($email === "") {
    $errors["email"] = "Введите email";
}

if ($password === "") {
    $errors["password"] = "Введите пароль";
}

if (!empty($errors)) {
    sendJson(["errors" => $errors]);
}

$sql = "select u.id, u.name, u.password_hash, r.name as role
    from gallery_user u
    inner join role r on r.id = u.role_id
    where u.email = :email";
$result = $pdo->prepare($sql);
$result->bindParam(":email", $email);
$result->execute();

$user = $result->fetch(PDO::FETCH_ASSOC);

// одно и то же сообщение для "нет такого email" и "неверный пароль"
if (!$user || !password_verify($password, $user["password_hash"])) {
    sendJson(["errors" => ["form" => "Неверный email или пароль"]]);
}

loginUser((int) $user["id"], $user["name"], $user["role"]);

sendJson(["success" => true]);
