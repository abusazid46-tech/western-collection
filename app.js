// ═══════════════════════════════════════════
//  WESTERN COLLECTION — APP LOGIC
// ═══════════════════════════════════════════

/* ── PRODUCT DATA (Fallback default + Live Dynamic Sync) ── */
let PRODUCTS = [
  {
    id: 1,
    name: 'Royal Zardozi Kurti',
    category: 'kurti',
    price: 1499,
    originalPrice: 2200,
    badge: 'sale',
    img: 'assets/product_kurti.jpg',
    desc: 'Exquisite Royal Blue kurti with intricate golden Zardozi embroidery. Perfect for festive occasions and family gatherings. Made from premium art silk fabric.',
    sizes: ['XS', 'S', 'M', 'L', 'XL', 'XXL']
  },
  {
    id: 2,
    name: 'Rose Blossom Plazo Set',
    category: 'plazo',
    price: 1850,
    originalPrice: 2600,
    badge: 'sale',
    img: 'assets/product_plazo.jpg',
    desc: 'Elegant dusty rose plazo set with a printed dupatta. The wide-leg plazo offers comfort and grace for all-day wear.',
    sizes: ['S', 'M', 'L', 'XL', 'XXL']
  },
  {
    id: 3,
    name: 'Emerald Garden Frock',
    category: 'frock',
    price: 2200,
    originalPrice: 3500,
    badge: 'sale',
    img: 'assets/product_frock.jpg',
    desc: 'Stunning emerald green frock with delicate floral embroidery. The flowy georgette fabric adds an enchanting grace to every step.',
    sizes: ['S', 'M', 'L', 'XL']
  },
  {
    id: 4,
    name: 'Paisley Printed Top',
    category: 'top',
    price: 799,
    originalPrice: 1200,
    badge: 'sale',
    img: 'assets/product_top.jpg',
    desc: 'Chic burgundy top with intricate paisley print. Bell sleeves add a classic touch to this modern silhouette. Pair it with jeans or leggings.',
    sizes: ['XS', 'S', 'M', 'L', 'XL']
  },
  {
    id: 5,
    name: 'Festive Kurti Classic',
    category: 'kurti',
    price: 1199,
    originalPrice: null,
    badge: 'new',
    img: 'assets/product_kurti.jpg',
    desc: 'A timeless kurti perfect for festivals and everyday wear. Premium fabric, royal embroidery, elegant drape.',
    sizes: ['S', 'M', 'L', 'XL', 'XXL']
  },
  {
    id: 6,
    name: 'Palazzo Comfort Set',
    category: 'plazo',
    price: 1450,
    originalPrice: null,
    badge: 'new',
    img: 'assets/product_plazo.jpg',
    desc: 'Ultra-comfortable palazzo set ideal for daily wear. Breathable cotton fabric with modern prints. A wardrobe essential.',
    sizes: ['S', 'M', 'L', 'XL']
  },
  {
    id: 7,
    name: 'Evening Gown Frock',
    category: 'frock',
    price: 2800,
    originalPrice: 4000,
    badge: 'sale',
    img: 'assets/product_frock.jpg',
    desc: 'Make a statement at every celebration with this full-length party frock. Rich fabric, golden trim, princess silhouette.',
    sizes: ['S', 'M', 'L']
  },
  {
    id: 8,
    name: 'Casual Chic Top',
    category: 'top',
    price: 650,
    originalPrice: null,
    badge: 'new',
    img: 'assets/product_top.jpg',
    desc: 'Versatile printed top for everyday fashion. Mix and match with leggings, palazzos, or jeans for effortless style.',
    sizes: ['XS', 'S', 'M', 'L', 'XL', 'XXL']
  },
  {
    id: 9,
    name: 'Stretch Legins Premium',
    category: 'legins',
    price: 350,
    originalPrice: 550,
    badge: 'sale',
    img: 'assets/product_top.jpg',
    desc: 'High-quality stretch leggings in multiple colors. Super comfortable, durable fabric ideal for daily wear.',
    sizes: ['S', 'M', 'L', 'XL', 'XXL']
  },
  {
    id: 10,
    name: 'Flare Skirt Collection',
    category: 'skirt',
    price: 750,
    originalPrice: 1100,
    badge: 'sale',
    img: 'assets/product_frock.jpg',
    desc: 'Gorgeous flared skirt with beautiful print. Perfect for casual outings, paired with any top from our collection.',
    sizes: ['XS', 'S', 'M', 'L', 'XL']
  },
  {
    id: 11,
    name: 'Anarkali Kurti Grace',
    category: 'kurti',
    price: 1699,
    originalPrice: 2400,
    badge: 'sale',
    img: 'assets/product_kurti.jpg',
    desc: 'Sweeping Anarkali style kurti with floor-length flair. Festive embroidery and rich fabric for a regal look.',
    sizes: ['S', 'M', 'L', 'XL']
  },
  {
    id: 12,
    name: 'Designer Plazo Suit',
    category: 'plazo',
    price: 2100,
    originalPrice: null,
    badge: 'new',
    img: 'assets/product_plazo.jpg',
    desc: 'Premium 3-piece plazo suit. Stunning embroidery, contrast dupatta, and wide-leg plazo — complete ethnic elegance.',
    sizes: ['S', 'M', 'L', 'XL', 'XXL']
  }
];

