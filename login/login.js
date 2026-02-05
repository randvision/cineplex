
const logregBox = document.querySelector('.logreg-box');
const loginLink = document.querySelector('.login-link');
const registerLink = document.querySelector('.reg-link');

registerLink.addEventListener('click', (e) => {
    e.preventDefault(); // ڕێگری دەکات لەوەی لینکەکە ڕیفرێش ببێتەوە
    logregBox.classList.add('active'); // کلاسی active زیاد دەکات
});

loginLink.addEventListener('click', (e) => {
    e.preventDefault();
    logregBox.classList.remove('active'); // کلاسی active لادەبات
});