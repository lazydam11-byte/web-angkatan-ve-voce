document.querySelector('.burger')?.addEventListener('click', () => document.querySelector('.links').classList.toggle('open'));

const all = document.getElementById('check-all');
const boxes = [...document.querySelectorAll('input[name="kategori[]"]')];
all?.addEventListener('change', () => boxes.forEach(box => box.checked = all.checked));
boxes.forEach(box => box.addEventListener('change', () => all.checked = boxes.every(b => b.checked)));

document.querySelectorAll('textarea').forEach(area => area.addEventListener('input', () => {
    area.style.height = 'auto';
    area.style.height = area.scrollHeight + 2 + 'px';
}));

const bar = document.querySelector('.filterbar');
if (bar) {
    let last = window.scrollY;
    const setTop = () => document.documentElement.style.setProperty('--nav-h', document.querySelector('.nav').offsetHeight + 'px');
    setTop();
    window.addEventListener('resize', setTop);
    window.addEventListener('scroll', () => {
        bar.classList.toggle('hide', window.scrollY > last && window.scrollY > 150);
        last = window.scrollY;
    }, { passive: true });
}