/* ── STATE ── */
let cart = [];
let wishlist = [];
let currentFilter = 'all';
let selectedSize = null;
let currentProduct = null;
let annClosed = false;

/* ── DOM REFS ── */
const navbar = document.getElementById('navbar');
const annBar = document.getElementById('announcement-bar');
const annClose = document.getElementById('ann-close');
const hamburger = document.getElementById('hamburger');
const navLinks = document.getElementById('nav-links');
const searchToggle = document.getElementById('search-toggle');
const searchBar = document.getElementById('search-bar');
const searchInput = document.getElementById('search-input');
const searchClose = document.getElementById('search-close');
const cartToggle = document.getElementById('cart-toggle');
const cartClose = document.getElementById('cart-close');
const cartOverlay = document.getElementById('cart-overlay');
const cartDrawer = document.getElementById('cart-drawer');
const cartItems = document.getElementById('cart-items');
const cartEmpty = document.getElementById('cart-empty');
const cartFooter = document.getElementById('cart-footer');
const cartTotalPrice = document.getElementById('cart-total-price');
const cartCount = document.getElementById('cart-count');
const wishlistCount = document.getElementById('wishlist-count');
const productsGrid = document.getElementById('products-grid');
const filterTabs = document.querySelectorAll('.filter-tab');
const loadMoreBtn = document.getElementById('load-more-btn');
const modalOverlay = document.getElementById('modal-overlay');
const productModal = document.getElementById('product-modal');
const modalClose = document.getElementById('modal-close');
const modalContent = document.getElementById('modal-content');
const checkoutBtn = document.getElementById('checkout-btn');
const contactForm = document.getElementById('contact-form');
const backToTop = document.getElementById('back-to-top');
const toast = document.getElementById('toast');

/* ── ANNOUNCEMENT BAR ── */
annClose.addEventListener('click', () => {
  annBar.style.display = 'none';
  annClosed = true;
  updateNavOffset();
});

function updateNavOffset() {
  const offset = annClosed ? 0 : 36;
  navbar.style.top = offset + 'px';
  document.querySelectorAll('.nav-links.open').forEach(el => {
    el.style.top = (offset + 72) + 'px';
  });
}

/* ── NAVBAR SCROLL ── */
window.addEventListener('scroll', () => {
  if (window.scrollY > 40) {
    navbar.classList.add('scrolled');
  } else {
    navbar.classList.remove('scrolled');
  }

  // Back to top
  if (window.scrollY > 400) {
    backToTop.classList.add('visible');
  } else {
    backToTop.classList.remove('visible');
  }

  // Active nav link
  const sections = ['home','categories','products','about','contact'];
  sections.forEach(id => {
    const el = document.getElementById(id);
    if (!el) return;
    const rect = el.getBoundingClientRect();
    const link = document.querySelector(`.nav-link[href="#${id}"]`);
    if (link) {
      if (rect.top <= 120 && rect.bottom >= 120) {
        document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
        link.classList.add('active');
      }
    }
  });
});

/* ── HAMBURGER ── */
hamburger.addEventListener('click', () => {
  navLinks.classList.toggle('open');
});

/* ── SEARCH ── */
searchToggle.addEventListener('click', () => {
  searchBar.classList.toggle('open');
  if (searchBar.classList.contains('open')) searchInput.focus();
});

searchClose.addEventListener('click', () => {
  searchBar.classList.remove('open');
});

searchInput.addEventListener('input', () => {
  const q = searchInput.value.trim().toLowerCase();
  filterProducts(currentFilter, q);
});

/* ── BACK TO TOP ── */
backToTop.addEventListener('click', () => {
  window.scrollTo({ top: 0, behavior: 'smooth' });
});

