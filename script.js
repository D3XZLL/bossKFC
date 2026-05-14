const searchInput = document.getElementById('searchInput');
const categoryFilter = document.getElementById('categoryFilter');
const locationsList = document.getElementById('locationsList');
const menuList = document.getElementById('menuList');
const loadingStatus = document.getElementById('loadingStatus');
let menuItems = [];

const menuPhotos = {
    burgerid: 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=900&q=80',
    eelroad: 'https://images.unsplash.com/photo-1562967916-eb82221dfb36?auto=format&fit=crop&w=900&q=80',
    korvased: 'https://images.unsplash.com/photo-1630384060421-cb20d0e0649d?auto=format&fit=crop&w=900&q=80',
    pohiroog: 'https://images.unsplash.com/photo-1626645738196-c2a7c87a8f58?auto=format&fit=crop&w=900&q=80',
    salatid: 'https://images.unsplash.com/photo-1546793665-c74683f339c1?auto=format&fit=crop&w=900&q=80',
    magustoidud: 'https://images.unsplash.com/photo-1563805042-7684c019e1cb?auto=format&fit=crop&w=900&q=80'
};

const defaultMenuPhoto = 'https://images.unsplash.com/photo-1513639776629-7b61b0ac49cb?auto=format&fit=crop&w=900&q=80';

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
        <article class="card menu-item" tabindex="0" role="button" aria-label="Vaata pilti: ${escapeHtml(item.title)}" data-title="${escapeHtml(item.title)}" data-description="${escapeHtml(item.description)}" data-image="${escapeHtml(item.image)}">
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
    revealCards(locationsList);
}

function getMenuPhoto(item) {
    const key = String(item.category || '').toLowerCase();
    return item.image || menuPhotos[key] || defaultMenuPhoto;
}

function renderMenu(items) {
    if (!menuList) {
        return;
    }

    if (!items.length) {
        menuList.innerHTML = '<div class="card"><p>Tooteid ei leitud.</p></div>';
        return;
    }

    menuList.innerHTML = items
        .map(item => createMenuCard({ ...item, image: getMenuPhoto(item) }))
        .join('');
    revealCards(menuList);
}

function revealCards(container) {
    const cards = container.querySelectorAll('.card');

    cards.forEach((card, index) => {
        card.classList.add('reveal-on-scroll');
        card.style.transitionDelay = `${Math.min(index * 70, 280)}ms`;
    });

    requestAnimationFrame(() => {
        cards.forEach(card => card.classList.add('is-visible'));
    });
}

function populateCategories(categories) {
    if (!categoryFilter) {
        return;
    }

    categoryFilter.innerHTML = '<option value="">Kõik kategooriad</option>' +
        categories.map(category => `<option value="${escapeHtml(category)}">${escapeHtml(category)}</option>`).join('');
}

function useData(data) {
    menuItems = (data.menu || []).map(item => ({ ...item, image: getMenuPhoto(item) }));

    renderLocations(data.locations || []);
    populateCategories(data.categories || []);
    renderMenu(menuItems);

    if (loadingStatus) {
        loadingStatus.textContent = '';
    }
}

function openFoodPhoto(card) {
    const modal = document.getElementById('foodPhotoModal');
    const modalImage = document.getElementById('foodPhotoImage');
    const modalTitle = document.getElementById('foodPhotoTitle');
    const modalDescription = document.getElementById('foodPhotoDescription');

    if (!modal || !modalImage || !modalTitle || !modalDescription) {
        return;
    }

    modalImage.src = card.dataset.image;
    modalImage.alt = card.dataset.title;
    modalTitle.textContent = card.dataset.title;
    modalDescription.textContent = card.dataset.description;
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
}

function closeFoodPhoto() {
    const modal = document.getElementById('foodPhotoModal');

    if (!modal) {
        return;
    }

    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
}

function createFoodPhotoModal() {
    if (document.getElementById('foodPhotoModal')) {
        return;
    }

    document.body.insertAdjacentHTML('beforeend', `
        <div class="food-photo-modal" id="foodPhotoModal" aria-hidden="true">
            <div class="food-photo-dialog" role="dialog" aria-modal="true" aria-labelledby="foodPhotoTitle">
                <button class="food-photo-close" type="button" aria-label="Sulge pilt">&times;</button>
                <img id="foodPhotoImage" src="" alt="">
                <div class="food-photo-content">
                    <h2 id="foodPhotoTitle"></h2>
                    <p id="foodPhotoDescription"></p>
                </div>
            </div>
        </div>
    `);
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

document.addEventListener('click', event => {
    const target = event.target.closest('a, button, .card');

    if (!target) {
        return;
    }

    target.classList.remove('click-pop');
    void target.offsetWidth;
    target.classList.add('click-pop');
});

document.addEventListener('click', event => {
    const closeButton = event.target.closest('.food-photo-close');
    const modalBackdrop = event.target.id === 'foodPhotoModal';
    const menuCard = event.target.closest('.menu-item');

    if (closeButton || modalBackdrop) {
        closeFoodPhoto();
        return;
    }

    if (menuCard) {
        openFoodPhoto(menuCard);
    }
});

document.addEventListener('keydown', event => {
    const menuCard = event.target.closest?.('.menu-item');

    if (event.key === 'Escape') {
        closeFoodPhoto();
    }

    if (menuCard && (event.key === 'Enter' || event.key === ' ')) {
        event.preventDefault();
        openFoodPhoto(menuCard);
    }
});

createFoodPhotoModal();
loadData();
