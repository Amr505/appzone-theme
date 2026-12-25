(function () {
  'use strict';

  var storageKey = 'appzone-theme-preference';
  var root = document.documentElement;

  function readPreference() {
    try {
      var value = window.localStorage.getItem(storageKey);
      return value === 'dark' || value === 'light' ? value : 'light';
    } catch (error) {
      return 'light';
    }
  }

  function applyTheme(theme) {
    var selected = theme === 'dark' ? 'dark' : 'light';
    root.setAttribute('data-appzone-theme', selected);
    var button = document.querySelector('.appzone-theme-toggle');
    if (button) {
      var dark = selected === 'dark';
      button.setAttribute('aria-pressed', dark ? 'true' : 'false');
      button.setAttribute('aria-label', dark ? 'تفعيل الوضع الفاتح' : 'تفعيل الوضع الليلي');
      button.innerHTML = dark
        ? '<span aria-hidden="true">☀</span><span>الوضع الفاتح</span>'
        : '<span aria-hidden="true">☾</span><span>الوضع الليلي</span>';
    }
  }

  function savePreference(theme) {
    try { window.localStorage.setItem(storageKey, theme); } catch (error) {}
  }

  function addToggle() {
    var host = document.querySelector('.primary-menu .nav-left');
    if (!host || document.querySelector('.appzone-theme-toggle')) return;

    var button = document.createElement('button');
    button.type = 'button';
    button.className = 'appzone-theme-toggle';
    button.addEventListener('click', function () {
      var next = root.getAttribute('data-appzone-theme') === 'dark' ? 'light' : 'dark';
      savePreference(next);
      applyTheme(next);
    });
    host.appendChild(button);
    applyTheme(readPreference());
  }

  applyTheme(readPreference());
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', addToggle, { once: true });
  } else {
    addToggle();
  }
}());