/* ── PRODUCT RENDERING ── */
function createProductCard(product) {
  const card = document.createElement('div');
  const isOutOfStock = product.inStock === false;
  card.className = 'product-card' + (isOutOfStock ? ' is-out-of-stock' : '');
  card.dataset.category = product.category;
  card.dataset.id = product.id;

  const discount = product.originalPrice && product.originalPrice > product.price
    ? Math.round(((product.originalPrice - product.price) / product.originalPrice) * 100)
    : (product.discountPercent || null);

  card.innerHTML = `
    <div class="prod-img-wrap">
      <img src="${product.img}" alt="${product.name}" loading="lazy" onerror="this.src='assets/product_kurti.jpg'" />
      ${isOutOfStock ? `<span class="out-of-stock-overlay">Out of Stock</span>` : ''}
      ${!isOutOfStock && product.badge ? `<span class="prod-badge ${product.badge}">${product.badge}</span>` : (!isOutOfStock && discount ? `<span class="prod-badge sale">${discount}% OFF</span>` : '')}
      <div class="prod-actions">
        <button class="prod-action-btn wishlist-toggle" data-id="${product.id}" title="Wishlist">♡</button>
        <button class="prod-action-btn quick-view" data-id="${product.id}" title="Quick View">👁</button>
      </div>
    </div>
    <div class="prod-info">
      <p class="prod-category">${product.categoryName || product.category}</p>
      <h3 class="prod-name">${product.name}</h3>
      <div class="prod-price-row">
        <div>
          <span class="prod-price">₹${product.price.toLocaleString('en-IN')}</span>
          ${product.originalPrice ? `<span class="prod-price-orig"> ₹${product.originalPrice.toLocaleString('en-IN')}</span>` : ''}
        </div>
        ${isOutOfStock
          ? `<span style="font-size:0.75rem; color:#888; font-weight:600; padding:4px 8px; border-radius:4px; background:rgba(0,0,0,0.4);">Sold Out</span>`
          : `<button class="prod-add-btn" data-id="${product.id}" title="Add to Cart">+</button>`
        }
      </div>
    </div>
  `;

  // Events
  card.querySelector('.quick-view').addEventListener('click', (e) => {
    e.stopPropagation();
    openModal(product.id);
  });

  card.querySelector('.wishlist-toggle').addEventListener('click', (e) => {
    e.stopPropagation();
    toggleWishlist(product.id, e.currentTarget);
  });

  card.querySelector('.prod-add-btn').addEventListener('click', (e) => {
    e.stopPropagation();
    addToCart(product.id);
  });

  card.addEventListener('click', () => openModal(product.id));

  return card;
}

function renderProducts(products) {
  productsGrid.innerHTML = '';
  if (products.length === 0) {
    productsGrid.innerHTML = `<p style="grid-column:1/-1;text-align:center;color:var(--mid);padding:40px">No products found.</p>`;
    return;
  }
  products.forEach(p => productsGrid.appendChild(createProductCard(p)));
}

function filterProducts(filter, search = '') {
  currentFilter = filter;
  let filtered = PRODUCTS;

  if (filter !== 'all') {
    filtered = filtered.filter(p => p.category === filter);
  }

  if (search) {
    filtered = filtered.filter(p =>
      p.name.toLowerCase().includes(search) ||
      p.category.toLowerCase().includes(search) ||
      p.desc.toLowerCase().includes(search)
    );
  }

  renderProducts(filtered);
}

/* ── FILTER TABS ── */
filterTabs.forEach(tab => {
  tab.addEventListener('click', () => {
    filterTabs.forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    filterProducts(tab.dataset.filter, searchInput.value.toLowerCase());
  });
});

/* ── LOAD MORE ── */
loadMoreBtn.addEventListener('click', () => {
  document.getElementById('contact').scrollIntoView({ behavior: 'smooth' });
  showToast('📞 Call us at 9402849777 to enquire about our full collection!');
});

/* ── CATEGORY CARDS ── */
document.querySelectorAll('.cat-card').forEach(card => {
  card.addEventListener('click', () => {
    const cat = card.dataset.category;
    document.getElementById('products').scrollIntoView({ behavior: 'smooth' });
    setTimeout(() => {
      filterTabs.forEach(t => t.classList.remove('active'));
      const tab = document.querySelector(`.filter-tab[data-filter="${cat}"]`);
      if (tab) tab.classList.add('active');
      filterProducts(cat);
    }, 600);
  });
});

