import './bootstrap';

window.tog = function (btn) {
    btn.classList.toggle('open');
    const sub = btn.nextElementSibling;
    if (sub) sub.classList.toggle('open');
};

document.addEventListener('DOMContentLoaded', function () {
    const hbg = document.getElementById('hbg');
    const sb = document.getElementById('sb');
    const ov = document.getElementById('ov');
    if (hbg && sb && ov) {
        hbg.addEventListener('click', function () {
            sb.classList.toggle('open');
            ov.classList.toggle('show');
        });
        ov.addEventListener('click', function () {
            sb.classList.remove('open');
            ov.classList.remove('show');
        });
    }
});
