<?php
require __DIR__ . "/common.php";

if (!$authUser) {
    header("Location: index.php");
    exit;
}

$pageTitle = "Новая фотография — Фотогалерея";

require __DIR__ . "/header.php";
?>
    <main>
      <form class="compose" id="photo-form" novalidate>
        <div class="compose__side">
          <div class="uploader" id="uploader">
            <label class="uploader__drop" id="uploader-drop" for="photo-file">
              <svg width="20" height="20" aria-hidden="true"><use href="#i-plus"/></svg>
              <span class="uploader__title">Загрузите фотографию</span>
              <span class="uploader__hint">(допустимый формат - jpg, максимальный размер - 3 Мб)</span>
            </label>
            <div class="uploader__preview" id="uploader-preview" hidden>
              <img id="preview-img" alt="Предпросмотр фотографии">
              <button type="button" class="uploader__remove" id="preview-remove" aria-label="Удалить фото">
                <svg width="20" height="20" aria-hidden="true"><use href="#i-trash"/></svg>
              </button>
            </div>
            <input type="file" id="photo-file" name="photo" accept=".jpg,.jpeg,image/jpeg" hidden>
          </div>
          <p class="compose__error" id="uploader-error" role="alert" hidden></p>
        </div>

        <div class="compose__main">
          <textarea class="compose__desc" id="photo-desc" name="description" rows="1" maxlength="200" placeholder="Описание" aria-label="Описание"></textarea>
          <p class="compose__error" id="desc-error" role="alert" hidden></p>

          <div class="compose__actions">
            <button type="submit" class="btn btn--primary" id="publish-btn" disabled>
              <span class="spinner" aria-hidden="true"></span>
              Опубликовать фотографию
            </button>
            <p class="form__note form__note--inline">
              <svg width="20" height="20" aria-hidden="true"><use href="#i-info"/></svg>
              Все поля обязательны для заполнения
            </p>
          </div>
        </div>
      </form>
    </main>

    <div class="modal" id="done-modal" aria-hidden="true">
      <div class="modal__dialog toast" role="status">
        <svg class="toast__icon" width="30" height="30" viewBox="0 0 30 30" aria-hidden="true"><circle cx="15" cy="15" r="15" fill="#9747FF"/><path d="M10 15.5l3 3 7-7" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="miter" fill="none"/></svg>
        <p class="toast__text">Ваша фотография опубликована</p>
      </div>
    </div>
<?php require __DIR__ . "/footer.php"; ?>  