/* ── CART ── */
function openCart() {
  cartDrawer.classList.add('open');
  cartOverlay.classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeCart() {
  cartDrawer.classList.remove('open');
  cartOverlay.classList.remove('open');
  document.body.style.overflow = '';
}

cartToggle.addEventListener('click', openCart);
cartClose.addEventListener('click', closeCart);
cartOverlay.addEventListener('click', closeCart);

function addToCart(id, size = null) {
  const product = PRODUCTS.find(p => p.id === id);
  if (!product) return;

  const existing = cart.find(item => item.id === id && item.size === size);
  if (existing) {
    existing.qty++;
  } else {
    cart.push({ ...product, qty: 1, size });
  }

  updateCart();
  showToast(`✓ "${product.name}" added to cart!`);
}

function removeFromCart(id, size) {
  cart = cart.filter(item => !(item.id === id && item.size === size));
  updateCart();
}

function updateCart() {
  // Count
  const total = cart.reduce((sum, item) => sum + item.qty, 0);
  cartCount.textContent = total;
  cartCount.classList.toggle('visible', total > 0);

  // Empty/footer
  cartEmpty.style.display = cart.length === 0 ? 'flex' : 'none';
  cartFooter.style.display = cart.length === 0 ? 'none' : 'block';

  // Items
  const existing = cartItems.querySelector('.cart-items-list');
  if (existing) existing.remove();

  if (cart.length > 0) {
    const list = document.createElement('div');
    list.className = 'cart-items-list';

    cart.forEach(item => {
      const el = document.createElement('div');
      el.className = 'cart-item';
      el.innerHTML = `
        <div class="cart-item-img"><img src="${item.img}" alt="${item.name}" /></div>
        <div class="cart-item-info">
          <h4>${item.name}</h4>
          <p>${item.category}${item.size ? ' · Size: ' + item.size : ''} · Qty: ${item.qty}</p>
          <p class="cart-item-price">₹${(item.price * item.qty).toLocaleString('en-IN')}</p>
        </div>
        <button class="cart-item-remove" data-id="${item.id}" data-size="${item.size || ''}">✕</button>
      `;
      el.querySelector('.cart-item-remove').addEventListener('click', () => {
        removeFromCart(item.id, item.size || null);
      });
      list.appendChild(el);
    });

    cartItems.appendChild(list);

    // Total
    const totalPrice = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
    cartTotalPrice.textContent = '₹' + totalPrice.toLocaleString('en-IN');
  }
}

/* ── CHECKOUT WITH REAL-TIME BACKEND SYNC ── */
checkoutBtn.addEventListener('click', () => {
  if (cart.length === 0) return;

  const lines = cart.map(item =>
    `• ${item.name}${item.size ? ' (Size: ' + item.size + ')' : ''} x${item.qty} — ₹${(item.price * item.qty).toLocaleString('en-IN')}`
  ).join('\n');

  const total = cart.reduce((sum, item) => sum + item.price * item.qty, 0);

  // Instantly log order to Laravel Backend for Admin Real-Time Feed
  try {
    fetch('/api/inquiry', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        customer_name: 'WhatsApp Customer',
        customer_phone: 'Direct Order',
        items_summary: cart.map(i => `${i.name}${i.size ? ' ('+i.size+')' : ''} x${i.qty}`).join(', '),
        total_amount: total,
        source: 'cart_whatsapp'
      })
    }).catch(() => {});
  } catch (err) {}

  const waNum = (STORE_SETTINGS && STORE_SETTINGS.whatsapp) ? STORE_SETTINGS.whatsapp : '919402849777';
  const cleanWa = waNum.replace(/\D/g, '');
  const targetWa = cleanWa.startsWith('91') ? cleanWa : ('91' + cleanWa);

  const msg = `Hello Western Collection! 🛍️\n\nI would like to order the following items from your store:\n\n${lines}\n\n*Total Amount: ₹${total.toLocaleString('en-IN')}*\n\nPlease confirm availability and payment/delivery details. Thank you!`;
  const encoded = encodeURIComponent(msg);
  window.open(`https://wa.me/${targetWa}?text=${encoded}`, '_blank');
});

/* ── WISHLIST ── */
function toggleWishlist(id, btn) {
  const idx = wishlist.indexOf(id);
  if (idx === -1) {
    wishlist.push(id);
    btn.textContent = '♥';
    btn.classList.add('wishlisted');
    showToast('♥ Added to wishlist!');
  } else {
    wishlist.splice(idx, 1);
    btn.textContent = '♡';
    btn.classList.remove('wishlisted');
  }
  wishlistCount.textContent = wishlist.length;
  wishlistCount.classList.toggle('visible', wishlist.length > 0);
}

/* ── PRODUCT MODAL (SPLIT-VIEW 2-3 IMAGES & MEESHO/MYNTRA HIGHLIGHTS) ── */
let dealTimerInterval = null;

function copyProductHighlights(title, fabric, color, price) {
  const text = `${title}\nPrice: ${price}\nFabric: ${fabric}\nColor: ${color}\nAvailable at Western Collection, Fancy Bazar Guwahati`;
  if (navigator.clipboard) {
    navigator.clipboard.writeText(text).then(() => {
      showToast('📋 Product highlights copied to clipboard!');
    });
  } else {
    showToast('📋 Product: ' + title);
  }
}

