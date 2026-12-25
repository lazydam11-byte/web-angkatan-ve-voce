(() => {
  const $ = (s) => document.querySelector(s);

  const robot = $('#robot');
  const eyes = $('#eyes');
  const bubble = $('#bubble');
  const bubbleText = $('#bubbleText');
  const meter = $('#meter');
  const meterBars = meter ? [...meter.children] : [];
  const panelLabel = $('#panelLabel');
  const form = $('#form');
  const nameI = $('#name'); // opsional: hanya ada di halaman Register
  const emailI = $('#email');
  const passI = $('#password');
  const peekBtn = $('#togglePass');
  const btn = $('#loginBtn');
  const head3d = document.querySelector('.head3d');

  if (!robot || !form || !emailI || !passI || !btn) return;

  const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
  let lastSaid = bubbleText ? bubbleText.textContent.trim() : '';

  const pick = (arr) => arr[Math.floor(Math.random() * arr.length)];

  function setMood(mood) {
    robot.dataset.mood = mood;
  }

  function say(text) {
    if (!bubbleText || !bubble || text === lastSaid) return;
    lastSaid = text;
    bubbleText.textContent = text;
    bubble.classList.remove('pop');
    void bubble.offsetWidth;
    bubble.classList.add('pop');
  }

  function look(x, y) {
    if (eyes) {
      eyes.style.setProperty('--lx', `${x}px`);
      eyes.style.setProperty('--ly', `${y}px`);
    }
  }

  function tilt(ry, rx) {
    if (head3d) {
      head3d.style.setProperty('--ry', `${ry}deg`);
      head3d.style.setProperty('--rx', `${rx}deg`);
    }
  }

  function followTyping(input) {
    const ratio = Math.min(input.value.length / 22, 1);
    look(-6 + 12 * ratio, 5);
    tilt(-5 + 10 * ratio, -8);
  }

  function turnAway(on) {
    robot.classList.toggle('is-turned', on);
  }

  // Jika halaman di-load dengan error dari Laravel, goyangkan card
  if (robot.dataset.mood === 'error') {
    form.classList.add('shake');
  }

  if (nameI) {
    nameI.addEventListener('focus', () => {
      turnAway(false);
      setMood('watching');
      say(pick(['A visitor. State your name.', "Typing detected. Go on, I'm watching."]));
      followTyping(nameI);
    });

    nameI.addEventListener('input', () => {
      followTyping(nameI);
      const v = nameI.value.trim();
      if (v.length >= 2) say(`${v}. Solid name. Filed forever.`);
      else if (v.length === 0) say("Deleted. I've already forgotten it. Mostly.");
    });
  }

  emailI.addEventListener('focus', () => {
    turnAway(false);
    setMood('watching');
    say("Email next. I don't do spam — I don't even have an inbox.");
    followTyping(emailI);
  });

  emailI.addEventListener('input', () => {
    followTyping(emailI);
    if (EMAIL_RE.test(emailI.value.trim())) {
      setMood('happy');
      say(pick(['Now that is a proper email. Respect.', 'Valid address detected. Quietly delighted.']));
    } else {
      setMood('watching');
      if (emailI.value.includes('@')) say('Close. My sensors say: not yet.');
    }
  });

  passI.addEventListener('focus', () => {
    setMood('shy');
    turnAway(true);
    look(0, 0);
    tilt(0, 0);
    say('A secret? Say no more. *turns around*');
    if (panelLabel) panelLabel.textContent = 'NOT LOOKING';
  });

  passI.addEventListener('blur', (e) => {
    if (e.relatedTarget === peekBtn) return;
    turnAway(false);
  });

  passI.addEventListener('input', () => {
    const v = passI.value;
    let score = 0;
    if (v.length >= 8) score++;
    if (/[a-z]/.test(v) && /[A-Z]/.test(v)) score++;
    if (/\d/.test(v)) score++;
    if (/[^a-zA-Z0-9]/.test(v)) score++;
    if (v.length > 0 && score === 0) score = 1;

    if (meter) meter.dataset.lvl = score;
    meterBars.forEach((bar, i) => bar.classList.toggle('on', i < score));
    if (panelLabel) {
      panelLabel.textContent = v.length === 0
        ? 'NOT LOOKING'
        : ['NOT LOOKING', 'TOO SHORT', 'GETTING THERE', 'STRONG', 'FORT KNOX'][score];
    }
  });

  if (peekBtn) {
    peekBtn.addEventListener('click', () => {
      const show = passI.type === 'password';
      passI.type = show ? 'text' : 'password';
      peekBtn.setAttribute('aria-pressed', String(show));
      peekBtn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
      if (show) say("Revealing it? Good thing I'm facing the wall.");
      passI.focus();
    });
  }

  function hype(on) {
    if (on && robot.classList.contains('is-pressed')) return;
    robot.classList.toggle('is-hyped', on);
    if (on) {
      turnAway(false);
      setMood('excited');
      say(pick(['Ooh. Do it. Press it.', 'This is my favorite part.']));
    } else {
      setMood('idle');
      say('The button misses you already.');
    }
  }

  btn.addEventListener('mouseenter', () => hype(true));
  btn.addEventListener('mouseleave', () => hype(false));
  btn.addEventListener('focus', () => hype(true));
  btn.addEventListener('blur', () => hype(false));

  let pressTimer;
  btn.addEventListener('pointerdown', () => {
    clearTimeout(pressTimer);
    robot.classList.add('is-pressed');
    robot.dataset.mood = 'pressed';
    say(pick(["Ahh. That's the stuff.", 'Mmm. Satisfying.', 'Beep. Do that again.']));
  });

  function releasePress() {
    clearTimeout(pressTimer);
    pressTimer = setTimeout(() => {
      robot.classList.remove('is-pressed');
      if (robot.dataset.mood === 'pressed') {
        robot.dataset.mood = 'excited';
      }
    }, 340);
  }

  btn.addEventListener('pointerup', releasePress);
  btn.addEventListener('pointercancel', releasePress);
  btn.addEventListener('pointerleave', () => {
    if (robot.classList.contains('is-pressed')) releasePress();
  });

  // Validasi ringan saja; jika valid, biarkan form benar-benar POST ke Laravel
  form.addEventListener('submit', (e) => {
    const complaints = [];
    if (nameI && !nameI.value.trim()) complaints.push(["Still don't know your name.", nameI]);
    else if (!EMAIL_RE.test(emailI.value.trim())) complaints.push(["That email isn't a real place.", emailI]);
    else if (!passI.value) complaints.push(['A password would help.', passI]);

    if (complaints.length) {
      e.preventDefault();
      const [msg, field] = complaints[0];
      say(msg);
      setMood('watching');
      form.classList.remove('shake');
      void form.offsetWidth;
      form.classList.add('shake');
      field.focus();
    }
  });

  (function blinkLoop() {
    setTimeout(() => {
      if (!robot.classList.contains('is-turned') && eyes) {
        eyes.classList.add('blink');
        setTimeout(() => eyes.classList.remove('blink'), 150);
      }
      blinkLoop();
    }, 2600 + Math.random() * 2600);
  })();

  let rafPending = false;
  document.addEventListener('mousemove', (e) => {
    const active = document.activeElement;
    if (active && active.tagName === 'INPUT') return;
    if (rafPending) return;
    rafPending = true;
    requestAnimationFrame(() => {
      rafPending = false;
      const rect = robot.getBoundingClientRect();
      const cx = rect.left + rect.width / 2;
      const cy = rect.top + rect.height / 2;
      const dx = Math.max(-1, Math.min(1, (e.clientX - cx) / 260));
      const dy = Math.max(-1, Math.min(1, (e.clientY - cy) / 260));
      look(dx * 7, dy * 6);
      if (!robot.classList.contains('is-turned')) tilt(dx * 12, -dy * 9);
    });
  });
})();