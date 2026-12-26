(function () {
  const timer = document.getElementById('examTimer');
  const timerValue = document.getElementById('examTimerValue');
  const finishForm = document.getElementById('examFinishForm');
  const answerForm = document.getElementById('examAnswerForm');
  const directionInput = document.getElementById('examDirection');
  const finishFlag = document.getElementById('examFinishFlag');
  const finishButton = document.getElementById('examFinishButton');

  function confirmFinish() {
    const unanswered = document.querySelectorAll('.exam-dot.is-empty').length;
    return unanswered === 0 || window.confirm('Имате неодговорени прашања. Дали сакате да го предадете тестот?');
  }

  if (answerForm && directionInput) {
    answerForm.querySelectorAll('[data-direction]').forEach(function (button) {
      button.addEventListener('click', function () {
        directionInput.value = button.getAttribute('data-direction') || 'stay';
        if (finishFlag) {
          finishFlag.value = '0';
        }
      });
    });
  }

  if (finishButton && finishFlag) {
    finishButton.addEventListener('click', function (event) {
      if (!confirmFinish()) {
        event.preventDefault();
        return;
      }
      finishFlag.value = '1';
    });
  }

  document.querySelectorAll('.exam-dot').forEach(function (dot) {
    dot.addEventListener('click', function (event) {
      if (!answerForm || !directionInput) {
        return;
      }

      event.preventDefault();
      directionInput.value = 'goto';
      document.getElementById('examGoto').value = dot.getAttribute('data-position') || '1';
      if (finishFlag) {
        finishFlag.value = '0';
      }
      answerForm.submit();
    });
  });

  if (!timer || !timerValue) {
    return;
  }

  const expiresAt = Date.parse(timer.getAttribute('data-expires') || '');

  function tick() {
    const remaining = Math.max(0, expiresAt - Date.now());
    const totalSeconds = Math.floor(remaining / 1000);
    const minutes = String(Math.floor(totalSeconds / 60)).padStart(2, '0');
    const seconds = String(totalSeconds % 60).padStart(2, '0');
    timerValue.textContent = minutes + ':' + seconds;
    timer.classList.toggle('is-low', totalSeconds <= 60);

    if (remaining <= 0) {
      if (answerForm && finishFlag) {
        finishFlag.value = '1';
        answerForm.submit();
      } else if (finishForm) {
        finishForm.submit();
      }
      return;
    }

    window.setTimeout(tick, 250);
  }

  tick();
})();