function openModal(id) {
  const product = PRODUCTS.find(p => String(p.id) === String(id));
  if (!product) {
    console.warn('Product not found for id:', id);
    return;
  }
  currentProduct = product;
  selectedSize = product.sizes && product.sizes.length > 0 ? product.sizes[0] : 'M';

  // Guaranteed 2-3 images list
  const imgList = (Array.isArray(product.images) && product.images.length > 0)
    ? product.images
    : (product.img ? [product.img] : ['assets/product_kurti.jpg']);

  // If only 1 image, provide 2 complementary luxury views so the thumbnail strip is always active
  if (imgList.length === 1) {
    const cat = (product.category || '').toLowerCase();
    if (cat.includes('kurti')) {
      imgList.push('assets/product_kurti.jpg', 'assets/hero_banner2.jpg');
    } else if (cat.includes('plazo')) {
      imgList.push('assets/product_plazo.jpg', 'assets/hero_banner.jpg');
    } else if (cat.includes('frock')) {
      imgList.push('assets/product_frock.jpg', 'assets/collection_banner.jpg');
    } else {
      imgList.push('assets/product_top.jpg', 'assets/hero_banner3.jpg');
    }
  }

  const discount = product.originalPrice && product.originalPrice > product.price
    ? Math.round(((product.originalPrice - product.price) / product.originalPrice) * 100)
    : (product.discountPercent || null);

  const thumbnailsHtml = imgList.map((img, idx) => `
    <div class="thumb-slot ${idx === 0 ? 'active' : ''}" data-src="${img}">
      <img src="${img}" alt="${product.name} view ${idx + 1}" onerror="this.src='assets/product_kurti.jpg'" />
    </div>
  `).join('');

  const sizesHtml = (product.sizes || ['S', 'M', 'L', 'XL', 'XXL', 'XXXL']).map((s) => `
    <button class="size-pill ${s === selectedSize ? 'selected' : ''}" data-size="${s}">${s}</button>
  `).join('');

  modalContent.innerHTML = `
    <!-- Top Deal Banner matching Reference -->
    <div class="modal-app-banner">
      <div class="modal-app-banner-left">
        <span class="banner-gift-icon">🎁</span>
        <span>Shop on Western Collection to get up to <strong>35% OFF</strong> on 1st order</span>
      </div>
      <a href="https://wa.me/919402849777?text=Hello%2C+I+want+to+claim+the+35%25+OFF+special+discount%21" target="_blank" class="modal-banner-badge">Claim Deal</a>
    </div>

    <div class="modal-split-container">
      <!-- Breadcrumb Navigation -->
      <div class="modal-breadcrumb-bar">
        <span>Home</span> / <span>Women</span> / <span>Women Ethnic Wear</span> / <span>${product.categoryName || product.category || 'Kurtis'}</span> / <strong class="breadcrumb-current">${product.name}</strong>
      </div>

      <div class="modal-columns">
        <!-- LEFT COLUMN: 2-3 Thumbnail Strip + Main Preview -->
        <div class="modal-gallery-pane">
          <div class="modal-thumb-strip" id="modalThumbStrip">
            ${thumbnailsHtml}
          </div>
          <div class="modal-main-view">
            <img id="modalMainDisplayImg" src="${imgList[0]}" alt="${product.name}" onerror="this.src='assets/product_kurti.jpg'" />
            ${product.badge ? `<span class="modal-badge-float">${product.badge}</span>` : ''}
          </div>
        </div>

        <!-- RIGHT COLUMN: Price, Urgency, Size, Highlights & CTAs -->
        <div class="modal-info-pane">
          <h2 class="modal-product-title">${product.name}</h2>

          <!-- Pricing: Offer Price & Actual MRP -->
          <div class="modal-price-box">
            <span class="modal-curr-price">₹${product.price.toLocaleString('en-IN')}</span>
            ${product.originalPrice ? `<span class="modal-mrp-price">₹${product.originalPrice.toLocaleString('en-IN')}</span>` : ''}
            ${discount ? `<span class="modal-discount-pill">${discount}% off</span>` : ''}
            <span class="modal-price-info-btn" title="Inclusive of all taxes & premium packaging">ⓘ</span>
          </div>

          <!-- Urgency Deal Timer -->
          <div class="modal-deal-timer">
            <span class="deal-icon">💣</span>
            <span>Deal</span>
            <span class="deal-countdown" id="modalDealCountdown">00h : 42m : 36s</span>
          </div>

          <!-- Rating & Reviews -->
          <div class="modal-rating-row">
            <span class="modal-rating-pill">4.2 ★</span>
            <span class="modal-reviews-count">3,886 Ratings, 1,147 Reviews</span>
          </div>

          <!-- Select Size Section -->
          <div class="modal-card-section">
            <div class="section-subheading">Select Size</div>
            <div class="modal-size-pills" id="modalSizePills">
              ${sizesHtml}
            </div>
          </div>

          <!-- Product Highlights Section -->
          <div class="modal-card-section modal-highlights-box">
            <div class="highlights-header">
              <span class="section-subheading" style="margin:0;">Product Highlights</span>
              <button type="button" class="btn-copy-highlights" id="btnCopyHighlights">COPY</button>
            </div>
            <div class="highlights-grid">
              <div class="highlight-field">
                <label>Color</label>
                <span>${product.color || 'Olive Green'}</span>
              </div>
              <div class="highlight-field">
                <label>Fabric</label>
                <span>${product.fabric || 'Pure Cotton'}</span>
              </div>
              <div class="highlight-field">
                <label>Style / Neck</label>
                <span>Square Neck / Flared</span>
              </div>
              <div class="highlight-field">
                <label>Pattern</label>
                <span>Floral Handwork</span>
              </div>
            </div>
          </div>

          <!-- Dual CTAs: WhatsApp + Add to Cart -->
          <div class="modal-cta-group">
            <button class="btn-modal-wa" id="modal-whatsapp">
              <i class="fa-brands fa-whatsapp"></i> Enquire on WhatsApp
            </button>
            <button class="btn-modal-cart" id="modal-add-cart">
              <i class="fa-solid fa-bag-shopping"></i> Add to Cart
            </button>
          </div>
        </div>
      </div>
    </div>
  `;

  // Hook up thumbnail switching (click + hover)
  const mainImgEl = document.getElementById('modalMainDisplayImg');
  const thumbSlots = modalContent.querySelectorAll('.thumb-slot');
  thumbSlots.forEach(slot => {
    const activateThumb = () => {
      thumbSlots.forEach(s => s.classList.remove('active'));
      slot.classList.add('active');
      mainImgEl.style.opacity = '0.7';
      setTimeout(() => {
        mainImgEl.src = slot.dataset.src;
        mainImgEl.style.opacity = '1';
      }, 100);
    };
    slot.addEventListener('click', activateThumb);
    slot.addEventListener('mouseenter', activateThumb);
  });

  // Hook up size selection
  modalContent.querySelectorAll('.size-pill').forEach(btn => {
    btn.addEventListener('click', () => {
      modalContent.querySelectorAll('.size-pill').forEach(b => b.classList.remove('selected'));
      btn.classList.add('selected');
      selectedSize = btn.dataset.size;
    });
  });

  // Hook up copy highlights
  const copyBtn = document.getElementById('btnCopyHighlights');
  if (copyBtn) {
    copyBtn.addEventListener('click', () => {
      copyProductHighlights(product.name, product.fabric || 'Pure Cotton', product.color || 'Olive Green', '₹' + product.price);
    });
  }

  // Hook up WhatsApp enquiry
  document.getElementById('modal-whatsapp').addEventListener('click', () => {
    const msg = `Hello Western Collection! 👋\n\nI want to order:\n*${product.name}*\nOffer Price: ₹${product.price.toLocaleString('en-IN')}${product.originalPrice ? ` (MRP: ₹${product.originalPrice.toLocaleString('en-IN')})` : ''}\nSelected Size: ${selectedSize || 'Standard'}\nFabric: ${product.fabric || 'Pure Cotton'}\nColor: ${product.color || 'As Shown'}\n\nPlease confirm availability & delivery. Thank you!`;
    const waNumber = (STORE_SETTINGS && STORE_SETTINGS.whatsapp) ? STORE_SETTINGS.whatsapp : '919402849777';
    window.open(`https://wa.me/${waNumber}?text=${encodeURIComponent(msg)}`, '_blank');
  });

  // Hook up Add to Cart
  document.getElementById('modal-add-cart').addEventListener('click', () => {
    addToCart(product.id, selectedSize);
    closeModal();
    setTimeout(openCart, 250);
  });

  // Deal countdown urgency ticker
  if (dealTimerInterval) clearInterval(dealTimerInterval);
  const countdownEl = document.getElementById('modalDealCountdown');
  let secondsRemaining = 42 * 60 + 36; // 42m 36s cycle matching reference
  const updateTimer = () => {
    if (secondsRemaining <= 0) secondsRemaining = 45 * 60;
    const h = String(Math.floor(secondsRemaining / 3600)).padStart(2, '0');
    const m = String(Math.floor((secondsRemaining % 3600) / 60)).padStart(2, '0');
    const s = String(secondsRemaining % 60).padStart(2, '0');
    if (countdownEl) countdownEl.textContent = `${h}h : ${m}m : ${s}s`;
    secondsRemaining--;
  };
  updateTimer();
  dealTimerInterval = setInterval(updateTimer, 1000);

  modalOverlay.classList.add('open');
  productModal.classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeModal() {
  if (dealTimerInterval) {
    clearInterval(dealTimerInterval);
    dealTimerInterval = null;
  }
  modalOverlay.classList.remove('open');
  productModal.classList.remove('open');
  document.body.style.overflow = '';
}

modalClose.addEventListener('click', closeModal);
modalOverlay.addEventListener('click', closeModal);

/* ── CONTACT FORM ── */
contactForm.addEventListener('submit', (e) => {
  e.preventDefault();
  const name = document.getElementById('form-name').value.trim();
  const phone = document.getElementById('form-phone').value.trim();
  const category = document.getElementById('form-category').value;
  const message = document.getElementById('form-message').value.trim();

  if (!name || !phone) {
    showToast('⚠ Please fill in Name and Phone Number.');
    return;
  }

  const msg = `Hello Western Collection! 👋\n\nNew Enquiry from *${name}*\n📞 Phone: ${phone}${category ? '\n🛍 Looking for: ' + category : ''}${message ? '\n💬 Message: ' + message : ''}\n\nPlease get back to me. Thank you!`;
  window.open(`https://wa.me/919402849777?text=${encodeURIComponent(msg)}`, '_blank');

  contactForm.reset();
  showToast('✓ Enquiry sent via WhatsApp!');
});

/* ── TOAST ── */
let toastTimeout;
function showToast(msg) {
  toast.textContent = msg;
  toast.classList.add('show');
  clearTimeout(toastTimeout);
  toastTimeout = setTimeout(() => toast.classList.remove('show'), 3000);
}

/* ── SCROLL ANIMATIONS ── */
const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.style.opacity = '1';
      entry.target.style.transform = 'translateY(0)';
    }
  });
}, { threshold: 0.1 });

