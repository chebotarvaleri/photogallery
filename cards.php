<?php foreach ($photos as $photo): ?>
    <li>
        <article class="card" data-id="<?= $photo['id'] ?>">
            <img class="card__img" src="<?= htmlspecialchars($photo['path']) ?>" alt="" loading="lazy">
            <div class="card__body">
                <h2 class="card__title">
                    <a class="card__link" href="material.php?id=<?= $photo['id'] ?>">
                        <?= htmlspecialchars($photo['title']) ?>
                    </a>
                </h2>
                <p class="card__date">
                    <svg class="card__clock" width="12" height="12" aria-hidden="true"><use href="#i-clock"/></svg>
                    <span class="card__prefix">Добавлено </span><?= formatDate($photo['date_create']) ?>
                </p>
            </div>
        </article>
    </li>
<?php endforeach; ?>
