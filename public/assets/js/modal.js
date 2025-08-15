document.addEventListener('click', e => {
    if (e.target.classList.contains('buy-btn')) {
        const id = e.target.dataset.id;
        const name = e.target.dataset.name;
        const price = e.target.dataset.price;

        const modalContent = document.getElementById('modal-content');
        modalContent.innerHTML = `
            <div class="modal-header">
                <h5 class="modal-title">${name}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Price: $${price}</p>
                <p>Product ID: ${id}</p>
                <button class="btn btn-success">Confirm Purchase</button>
            </div>
        `;
        new bootstrap.Modal(document.getElementById('productModal')).show();
    }
});
