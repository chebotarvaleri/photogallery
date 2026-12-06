'use strict';

const $ = (sel, root = document) => root.querySelector(sel);

/* =====================================================================
   Модальное окно: вход / регистрация
   ===================================================================== */
const modal = $('#auth-modal');
const forms = { register: $('#register-form'), login: $('#login-form') };
const tabButtons = modal.querySelectorAll('[data-tab]');
let lastFocused = null;

function switchTab(name) {
  Object.entries(forms).forEach(([key, form]) => { form.hidden = key !== name; });
  tabButtons.forEach((btn) => {
    const active = btn.dataset.tab === name;
    btn.classList.toggle('is-active', active);
    btn.setAttribute('aria-selected', String(active));
  });
}
function openModal(name) {
  lastFocused = document.activeElement;
  switchTab(name);
  modal.classList.add('is-open');
  modal.setAttribute('aria-hidden', 'false');
  document.body.classList.add('no-scroll');
  setTimeout(() => forms[name].querySelector('input').focus(), 260);
}
function closeModal() {
  modal.classList.remove('is-open');
  modal.setAttribute('aria-hidden', 'true');
  document.body.classList.remove('no-scroll');
  if (lastFocused && lastFocused.focus) lastFocused.focus();
}

modal.querySelectorAll('[data-close-modal]').forEach((b) => b.addEventListener('click', closeModal));
tabButtons.forEach((btn) => btn.addEventListener('click', () => switchTab(btn.dataset.tab)));
modal.addEventListener('mousedown', (e) => { if (e.target === modal) closeModal(); });
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
});

document.addEventListener('click', (e) => {
  const opener = e.target.closest('[data-open-modal]');
  if (opener) { e.preventDefault(); openModal(opener.dataset.openModal); }
});

/* ---------- валидация (Constraint Validation API) ---------- */
const rules = {
  name(v) {
    if (!v.trim()) return 'Введите имя';
    if (!/^[А-Яа-яЁё\s-]+$/.test(v)) return 'Только русские буквы, пробелы и дефисы';
    return '';
  },
  email(v) {
    if (!v.trim()) return 'Введите email';
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v)) return 'Введите корректный email';
    return '';
  },
  phone(v) {
    if (!v.trim()) return 'Введите телефон';
    if (!/^[+\d\s()-]+$/.test(v)) return 'Недопустимые символы в номере';
    if (!/^[78]9\d{9}$/.test(v.replace(/\D/g, ''))) return 'Введите мобильный номер, например +7 912 345-67-89';
    return '';
  },
  password(v) {
    if (!v) return 'Введите пароль';
    if (v.length < 6) return 'Минимум 6 символов';
    if (/^\d+$/.test(v)) return 'Пароль не может состоять только из цифр';
    return '';
  },
  confirm(v, form) {
    if (!v) return 'Повторите пароль';
    return v === form.elements.password.value ? '' : 'Пароли не совпадают';
  },
  'login-password'(v) { return v ? '' : 'Введите пароль'; },
};

function setFieldError(input, message) {
  input.setCustomValidity(message);
  const field = input.closest('.field');
  field.classList.toggle('is-invalid', Boolean(message));
  field.querySelector('.field__error').textContent = message;
}
function validateField(input) {
  setFieldError(input, rules[input.dataset.rule](input.value, input.form));
  return input.validity.valid;
}
function validateForm(form) {
  let first = null;
  form.querySelectorAll('[data-rule]').forEach((i) => { if (!validateField(i) && !first) first = i; });
  if (first) first.focus();
  return !first;
}
function showAlert(form, message) {
  const box = form.querySelector('.form__alert');
  box.textContent = message || '';
  box.hidden = !message;
}

Object.values(forms).forEach((form) => {
  form.querySelectorAll('[data-rule]').forEach((input) => {
    input.addEventListener('blur', () => { if (input.value) validateField(input); });
    input.addEventListener('input', () => {
      showAlert(form, '');
      if (input.closest('.field').classList.contains('is-invalid')) validateField(input);
      if (input.dataset.rule === 'password' && form.elements.passwordConfirm.value) {
validateField(form.elements.passwordConfirm);
      }
    });
  });
});

