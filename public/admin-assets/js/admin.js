(function () {
  'use strict';

  document.querySelectorAll('[data-pokaz-haslo]').forEach(function (button) {
    button.addEventListener('click', function () {
      var input = document.getElementById(button.dataset.pokazHaslo);
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      button.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
    });
  });
})();