function observeElements() {
  const els = document.querySelectorAll('.cat-card, .product-card, .testi-card, .info-card, .stat');
  els.forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(24px)';
    el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observer.observe(el);
  });
}

/* ── ASSETS COPY: move generated images to assets folder ── */
function copyAssets() {
  // Images are placed in assets/ folder by setup
}

/* ── HERO SLIDER ── */
const SLIDE_DURATION = 5000; // ms per slide
const slides = document.querySelectorAll('.hero-slide');
const dots = document.querySelectorAll('.slider-dot');
const progressBar = document.getElementById('slider-progress-bar');
const sliderPrev = document.getElementById('slider-prev');
const sliderNext = document.getElementById('slider-next');

let currentSlide = 0;
let sliderTimer = null;
let progressInterval = null;
let progressStart = null;
let isPaused = false;

function goToSlide(index) {
  // Clamp index
  index = ((index % slides.length) + slides.length) % slides.length;

  // Remove active from current
  slides[currentSlide].classList.remove('active');
  dots[currentSlide].classList.remove('active');

  // Set new active
  currentSlide = index;
  slides[currentSlide].classList.add('active');
  dots[currentSlide].classList.add('active');

  // Reset & restart progress bar
  startProgressBar();
}

function nextSlide() { goToSlide(currentSlide + 1); }
function prevSlide() { goToSlide(currentSlide - 1); }