const agree = $('#reg-agree');
agree.addEventListener('change', () => { $('#reg-submit').disabled = !agree.checked; });

const loginSubmit = forms.login.querySelector('.form__submit');
const loginInputs = Array.from(forms.login.querySelectorAll('.field__input'));
const syncLoginButton = () => { loginSubmit.disabled = !loginInputs.every((i) => i.value.trim() !== ''); };
loginInputs.forEach((i) => i.addEventListener('input', syncLoginButton));
syncLoginButton();

function collectData(form) {
  const data = Object.fromEntries(new FormData(form).entries());
  if ('agree' in data) data.agree = true;
  return data;
}

/* ---------- отправка форм на сервер ---------- */
function showErrors(form, errors) {
  let formMessage = '';
  Object.entries(errors).forEach(([name, message]) => {
    const input = form.elements[name];
    if (input && input.closest('.field')) {
      setFieldError(input, message);
    } else {
      formMessage = message;
    }
  });
  showAlert(form, formMessage);

  const firstInvalid = form.querySelector('.is-invalid .field__input');
  if (firstInvalid) firstInvalid.focus();
}

async function submitAuthForm(form, url) {
  const button = form.querySelector('.form__submit');
  button.disabled = true;
  try {
    const response = await fetch(url, { method: 'POST', body: new FormData(form) });
    const result = await response.json();

    if (result.errors) {
      showErrors(form, result.errors);
    } else {
      location.reload();   // сессия создана: страница перерисуется для авторизованного
    }
  } catch (error) {
    console.log(error);
    showAlert(form, 'Не удалось отправить данные, попробуйте позже');
  } finally {
    button.disabled = false;
  }
}

forms.register.addEventListener('submit', (e) => {
  e.preventDefault();
  if (!agree.checked || !validateForm(forms.register)) return;
  submitAuthForm(forms.register, 'register.php');
});

forms.login.addEventListener('submit', (e) => {
  e.preventDefault();
  if (!validateForm(forms.login)) return;
  submitAuthForm(forms.login, 'login.php');
});

const cards = $('#cards');
const showMore = $('#show-more');

if (cards && showMore) {
showMore.addEventListener('click', async () => {
const items = cards.querySelectorAll('.card');
const lastId = items[items.length - 1].dataset.id;

showMore.disabled = true;
try {
  const response = await fetch('load-more.php?last_id=' + encodeURIComponent(lastId));
  if (!response.ok) throw new Error('HTTP ' + response.status);

  cards.insertAdjacentHTML('beforeend', await response.text());
  showMore.hidden = response.headers.get('X-Has-More') !== '1';
} catch (error) {
  console.error('Не удалось загрузить фотографии:', error);
} finally {
  showMore.disabled = false;
}
});
}
/* =====================================================================
   Оценка фотографии (страница material.php)
   ===================================================================== */
const rateForm = $('#rate-form');

if (rateForm) {
  const stars = Array.from(rateForm.querySelectorAll('.star'));
  const ratingInput = rateForm.elements.rating;
  const rateError = $('.panel__error', rateForm);
  const rateButton = $('.btn--rate', rateForm);

  const paint = (value) => stars.forEach((s) => s.classList.toggle('is-on', Number(s.dataset.value) <= value));

  stars.forEach((star) => {
    star.addEventListener('click', () => {
      ratingInput.value = star.dataset.value;
      rateError.hidden = true;
      rateButton.disabled = false;
      paint(Number(ratingInput.value));
    });
    star.addEventListener('mouseenter', () => paint(Number(star.dataset.value)));
  });
  $('.stars', rateForm).addEventListener('mouseleave', () => paint(Number(ratingInput.value) || 0));

  rateForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!ratingInput.value) { rateError.hidden = false; return; }

    rateButton.disabled = true;
    rateButton.classList.add('is-loading');
    try {
      const response = await fetch('rate.php', { method: 'POST', body: new FormData(rateForm) });
      const result = await response.json();

      if (result.errors) {
        rateError.textContent = result.errors.form || 'Не удалось сохранить оценку';
        rateError.hidden = false;
        rateButton.disabled = false;
        rateButton.classList.remove('is-loading');
        return;
      }
      location.reload();
    } catch (error) {
      console.log(error);
      rateError.textContent = 'Не удалось сохранить оценку';
      rateError.hidden = false;
      rateButton.disabled = false;
      rateButton.classList.remove('is-loading');
    }
  });
}

