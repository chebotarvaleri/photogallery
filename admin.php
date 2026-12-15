
<?php
require __DIR__ . "/common.php";
require __DIR__ . "/db.php";

const ADMIN_TABLES = [
    "photo" => [
        "title" => "Фотографии",
        "adminOnly" => false,
        "columns" => [
            "user_id" => ["label" => "ID автора", "type" => "int"],
            "title" => ["label" => "Описание", "type" => "text", "max" => 200],
            "path" => ["label" => "Файл", "type" => "text", "max" => 255],
        ],
    ],
    "rating" => [
        "title" => "Оценки",
        "adminOnly" => false,
        "columns" => [
            "photo_id" => ["label" => "ID фотографии", "type" => "int"],
            "user_id" => ["label" => "ID пользователя", "type" => "int"],
            "value" => ["label" => "Оценка 1-5", "type" => "int", "min" => 1, "max" => 5],
        ],
    ],
    "gallery_user" => [
        "title" => "Пользователи",
        "adminOnly" => true,
        "columns" => [
            "name" => ["label" => "Имя", "type" => "text", "max" => 100],
            "email" => ["label" => "Email", "type" => "email"],
            "phone" => ["label" => "Телефон", "type" => "text", "max" => 20],
            "role_id" => ["label" => "ID роли", "type" => "int", "min" => 1, "max" => 255],
        ],
    ],
    "role" => [
        "title" => "Роли",
        "adminOnly" => true,
        "columns" => [
            "name" => ["label" => "Код роли", "type" => "text", "max" => 50],
            "title" => ["label" => "Название", "type" => "text", "max" => 100],
        ],
    ],
];

if (!$authUser) {
    header("Location: index.php");
    exit;
}

// Проверяем роль пользователя в базе данных
$sql = "
    SELECT r.name
    FROM gallery_user u
    INNER JOIN role r ON r.id = u.role_id
    WHERE u.id = :id
";

$result = $pdo->prepare($sql);
$result->bindParam(":id", $authUser["id"], PDO::PARAM_INT);
$result->execute();

$role = $result->fetchColumn();

if ($role !== "admin" && $role !== "moderator") {
    http_response_code(403);
    die("Доступ запрещён");
}

// Таблицы, доступные этой роли
$tables = array_filter(
    ADMIN_TABLES,
    fn ($config) => $role === "admin" || !$config["adminOnly"]
);

