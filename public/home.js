const tips = {
    incisor: 'Incisors cut your food. Brush them gently, front and back.',
    canine: 'Canines tear food. Watch the gum line around them.',
    premolar: 'Premolars crush food. Floss between them daily.'
};

const keys = document.querySelectorAll('.smile .key');

keys.forEach(key => {
    key.addEventListener('click', () => {
        keys.forEach(k => k.classList.remove('on'));
        key.classList.add('on');
        document.getElementById('tip').textContent = tips[key.dataset.type];
    });
});
