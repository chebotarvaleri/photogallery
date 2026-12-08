<?php
session_start();

const PAGE_SIZE = 8;

const MONTHS = [
    "января", "февраля", "марта", "апреля", "мая", "июня",
    "июля", "августа", "сентября", "октября", "ноября", "декабря",
];

const MONTHS_TITLE = [
    "Январь", "Февраль", "Март", "Апрель", "Май", "Июнь",
    "Июль", "Август", "Сентябрь", "Октябрь", "Ноябрь", "Декабрь",
];

$authUser = null;
if (isset($_SESSION["userId"])) {
    $authUser = [
        "id" => (int) $_SESSION["userId"],
        "name" => $_SESSION["userName"],
        "role" => $_SESSION["userRole"] ?? "user",
    ];
}
function sendJson(array $data): void
{
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function requirePost(): void
{
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        sendJson(["errors" => ["form" => "Метод не поддерживается"]]);
    }
}

function requireAuthJson(): void
{
    if (!isset($_SESSION["userId"])) {
        sendJson(["errors" => ["form" => "Войдите, чтобы выполнить это действие"]]);
    }
}

function loginUser(int $id, string $name, string $role): void
{
    session_regenerate_id(true);
    $_SESSION["userId"] = $id;
    $_SESSION["userName"] = $name;
    $_SESSION["userRole"] = $role;
}

function formatDate(string $date, bool $withYear = false): string
{
    $time = strtotime($date);
    $text = date("j", $time) . " " . MONTHS[(int) date("n", $time) - 1];

    if ($withYear && date("Y", $time) !== date("Y")) {
        $text .= " " . date("Y", $time);
    }

    return $text;
}

function formatMonthTitle(string $date): string
{
    $time = strtotime($date);

    return MONTHS_TITLE[(int) date("n", $time) - 1] . ", " . date("Y", $time);
}

function pluralize(int $number, array $words): string
{
    if ($number % 10 === 1 && $number % 100 !== 11) {
        return $words[0];
    }

    if ($number % 10 >= 2 && $number % 10 <= 4 && ($number % 100 < 10 || $number % 100 >= 20)) {
        return $words[1];
    }

    return $words[2];
}