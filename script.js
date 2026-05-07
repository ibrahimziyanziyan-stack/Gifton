document.addEventListener('DOMContentLoaded', () => {
    const modalOverlay = document.getElementById('orderModal');
    const closeBtn = document.querySelector('.close-btn');
    const orderButtons = document.querySelectorAll('.btn-order');
    const shoeNameInput = document.getElementById('shoe_name');
    const shoePriceInput = document.getElementById('shoe_price');
    const displayShoeName = document.getElementById('display_shoe_name');
    const filterBtns = document.querySelectorAll('.filter-btn');
    const productCards = document.querySelectorAll('.product-card');

    // ========== CATEGORY FILTER ==========
    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Update active button
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const filter = btn.getAttribute('data-filter');

            productCards.forEach(card => {
                if (filter === 'all' || card.getAttribute('data-type') === filter) {
                    card.style.display = 'flex';
                    card.style.animation = 'fadeIn 0.4s ease';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });

    // ========== ORDER MODAL ==========
    orderButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            const card = e.target.closest('.product-card');
            const name = card.querySelector('.product-name').textContent;
            const price = card.querySelector('.product-price').textContent.split(' ')[0]; // Get only main price

            shoeNameInput.value = name;
            shoePriceInput.value = price;
            displayShoeName.textContent = `${name} — ${price}`;

            modalOverlay.classList.add('active');
        });
    });

    // Close modal
    closeBtn.addEventListener('click', () => {
        modalOverlay.classList.remove('active');
    });

    // Close modal when clicking outside
    modalOverlay.addEventListener('click', (e) => {
        if (e.target === modalOverlay) {
            modalOverlay.classList.remove('active');
        }
    });

    // Close modal on Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            modalOverlay.classList.remove('active');
        }
    });
});