// Обработка POST-запросов
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $table = (string) ($_POST["table"] ?? "");
    $action = (string) ($_POST["action"] ?? "");
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

    $message = [
        "type" => "error",
        "text" => "Неверный запрос"
    ];

    if (isset($tables[$table]) && $id && $id > 0) {
        $columns = $tables[$table]["columns"];

        // Запрещаем изменять и удалять самого себя
        if (
            $table === "gallery_user" &&
            $id === $authUser["id"] &&
            ($action === "delete" || $action === "update")
        ) {
            $message["text"] = "Нельзя изменять или удалять самого себя";

        // Смена пароля пользователя
        } elseif ($action === "change_password") {

            // Менять пароли может только администратор
            if ($role !== "admin" || $table !== "gallery_user") {
                http_response_code(403);
                die("Недостаточно прав");

            } else {
                $newPassword = (string) ($_POST["new_password"] ?? "");

                if (mb_strlen($newPassword) < 8) {
                    $message["text"] = "Пароль должен содержать минимум 8 символов";

                } else {
                    $passwordHash = password_hash(
                        $newPassword,
                        PASSWORD_DEFAULT
                    );

                    $result = $pdo->prepare(
                        "UPDATE gallery_user
                         SET password_hash = :password_hash
                         WHERE id = :id"
                    );

                    $result->execute([
                        "password_hash" => $passwordHash,
                        "id" => $id
                    ]);

                    $message = [
                        "type" => "ok",
                        "text" => "Пароль пользователя изменён"
                    ];
                }
            }

        // Удаление записи
        } elseif ($action === "delete") {

            if ($table === "gallery_user") {
                $sql = "
                    SELECT r.name
                    FROM gallery_user u
                    INNER JOIN role r ON r.id = u.role_id
                    WHERE u.id = :id
                ";

                $result = $pdo->prepare($sql);
                $result->execute(["id" => $id]);

                $userRole = $result->fetchColumn();

                if ($userRole === "admin") {
                    $sql = "
                        SELECT COUNT(*)
                        FROM gallery_user u
                        INNER JOIN role r ON r.id = u.role_id
                        WHERE r.name = 'admin'
                    ";

                    $adminCount = (int) $pdo->query($sql)->fetchColumn();

                    if ($adminCount <= 1) {
                        $message["text"] = "Нельзя удалить последнего администратора";

                    } else {
                        $result = $pdo->prepare(
                            "DELETE FROM gallery_user WHERE id = :id"
                        );

                        $result->execute(["id" => $id]);

                        $message = [
                            "type" => "ok",
                            "text" => "Запись удалена"
                        ];
                    }

                } else {
                    $result = $pdo->prepare(
                        "DELETE FROM gallery_user WHERE id = :id"
                    );

                    $result->execute(["id" => $id]);

                    $message = [
                        "type" => "ok",
                        "text" => "Запись удалена"
                    ];
                }

            } else {
                $result = $pdo->prepare(
                    "DELETE FROM {$table} WHERE id = :id"
                );

                $result->execute(["id" => $id]);

                $message = [
                    "type" => "ok",
                    "text" => "Запись удалена"
                ];
            }

        // Изменение записи
        } elseif ($action === "update") {

            $values = [];
            $errors = [];

            // Получаем старый путь к фотографии
            $currentPhotoPath = "";

            if ($table === "photo") {
                $result = $pdo->prepare(
                    "SELECT path FROM photo WHERE id = :id"
                );

                $result->execute(["id" => $id]);
                $currentPhotoPath = (string) $result->fetchColumn();
            }

            // Проверяем значения полей
            foreach ($columns as $name => $rule) {

                // Для поля path пока сохраняем старый путь
                if ($table === "photo" && $name === "path") {
                    $values[$name] = $currentPhotoPath;
                    continue;
                }

                $value = trim((string) ($_POST[$name] ?? ""));

                if ($rule["type"] === "int") {
                    $options = [
                        "min_range" => $rule["min"] ?? 1,
                        "max_range" => $rule["max"] ?? 4294967295
                    ];

                    $value = filter_var(
                        $value,
                        FILTER_VALIDATE_INT,
                        ["options" => $options]
                    );

                    if ($value === false) {
                        $errors[] = $rule["label"] . ": введите целое число";
                    }

                } elseif ($rule["type"] === "email") {
                    if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                        $errors[] = $rule["label"] . ": введите корректный email";
                    }

                } elseif (
                    $value === "" ||
                    mb_strlen($value) > ($rule["max"] ?? 255)
                ) {
                    $errors[] = $rule["label"] .
                        ": не пусто и не длиннее " .
                        ($rule["max"] ?? 255) . " символов";
                }

                $values[$name] = $value;
            }

            if (!empty($errors)) {
                $message["text"] = implode("; ", $errors);

            } else {

                $uploadError = false;
                $newFilePath = null;

                // Проверяем, выбрал ли пользователь новый файл
                if (
                    $table === "photo" &&
                    isset($_FILES["photo_file"]) &&
                    $_FILES["photo_file"]["error"] !== UPLOAD_ERR_NO_FILE
                ) {
                    $file = $_FILES["photo_file"];

                    // Проверяем ошибку загрузки
                    if ($file["error"] !== UPLOAD_ERR_OK) {
                        $message["text"] = "Ошибка при загрузке файла";
                        $uploadError = true;

                    // Ограничиваем размер файла 5 МБ
                    } elseif ($file["size"] > 5 * 1024 * 1024) {
                        $message["text"] = "Размер фотографии не должен превышать 5 МБ";
                        $uploadError = true;

                    } else {

                        // Определяем настоящий тип файла
                        $finfo = finfo_open(FILEINFO_MIME_TYPE);
                        $mime = finfo_file($finfo, $file["tmp_name"]);
                        finfo_close($finfo);

                        // Разрешённые форматы
                        $allowedTypes = [
                            "image/jpeg" => "jpg",
                            "image/png" => "png",
                            "image/webp" => "webp",
                            "image/gif" => "gif"
                        ];

                        if (!isset($allowedTypes[$mime])) {
                            $message["text"] =
                                "Можно загружать только JPG, PNG, WEBP и GIF";

                            $uploadError = true;

                        } elseif (getimagesize($file["tmp_name"]) === false) {
                            $message["text"] = "Выбранный файл не является изображением";
                            $uploadError = true;

                        } else {

                            // Папка для фотографий
                            $uploadDir = __DIR__ . "/uploads";

                            // Создаём папку, если её ещё нет
                            if (
                                !is_dir($uploadDir) &&
                                !mkdir($uploadDir, 0775, true) &&
                                !is_dir($uploadDir)
                            ) {
                                $message["text"] =
                                    "Не удалось создать папку для фотографий";

                                $uploadError = true;

                            } else {

                                // Создаём уникальное имя файла
                                $fileName = bin2hex(random_bytes(16))
                                    . "." . $allowedTypes[$mime];

                                $destination = $uploadDir . "/" . $fileName;

                                // Перемещаем файл в папку uploads
                                if (
                                    !move_uploaded_file(
                                        $file["tmp_name"],
                                        $destination
                                    )
                                ) {
                                    $message["text"] =
                                        "Не удалось сохранить фотографию";

                                    $uploadError = true;

                                } else {
                                    $newFilePath = "uploads/" . $fileName;
                                    $values["path"] = $newFilePath;
                                }
                            }
                        }
                    }
                }

                // Если ошибок загрузки нет, обновляем запись
                if (!$uploadError) {

                    $set = implode(
                        ", ",
                        array_map(
                            fn ($name) => "{$name} = :{$name}",
                            array_keys($values)
                        )
                    );

                    $result = $pdo->prepare(
                        "UPDATE {$table} SET {$set} WHERE id = :id"
                    );

                    foreach ($values as $name => $value) {
                        $result->bindValue(":{$name}", $value);
                    }

                    $result->bindValue(":id", $id, PDO::PARAM_INT);

                    try {
                        $result->execute();

                        $message = [
                            "type" => "ok",
                            "text" => "Запись сохранена"
                        ];

                    } catch (PDOException $exception) {

                        // Удаляем новый файл, если запись не обновилась
                        if ($newFilePath !== null) {
                            $newFileFullPath = __DIR__ . "/" . $newFilePath;

                            if (is_file($newFileFullPath)) {
                                unlink($newFileFullPath);
                            }
                        }

                        if ($exception->getCode() !== "23000") {
                            throw $exception;
                        }

                        $message["text"] =
                            "Значение нарушает связи между таблицами или уже занято";
                    }
                }
            }
        }
    }

    $_SESSION["adminMessage"] = $message;

    header(
        "Location: admin.php" .
        (isset($tables[$table]) ? "?table=" . urlencode($table) : "")
    );

    exit;
}

