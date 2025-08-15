document.addEventListener('DOMContentLoaded', () => {
    const categoryList = document.getElementById('category-list');
    const productsContainer = document.getElementById('products');
    const sortDropdownBtn = document.getElementById('sortDropdown');
    const sortItems = document.querySelectorAll('.dropdown-item');

    let currentCategory = 'all';
    let currentSort = 'price_asc';

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('category')) currentCategory = urlParams.get('category');
    if (urlParams.has('sort')) currentSort = urlParams.get('sort');

    const selectedSortItem = Array.from(sortItems).find(item => item.dataset.sort === currentSort);
    if (selectedSortItem) {
        sortDropdownBtn.textContent = selectedSortItem.textContent;
    }

    function loadProducts() {
        const params = new URLSearchParams();
        params.set('category', currentCategory);
        params.set('sort', currentSort);
        history.replaceState(null, '', '?' + params.toString());

        fetch(`/api/products?${params.toString()}`)
            .then(res => {
                if (!res.ok) throw new Error('HTTP ' + res.status);
                return res.json();
            })
            .then(data => {
                productsContainer.innerHTML = '';
                if (!Array.isArray(data) || data.length === 0) {
                    productsContainer.innerHTML = '<p>No products found</p>';
                    return;
                }
                data.forEach(product => {
                    const card = document.createElement('div');
                    card.className = 'col-md-4 mb-3';
                    card.innerHTML = `
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">${product.name}</h5>
                                <p class="card-text">Price: $${product.price}</p>
                                <p class="card-text">Date: ${product.created_at}</p>
                                <button class="btn btn-primary buy-btn" data-id="${product.id}" data-name="${product.name}" data-price="${product.price}">Buy</button>
                            </div>
                        </div>
                    `;
                    productsContainer.appendChild(card);
                });
            })
            .catch(err => {
                console.error('Fetch/JSON error:', err);
                productsContainer.innerHTML = '<p class="text-danger">Failed to load products.</p>';
            });
    }

    function updateActiveCategory() {
        document.querySelectorAll('.category-item').forEach(li => {
            li.classList.remove('active');
            if (li.dataset.id === String(currentCategory)) li.classList.add('active');
        });
    }

    categoryList.addEventListener('click', e => {
        if (e.target.classList.contains('category-item')) {
            currentCategory = e.target.dataset.id;
            updateActiveCategory();
            loadProducts();
        }
    });

    sortItems.forEach(item => {
        item.addEventListener('click', e => {
            e.preventDefault();
            currentSort = item.dataset.sort;
            sortDropdownBtn.textContent = item.textContent;
            loadProducts();
        });
    });

    updateActiveCategory();
    loadProducts();
});