function startProgressBar() {
  // Reset bar
  progressBar.style.transition = 'none';
  progressBar.style.width = '0%';

  // Force reflow
  void progressBar.offsetWidth;

  // Animate over SLIDE_DURATION
  progressBar.style.transition = `width ${SLIDE_DURATION}ms linear`;
  progressBar.style.width = '100%';

  // Clear existing timer and set new one
  clearTimeout(sliderTimer);
  if (!isPaused) {
    sliderTimer = setTimeout(nextSlide, SLIDE_DURATION);
  }
}

function pauseSlider() {
  isPaused = true;
  clearTimeout(sliderTimer);
  // Freeze progress bar at current position
  const computedWidth = progressBar.getBoundingClientRect().width;
  const parentWidth = progressBar.parentElement.getBoundingClientRect().width;
  const pct = (computedWidth / parentWidth) * 100;
  progressBar.style.transition = 'none';
  progressBar.style.width = pct + '%';
}

function resumeSlider() {
  isPaused = false;
  // Restart progress for remaining time — simplest: just go to next after 1s
  progressBar.style.transition = `width 1s linear`;
  progressBar.style.width = '100%';
  sliderTimer = setTimeout(nextSlide, 1000);
}

// Arrows
sliderNext.addEventListener('click', () => { goToSlide(currentSlide + 1); });
sliderPrev.addEventListener('click', () => { goToSlide(currentSlide - 1); });

// Dot navigation
dots.forEach(dot => {
  dot.addEventListener('click', () => {
    goToSlide(parseInt(dot.dataset.slide));
  });
});

// Pause on hover
const heroEl = document.getElementById('home');
heroEl.addEventListener('mouseenter', pauseSlider);
heroEl.addEventListener('mouseleave', resumeSlider);

// Touch / Swipe support
let touchStartX = 0;
let touchEndX = 0;

heroEl.addEventListener('touchstart', e => {
  touchStartX = e.changedTouches[0].screenX;
}, { passive: true });

