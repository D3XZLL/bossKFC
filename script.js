const searchInput = document.getElementById('searchInput');
const categoryFilter = document.getElementById('categoryFilter');
const locationsList = document.getElementById('locationsList');
const menuList = document.getElementById('menuList');
const loadingStatus = document.getElementById('loadingStatus');
let menuItems = [];

function escapeHtml(value) {
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function createLocationCard(location) {
    return `
        <article class="card">
            <h3>${escapeHtml(location.name)}</h3>
            <p>${escapeHtml(location.address)}</p>
            <p><strong>Avatud:</strong> ${escapeHtml(location.hours)}</p>
            <p><strong>Hinne:</strong> ${parseFloat(location.rating).toFixed(1)}/5</p>
        </article>
    `;
}

function createMenuCard(item) {
    return `
        <article class="card menu-item">
            <h3>${escapeHtml(item.title)}</h3>
            <p class="category-label">${escapeHtml(item.category)}</p>
            <p>${escapeHtml(item.description)}</p>
            <div class="menu-meta">
                <span class="price">€${parseFloat(item.price).toFixed(2)}</span>
                <span class="rating">Hinne: ${parseFloat(item.rating).toFixed(1)}/5</span>
            </div>
        </article>
    `;
}

function renderLocations(locations) {
    if (!locationsList) {
        return;
    }

    if (!locations.length) {
        locationsList.innerHTML = '<div class="card"><p>Asukohti ei leitud.</p></div>';
        return;
    }

    locationsList.innerHTML = locations.map(createLocationCard).join('');
}

function renderMenu(items) {
    if (!menuList) {
        return;
    }

    if (!items.length) {
        menuList.innerHTML = '<div class="card"><p>Tooteid ei leitud.</p></div>';
        return;
    }

    menuList.innerHTML = items.map(createMenuCard).join('');
}

function populateCategories(categories) {
    if (!categoryFilter) {
        return;
    }

    categoryFilter.innerHTML = '<option value="">Kõik kategooriad</option>' +
        categories.map(category => `<option value="${escapeHtml(category)}">${escapeHtml(category)}</option>`).join('');
}

function updateMenu() {
    if (!menuList || !searchInput || !categoryFilter) {
        return;
    }

    const query = searchInput.value.trim().toLowerCase();
    const selectedCategory = categoryFilter.value;

    const filtered = menuItems.filter(item => {
        const title = item.title.toLowerCase();
        const description = item.description.toLowerCase();
        const category = item.category.toLowerCase();

        const matchesSearch = !query || title.includes(query) || description.includes(query) || category.includes(query);
        const matchesCategory = !selectedCategory || item.category === selectedCategory;

        return matchesSearch && matchesCategory;
    });

    renderMenu(filtered);
}

function showError(message) {
    if (loadingStatus) {
        loadingStatus.textContent = message;
    }
    if (locationsList) {
        locationsList.innerHTML = '<div class="card"><p>Laadimine ebaõnnestus.</p></div>';
    }
    if (menuList) {
        menuList.innerHTML = '<div class="card"><p>Laadimine ebaõnnestus.</p></div>';
    }
}

async function loadData() {
    if (!locationsList && !menuList) {
        return;
    }

    try {
        const response = await fetch('api.php?action=all');
        if (!response.ok) {
            throw new Error('API vastas veaga');
        }

        const data = await response.json();
        menuItems = data.menu || [];

        renderLocations(data.locations || []);
        populateCategories(data.categories || []);
        renderMenu(menuItems);

        if (loadingStatus) {
            loadingStatus.textContent = '';
        }
    } catch (error) {
        console.error(error);
        showError('Andmete laadimine ebaõnnestus. Kontrolli serverit või API failinime.');
    }
}

if (searchInput && categoryFilter) {
    searchInput.addEventListener('input', updateMenu);
    categoryFilter.addEventListener('change', updateMenu);
}

loadData();
