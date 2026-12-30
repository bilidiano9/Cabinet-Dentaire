const search = document.getElementById('search');               // the search box
const cards = document.querySelectorAll('.cards article');      // all the cards

if (search) {                                                   // only on pages with a search box
    search.addEventListener('input', () => {                    // runs each time you type
        const query = search.value.toLowerCase();               // what you typed

        cards.forEach(card => {                                 // check each card
            const name = card.querySelector('h2').textContent.toLowerCase();
            card.hidden = !name.includes(query);                // hide if no match
        });
    });
}

document.querySelectorAll('.tooth').forEach(button => {
    button.addEventListener('click', () => {
        document.querySelectorAll('.tooth').forEach(b => b.classList.remove('active'));
        button.classList.add('active');
        document.getElementById('tooth').value = button.dataset.tooth;
        document.getElementById('selected').textContent = button.dataset.tooth;
    });
});