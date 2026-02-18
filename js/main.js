// main.js - application script

// hamburger menu toggle
const hamburger = document.querySelector('.hamburger');
const navLinks = document.querySelector('.nav-links');

if (hamburger) {
  hamburger.addEventListener('click', () => {
    navLinks.classList.toggle('open');
  });
}

// filter functionality on listings page
function applyFilters() {
  const priceMin = document.getElementById('priceMin')?.value;
  const priceMax = document.getElementById('priceMax')?.value;
  const bedrooms = document.getElementById('bedrooms')?.value;
  const sector = document.getElementById('sector')?.value;

  const params = new URLSearchParams();
  if (priceMin) params.append('priceMin', priceMin);
  if (priceMax) params.append('priceMax', priceMax);
  if (bedrooms) params.append('bedrooms', bedrooms);
  if (sector) params.append('sector', sector);

  window.location.search = params.toString();
}

// search bar
function searchSector() {
  const term = document.getElementById('searchTerm')?.value;
  if (term) {
    const params = new URLSearchParams(window.location.search);
    params.set('search', term);
    window.location.search = params.toString();
  }
}

// simple loading animation (can be enhanced)
window.addEventListener('load', () => {
  const loader = document.getElementById('loader');
  if (loader) {
    loader.style.display = 'none';
  }
  const yearEl = document.getElementById('currentYear');
  if (yearEl) {
    yearEl.textContent = new Date().getFullYear();
  }
});

// load listings with filters from query params (used by listings.html)
function loadListings(page=1) {
    const params = new URLSearchParams(window.location.search);
    params.set('page', page);
    fetch('/api/get_listings.php?' + params.toString())
        .then(res => res.json())
        .then(data => {
            const container = document.getElementById('listings-container');
            if (!container) return;
            container.innerHTML = '';
            if (data.success) {
                data.data.forEach(house => {
                    const card = document.createElement('div');
                    card.className = 'card';
                    card.innerHTML = `
                        <div class="badge">Available</div>
                        <img src="${house.image1 || '/uploads/placeholder.png'}" alt="">
                        <div class="card-content">
                            <h3>${house.title}</h3>
                            <p>${Number(house.price).toLocaleString()} RWF/month</p>
                            <p>${house.sector} | ${house.bedrooms} bedrooms</p>
                            <a href="house.html?id=${house.id}" class="btn-primary">View Details</a>
                        </div>`;
                    container.appendChild(card);
                });
                renderPagination(data.page, data.pages);
            } else {
                container.textContent = 'No listings found.';
            }
        });
}

function renderPagination(current, total) {
    const pag = document.getElementById('pagination');
    if (!pag) return;
    pag.innerHTML = '';
    for (let p = 1; p <= total; p++) {
        const a = document.createElement('a');
        a.href = '#';
        a.textContent = p;
        if (p === current) a.className = 'active';
        a.addEventListener('click', e => {
            e.preventDefault();
            loadListings(p);
        });
        pag.appendChild(a);
    }
}

// house details page
function loadHouse() {
    const params = new URLSearchParams(window.location.search);
    const id = params.get('id');
    if (!id) return;
    fetch('/api/get_house.php?id=' + id)
        .then(res => res.json())
        .then(data => {
            const container = document.getElementById('house-details');
            if (!container) return;
            if (data.success) {
                const h = data.data;
                let images = '';
                for (let i=1;i<=3;i++) {
                    if (h['image'+i]) {
                        images += `<img src="${h['image'+i]}" alt="">`;
                    }
                }
                container.innerHTML = `
                    <div class="gallery">${images}</div>
                    <div class="info">
                        <h2>${h.title}</h2>
                        <p><strong>Price:</strong> ${Number(h.price).toLocaleString()} RWF/month</p>
                        <p><strong>Sector:</strong> ${h.sector}</p>
                        <p><strong>Bedrooms:</strong> ${h.bedrooms}</p>
                        <p><strong>Bathrooms:</strong> ${h.bathrooms}</p>
                        <p>${h.description.replace(/\n/g,'<br>')}</p>
                        ${h.features? `<p><strong>Features:</strong> ${h.features}</p>`:''}
                        <div class="actions">
                            <a href="tel:+250788000000" class="btn-primary">Call Now</a>
                            <a href="https://wa.me/250788000000" target="_blank" class="btn-primary">Chat on WhatsApp</a>
                        </div>
                    </div>`;
            } else {
                container.textContent = 'House not found.';
            }
        });
}

// init pages
document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('listings-container')) {
        // set filter values
        const params = new URLSearchParams(window.location.search);
        ['priceMin','priceMax','bedrooms','sector','search'].forEach(key => {
            const el = document.getElementById(key);
            if (el && params.get(key)) el.value = params.get(key);
        });
        loadListings();
    }
    if (document.getElementById('house-details')) {
        loadHouse();
    }
});