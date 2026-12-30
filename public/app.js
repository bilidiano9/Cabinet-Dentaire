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

const invoice = document.getElementById('invoice');

if (invoice) {
    const body = invoice.querySelector('tbody');
    const emptyRow = body.rows[0].cloneNode(true);   // copy of a blank line

    function updateTotal() {
        let total = 0;
        for (const row of body.rows) {
            total += row.querySelector('.qty').value * row.querySelector('.price').value;
        }
        document.getElementById('total').textContent = total;
    }

    document.getElementById('add-line').addEventListener('click', () => {
        body.appendChild(emptyRow.cloneNode(true));
    });

    invoice.addEventListener('input', updateTotal);
    invoice.addEventListener('click', event => {
        if (event.target.classList.contains('remove')) {
            event.target.closest('tr').remove();
            updateTotal();
        }
    });
}

if (prescription) {
    const body = invoice.querySelector('tbody');
    const emptyRow = body.rows[0].cloneNode(true);   // copy of a blank line

    const output = document.getElementById('total');
if (output) { output.textContent = total; }
}