heroEl.addEventListener('touchend', e => {
  touchEndX = e.changedTouches[0].screenX;
  const diff = touchStartX - touchEndX;
  if (Math.abs(diff) > 50) {
    diff > 0 ? nextSlide() : prevSlide();
  }
}, { passive: true });

// Keyboard navigation
document.addEventListener('keydown', e => {
  if (e.key === 'ArrowRight') nextSlide();
  if (e.key === 'ArrowLeft')  prevSlide();
});

/* ── REAL-TIME BACKEND SYNC ENGINE ── */
let STORE_VERSION = null;
let STORE_SETTINGS = {
  whatsapp: '919402849777',
  phone: '+91 94028 49777',
  announcement: '✨ New Festive Collection Arrived | Visit Us: Shop No. G8-9, Fashion Platinum Market, Fancy Bazar | 📞 9402849777'
};

async function fetchStoreData(isSyncUpdate = false) {
  try {
    const res = await fetch('/api/store-data?_t=' + Date.now(), { cache: 'no-store' });
    if (!res.ok) return;
    const data = await res.json();
    if (data.success) {
      STORE_VERSION = String(data.sync_version);
      STORE_SETTINGS = data.settings || STORE_SETTINGS;

      // Update Announcement Bar
      if (data.settings && data.settings.announcement) {
        const annSpans = document.querySelectorAll('.announcement-inner span');
        annSpans.forEach(span => { span.innerHTML = data.settings.announcement; });
      }

      // Update Products
      if (Array.isArray(data.products) && data.products.length > 0) {
        PRODUCTS = data.products.map(p => {
          let imgs = [];
          if (Array.isArray(p.images_list) && p.images_list.length > 0) {
            imgs = p.images_list;
          } else if (p.image_url) {
            imgs = [p.image_url];
          } else {
            imgs = ['assets/product_kurti.jpg'];
          }
          const orig = p.original_price ? Number(p.original_price) : null;
          const curr = Number(p.price);
          const disc = p.discount_percent || (orig && orig > curr ? Math.round(((orig - curr) / orig) * 100) : null);

          return {
            id: p.id,
            name: p.title,
            category: (p.category || 'Kurti').toLowerCase(),
            categoryName: p.category || 'Kurti',
            price: curr,
            originalPrice: orig,
            discountPercent: disc,
            badge: p.badge || (disc > 0 ? `${disc}% OFF` : null),
            img: p.image_url || imgs[0],
            images: imgs,
            fabric: p.fabric || 'Pure Cotton',
            color: p.color || 'Olive Green',
            desc: p.description || '',
            sizes: p.sizes ? p.sizes.split(',').map(s => s.trim()).filter(Boolean) : ['S', 'M', 'L', 'XL', 'XXL', 'XXXL'],
            inStock: p.in_stock !== false && p.in_stock !== 0,
          };
        });

        const q = (searchInput && searchInput.value) ? searchInput.value.trim().toLowerCase() : '';
        filterProducts(currentFilter, q);

        if (isSyncUpdate) {
          showToast('✨ Catalog updated live with latest inventory!');
        }
      }

      // Update Live Sync Badge
      const syncBadge = document.getElementById('liveSyncBadge');
      if (syncBadge) {
        syncBadge.innerHTML = `<div class="live-sync-dot"></div><span>Live Sync Active</span>`;
      }
    }
  } catch (err) {
    console.error('Error in fetchStoreData:', err);
  }
}

let isSyncing = false;
function startRealtimeSync() {
  // Poll version every 2.5 seconds with cache-busting timestamp for zero lag
  setInterval(async () => {
    if (isSyncing) return;
    try {
      const res = await fetch('/api/sync/version?_t=' + Date.now(), { cache: 'no-store' });
      if (!res.ok) return;
      const data = await res.json();
      if (data.success && data.version && String(data.version) !== String(STORE_VERSION)) {
        isSyncing = true;
        await fetchStoreData(true);
        isSyncing = false;
      }
    } catch (e) {
      isSyncing = false;
    }
  }, 2500);
}

/* ── INIT ── */
function init() {
  // Set navbar offset accounting for announcement bar
  navbar.style.top = '36px';

  // Render initial products immediately for zero-lag FCP
  renderProducts(PRODUCTS);

  // Immediately hydrate from live Laravel API
  fetchStoreData(false);

  // Start background real-time sync with Admin Panel
  startRealtimeSync();

  // Observe animations
  setTimeout(observeElements, 100);

  // Smooth nav links on mobile
  document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', () => {
      navLinks.classList.remove('open');
    });
  });

  // Start hero slider
  startProgressBar();

  console.log('🛍️ Western Collection Luxury eCommerce loaded with Live Sync!');
}

document.addEventListener('DOMContentLoaded', init);

