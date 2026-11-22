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

forms.register.addEventListener('submit', (e) => {
  e.preventDefault();
  if (!agree.checked || !validateForm(forms.register)) return;
  console.log('Регистрация:', collectData(forms.register));
});

forms.login.addEventListener('submit', (e) => {
  e.preventDefault();
  if (!validateForm(forms.login)) return;
  console.log('Авторизация:', collectData(forms.login));
})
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