const searchInput = document.getElementById('searchInput');
const categoryFilter = document.getElementById('categoryFilter');
const locationsList = document.getElementById('locationsList');
const menuList = document.getElementById('menuList');
const loadingStatus = document.getElementById('loadingStatus');
let menuItems = [];

const staticData = {
    locations: [
        { name: 'Boss KFC Tallinna Keskus', address: 'Viru 10, Tallinn', hours: '10:00-22:00', rating: 4.5 },
        { name: 'Boss KFC Tartu', address: 'Ruutli 5, Tartu', hours: '09:30-21:30', rating: 4.3 },
        { name: 'Boss KFC Parnu', address: 'Ruutli 15, Parnu', hours: '10:00-22:00', rating: 4.4 }
    ],
    menu: [
        { title: 'Klassikaline KFC kanaburger', description: 'Krobedalt praetud kanaliha, sai, salat ja kaste.', category: 'Burgerid', price: 5.50, rating: 4.6 },
        { title: 'KFC krobedad kanatiivad', description: 'Vurtsikad tiivad koos kuuslaugukastmega.', category: 'Eelroad', price: 6.90, rating: 4.7 },
        { title: 'KFC kartulikropsud', description: 'Soojad maitsestatud kartulikropsud.', category: 'Korvased', price: 2.50, rating: 4.2 },
        { title: 'KFC BBQ kanaroog', description: 'Soe ja marinaadis kanaroog.', category: 'Pohiroog', price: 8.90, rating: 4.5 },
        { title: 'KFC kolmekordne burger', description: 'Rikkalik triple burger krobeda kanaga.', category: 'Burgerid', price: 7.20, rating: 4.3 },
        { title: 'KFC Caesari salat', description: 'Varske salat kana ja Caesari kastmega.', category: 'Salatid', price: 5.80, rating: 4.4 },
        { title: 'KFC magus jaatis', description: 'Vaniljejaatis sokolaadiga.', category: 'Magustoidud', price: 2.90, rating: 4.1 }
    ]
};

staticData.categories = [...new Set(staticData.menu.map(item => item.category))].sort();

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

function useData(data) {
    menuItems = data.menu || [];

    renderLocations(data.locations || []);
    populateCategories(data.categories || []);
    renderMenu(menuItems);

    if (loadingStatus) {
        loadingStatus.textContent = '';
    }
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
        useData(data);
    } catch (error) {
        console.error(error);
        useData(staticData);
    }
}

if (searchInput && categoryFilter) {
    searchInput.addEventListener('input', updateMenu);
    categoryFilter.addEventListener('change', updateMenu);
}

loadData();