// Выбираем таблицу
$table = (string) ($_GET["table"] ?? array_key_first($tables));

if (!isset($tables[$table])) {
    http_response_code(404);
    die("Таблица не найдена");
}

$columns = $tables[$table]["columns"];

// Получаем записи таблицы
$sql = "
    SELECT id, " . implode(", ", array_keys($columns)) . "
    FROM {$table}
    ORDER BY id
    LIMIT 200
";

$rows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

// Получаем сообщение
$message = $_SESSION["adminMessage"] ?? null;
unset($_SESSION["adminMessage"]);

$pageTitle = "Админка — Фотогалерея";
require __DIR__ . "/header.php";
?>

<main class="admin">
    <h1 class="page-head__title">Админка</h1>

    <nav class="admin__tabs" aria-label="Таблицы">
        <?php foreach ($tables as $key => $config): ?>
            <a
                class="admin__tab<?= $key === $table ? " is-active" : "" ?>"
                href="admin.php?table=<?= urlencode($key) ?>"
            >
                <?= htmlspecialchars($config["title"]) ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <?php if ($message): ?>
        <p class="admin__msg admin__msg--<?= htmlspecialchars($message["type"]) ?>">
            <?= htmlspecialchars($message["text"]) ?>
        </p>
    <?php endif; ?>

    <?php foreach ($rows as $row): ?>

        <form
            class="admin__row"
            method="post"
            action="admin.php"
            enctype="multipart/form-data"
        >
            <input type="hidden" name="table" value="<?= htmlspecialchars($table) ?>">
            <input type="hidden" name="id" value="<?= (int) $row["id"] ?>">

            <span class="admin__id">#<?= (int) $row["id"] ?></span>

            <?php foreach ($columns as $name => $rule): ?>

                <?php if ($table === "photo" && $name === "path"): ?>

                    <div class="admin__photo-edit">

                        <div class="admin__photo-current">
                            <?php if (!empty($row["path"])): ?>
                                <img
                                    src="<?= htmlspecialchars($row["path"]) ?>"
                                    alt="Текущая фотография"
                                    class="admin__photo-preview"
                                >
                            <?php else: ?>
                                <div class="admin__photo-empty">
                                    Нет фотографии
                                </div>
                            <?php endif; ?>
                        </div>

                        <label class="admin__photo-upload">
                            <span class="admin__photo-upload-icon">＋</span>
                            <span>Заменить фотографию</span>

                            <input
                                type="file"
                                name="photo_file"
                                accept="image/jpeg,image/png,image/webp,image/gif"
                                onchange="
                                    this.closest('.admin__photo-edit')
                                        .querySelector('.admin__file-name')
                                        .textContent = this.files[0]
                                            ? this.files[0].name
                                            : 'Новый файл не выбран';
                                "
                            >
                        </label>

                        <span class="admin__file-name">
                            Новый файл не выбран
                        </span>

                    </div>

                <?php else: ?>

                    <input
                        class="admin__input"
                        name="<?= htmlspecialchars($name) ?>"
                        value="<?= htmlspecialchars((string) $row[$name]) ?>"
                        placeholder="<?= htmlspecialchars($rule["label"]) ?>"
                        title="<?= htmlspecialchars($rule["label"]) ?>"
                        required
                    >

                <?php endif; ?>

            <?php endforeach; ?>

            <button
                type="submit"
                name="action"
                value="update"
                class="btn btn--primary"
            >
                Сохранить
            </button>

            <button
    type="submit"
    name="action"
    value="delete"
    class="btn btn--outline admin__delete-btn"
    onclick="return confirm('Удалить запись?')"
>
    <span>Удалить</span>
</button>
        </form>

        <?php if ($role === "admin" && $table === "gallery_user"): ?>

            <form class="admin__row" method="post" action="admin.php">
                <input type="hidden" name="table" value="gallery_user">
                <input type="hidden" name="id" value="<?= (int) $row["id"] ?>">

                <span class="admin__id">Пароль</span>

                <input
                    class="admin__input"
                    type="password"
                    name="new_password"
                    placeholder="Новый пароль"
                    minlength="8"
                    autocomplete="new-password"
                    required
                >

                <button
                    type="submit"
                    name="action"
                    value="change_password"
                    class="btn btn--primary"
                >
                    Изменить
                </button>
            </form>

        <?php endif; ?>

    <?php endforeach; ?>
</main>

<?php require __DIR__ . "/footer.php"; ?>