/* =====================================================================
   Добавление фотографии (страница add-photo.php)
   ===================================================================== */
const photoForm = $('#photo-form');

if (photoForm) {
  const MAX_PHOTO_SIZE = 3 * 1024 * 1024;
  const desc = $('#photo-desc');
  const fileInput = $('#photo-file');
  const uploader = $('#uploader');
  const drop = $('#uploader-drop');
  const preview = $('#uploader-preview');
  const previewImg = $('#preview-img');
  const fileError = $('#uploader-error');
  const descError = $('#desc-error');
  const publish = $('#publish-btn');
  let file = null;

  const setError = (box, message) => { box.textContent = message; box.hidden = !message; };
  const updateButton = () => { publish.disabled = !(desc.value.trim() && file); };
  const autosize = () => { desc.style.height = 'auto'; desc.style.height = desc.scrollHeight + 'px'; };

  function clearFile() {
    if (previewImg.src) URL.revokeObjectURL(previewImg.src);
    file = null;
    preview.hidden = true;
    drop.hidden = false;
    previewImg.removeAttribute('src');
    updateButton();
  }

  function setFile(f) {
    setError(fileError, '');
    if (f.type !== 'image/jpeg') { setError(fileError, 'Допустимый формат файла — jpg'); return; }
    if (f.size > MAX_PHOTO_SIZE) { setError(fileError, 'Максимальный размер файла — 3 Мб'); return; }
    clearFile();
    file = f;
    previewImg.src = URL.createObjectURL(f);
    preview.hidden = false;
    drop.hidden = true;
    updateButton();
  }

  desc.addEventListener('input', () => { setError(descError, ''); autosize(); updateButton(); });
  desc.addEventListener('keydown', (e) => { if (e.key === 'Enter') e.preventDefault(); });
  fileInput.addEventListener('change', () => {
    if (fileInput.files[0]) setFile(fileInput.files[0]);
    fileInput.value = '';
  });
  $('#preview-remove').addEventListener('click', () => { clearFile(); setError(fileError, ''); });

  ['dragenter', 'dragover'].forEach((t) => uploader.addEventListener(t, (e) => {
    e.preventDefault();
    uploader.classList.add('is-dragover');
  }));
  ['dragleave', 'drop'].forEach((t) => uploader.addEventListener(t, (e) => {
    e.preventDefault();
    uploader.classList.remove('is-dragover');
  }));
  uploader.addEventListener('drop', (e) => {
    if (e.dataTransfer.files[0]) setFile(e.dataTransfer.files[0]);
  });

  photoForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const text = desc.value.trim();
    setError(descError, text ? '' : 'Введите описание');
    if (!file) setError(fileError, 'Загрузите фотографию');
    if (!text || !file) return;

    const data = new FormData();
    data.append('photo', file);
    data.append('description', text);

    publish.disabled = true;
    publish.classList.add('is-loading');
    try {
      const response = await fetch('save-photo.php', { method: 'POST', body: data });
      const result = await response.json();

      if (result.errors) {
        setError(fileError, result.errors.photo || result.errors.form || '');
        setError(descError, result.errors.description || '');
        updateButton();
        return;
      }

      const done = $('#done-modal');
      done.classList.add('is-open');
      done.setAttribute('aria-hidden', 'false');
      setTimeout(() => { location.href = 'material.php?id=' + result.id; }, 1600);
    } catch (error) {
      console.log(error);
      setError(fileError, 'Не удалось отправить фотографию, попробуйте позже');
      updateButton();
    } finally {
      publish.classList.remove('is-loading');
    }
  });

  autosize();
}