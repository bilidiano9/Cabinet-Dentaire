const keys = document.querySelectorAll('.smile .key');

keys.forEach(key => {
    key.addEventListener('click', () => {
        keys.forEach(k => k.classList.remove('on'));
        key.classList.add('on');
        document.getElementById('tip').textContent = key.dataset.tip;
    });
});