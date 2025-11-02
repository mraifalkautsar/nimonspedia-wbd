<?php require_once __DIR__ . "/../layouts/_header.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">    
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/catalog.css">
</head>

<?php
$isSearchOrFilter = !empty($_GET['keyword']) || !empty($_GET['categories']) || !empty($_GET['min_price']) || !empty($_GET['max_price']);
if (!$isSearchOrFilter):
?>
<div class="carousel" id="home-carousel">
  <div class="carousel-slide active">
    <img src="/assets/images/slide-1.svg" alt="Slide 1">
  </div>
  <div class="carousel-slide">
    <img src="/assets/images/slide-2.svg" alt="Slide 2">
  </div>
  <div class="carousel-slide">
    <a href="/cart"><img src="/assets/images/slide-3.svg" alt="Slide 3"></a>
  </div>

  <button class="carousel-btn prev">&#10094;</button>
  <button class="carousel-btn next">&#10095;</button>

  <div class="carousel-dots">
    <span class="dot active"></span>
    <span class="dot"></span>
    <span class="dot"></span>
  </div>
</div>
<?php endif; ?>

<main class="catalog" id="product-grid">
  <?php if (empty($products)): ?>
    <div class="catalog-no-results">
        <h2>Tidak ada produk yang ditemukan</h2>
        <p>Coba gunakan kata kunci lain atau hapus filter.</p>
    </div>
  <?php else: ?>
    <?php foreach ($products as $product) : ?>
      <a href="/product/<?php echo $product->product_id; ?>" class="product-card-link">
        <div class="product-card <?php echo ($product->stock <= 0) ? 'out-of-stock' : ''; ?>">
          <div class="product-image">
            <img src="<?php echo str_replace('public/', '/', htmlspecialchars($product->main_image_path)); ?>" alt="<?php echo htmlspecialchars($product->product_name); ?>">
          </div>
          <div class="product-info">
            <div class="product-name"><?php echo htmlspecialchars($product->product_name); ?></div>
            <div class="product-price">Rp<?php echo number_format($product->price, 0, ',', '.'); ?></div>
            <div class="product-store">
              <div class="store-icon">
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-store-icon lucide-store"><path d="M15 21v-5a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v5"/><path d="M17.774 10.31a1.12 1.12 0 0 0-1.549 0 2.5 2.5 0 0 1-3.451 0 1.12 1.12 0 0 0-1.548 0 2.5 2.5 0 0 1-3.452 0 1.12 1.12 0 0 0-1.549 0 2.5 2.5 0 0 1-3.77-3.248l2.889-4.184A2 2 0 0 1 7 2h10a2 2 0 0 1 1.653.873l2.895 4.192a2.5 2.5 0 0 1-3.774 3.244"/><path d="M4 10.95V19a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8.05"/>
                  </svg>
              </div>
              <span><?php echo htmlspecialchars($product->store_name); ?></span>
            </div>
          </div>
          <?php if ($product->stock <= 0) : ?>
            <div class="overlay"><div class="sold-out-label">Stok Habis</div></div>
          <?php endif; ?>
        </div>
      </a>
    <?php endforeach; ?>
  <?php endif; ?>
</main>


<?php require_once __DIR__ . "/../layouts/_footer.php"; ?>

<script>
  // --- STATE ---
  let currentPage = <?php echo $currentPage; ?>;
  let totalProducts = <?php echo $totalProducts; ?>;
  const limit = <?php echo $limit; ?>;
  let isLoading = false;
  let currentKeyword = <?php echo json_encode($keyword ?? null); ?>;

  // --- DOM ELEMENTS ---
  const productGrid = document.getElementById('product-grid');
  const searchInput = document.getElementById('product-search-input');

  // --- DEBOUNCE UTILITY ---
  function debounce(func, delay) {
    let timeoutId;
    return function(...args) {
      clearTimeout(timeoutId);
      timeoutId = setTimeout(() => {
        func.apply(this, args);
      }, delay);
    };
  }

  // --- PRODUCT CARD & SKELETON FUNCTIONS ---
  function createProductCard(product) {
    const link = document.createElement('a');
    link.href = `/product/${product.product_id}`;
    link.className = 'product-card-link';

    const card = document.createElement('div');
    card.className = `product-card ${product.stock <= 0 ? 'out-of-stock' : ''} product-card--hidden`;
    
    const imageDiv = document.createElement('div');
    imageDiv.className = 'product-image';
    const img = document.createElement('img');
    img.src = product.main_image_path.replace('public/', '/');
    img.alt = product.product_name;
    imageDiv.appendChild(img);

    const infoDiv = document.createElement('div');
    infoDiv.className = 'product-info';
    const nameDiv = document.createElement('div');
    nameDiv.className = 'product-name';
    nameDiv.textContent = product.product_name;
    const priceDiv = document.createElement('div');
    priceDiv.className = 'product-price';
    priceDiv.textContent = `Rp${new Intl.NumberFormat('id-ID').format(product.price)}`;

    const storeDiv = document.createElement('div');
    storeDiv.className = 'product-store';
    storeDiv.innerHTML = `
        <div class="store-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M15 21v-5a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v5"/>
                <path d="M17.774 10.31a1.12 1.12 0 0 0-1.549 0 2.5 2.5 0 0 1-3.451 0 1.12 1.12 0 0 0-1.548 0 2.5 2.5 0 0 1-3.452 0 1.12 1.12 0 0 0-1.549 0 2.5 2.5 0 0 1-3.77-3.248l2.889-4.184A2 2 0 0 1 7 2h10a2 2 0 0 1 1.653.873l2.895 4.192a2.5 2.5 0 0 1-3.774 3.244"/>
                <path d="M4 10.95V19a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8.05"/>
            </svg>
        </div>
        <span>${product.store_name}</span>
    `;

    infoDiv.appendChild(nameDiv);
    infoDiv.appendChild(priceDiv);
    infoDiv.appendChild(storeDiv);
    card.appendChild(imageDiv);
    card.appendChild(infoDiv);

    if (product.stock <= 0) {
      const overlay = document.createElement('div');
      overlay.className = 'overlay';
      overlay.innerHTML = '<div class="sold-out-label">Stok Habis</div>';
      card.appendChild(overlay);
    }

    link.appendChild(card);
    
    // For animation
    setTimeout(() => {
        card.classList.remove('product-card--hidden');
        card.classList.add('product-card--visible');
    }, 10);

    return link;
  }

  function getSkeletonHTML() {
    return `
        <div class="product-card product-card--loading">
            <div class="product-card__image-skeleton"></div>
            <div class="product-card__info-skeleton">
                <div class="skeleton-bar green"></div>
                <div class="skeleton-bar red"></div>
                <div class="skeleton-bar gray"></div>
            </div>
        </div>
    `;
  }

  function showLoadingSkeletons(count = limit) {
    const fragment = document.createDocumentFragment();
    for (let i = 0; i < count; i++) {
      const wrapper = document.createElement('div');
      wrapper.innerHTML = getSkeletonHTML();
      fragment.appendChild(wrapper.firstElementChild);
    }
    productGrid.appendChild(fragment);
  }

  function removeLoadingSkeletons() {
    const skeletons = productGrid.querySelectorAll('.product-card--loading');
    skeletons.forEach(s => s.remove());
  }

  // --- DATA FETCHING FUNCTIONS ---
  function fetchProducts() {
    if (isLoading || (productGrid.children.length >= totalProducts && totalProducts > 0)) {
        return;
    }
    isLoading = true;
    currentPage++;
    showLoadingSkeletons();

    let url = `/api/products?page=${currentPage}&limit=${limit}`;
    if (currentKeyword) {
        url += `&keyword=${encodeURIComponent(currentKeyword)}`;
    }

    const xhr = new XMLHttpRequest();
    xhr.open('GET', url, true);
    xhr.onload = function() {
        setTimeout(() => {
            removeLoadingSkeletons();
            if (xhr.status >= 200 && xhr.status < 300) {
                const data = JSON.parse(xhr.responseText);
                if (data.data.length > 0) {
                    data.data.forEach(product => {
                        const productCardLink = createProductCard(product);
                        productGrid.appendChild(productCardLink);
                    });
                }
            } else {
                console.error('Error fetching more products:', xhr.statusText);
            }
            isLoading = false;
        }, 500);
    };
    xhr.onerror = function() {
        removeLoadingSkeletons();
        isLoading = false;
        console.error('Network error occurred while fetching products.');
    };
    xhr.send();
  }

  function performSearch(keyword) {
    const carousel = document.getElementById('home-carousel');
    if (carousel) {
        carousel.style.display = 'none';
    }

    currentKeyword = keyword;
    isLoading = true;
    currentPage = 1;
    productGrid.innerHTML = '';
    showLoadingSkeletons(limit);

    const newUrl = new URL(window.location);
    if (keyword) {
        newUrl.searchParams.set('keyword', keyword);
    } else {
        newUrl.searchParams.delete('keyword');
    }
    window.history.pushState({ path: newUrl.href }, '', newUrl.href);

    let apiUrl = `/api/products?page=1&limit=${limit}`;
    if (keyword) {
        apiUrl += `&keyword=${encodeURIComponent(keyword)}`;
    }

    const xhr = new XMLHttpRequest();
    xhr.open('GET', apiUrl, true);
    xhr.onload = function() {
        removeLoadingSkeletons();
        if (xhr.status >= 200 && xhr.status < 300) {
            const data = JSON.parse(xhr.responseText);
            totalProducts = data.total;
            if (data.data.length > 0) {
                data.data.forEach(product => {
                    productGrid.appendChild(createProductCard(product));
                });
            } else {
                productGrid.innerHTML = `
                    <div class="catalog-no-results">
                        <h2>Tidak ada produk yang ditemukan</h2>
                        <p>Coba gunakan kata kunci lain atau hapus filter.</p>
                    </div>
                `;
            }
        } else {
            console.error('Error fetching search results:', xhr.statusText);
            productGrid.innerHTML = '<div class="catalog-no-results">An error occurred.</div>';
        }
        isLoading = false;
    };
    xhr.onerror = function() {
        removeLoadingSkeletons();
        isLoading = false;
        console.error('Network error on search.');
        productGrid.innerHTML = '<div class="catalog-no-results">An error occurred.</div>';
    };
    xhr.send();
  }

  // --- EVENT LISTENERS & INITIALIZATION ---
  const debouncedSearch = debounce(performSearch, 500);

  if (searchInput) {
    searchInput.addEventListener('input', (e) => {
        debouncedSearch(e.target.value);
    });
  }
  
  const searchForm = searchInput ? searchInput.closest('form') : null;
  if (searchForm) {
      searchForm.addEventListener('submit', e => e.preventDefault());
  }

  let scrollTimeout = null;
  window.addEventListener('scroll', function() {
    if (scrollTimeout) clearTimeout(scrollTimeout);

    scrollTimeout = setTimeout(function() {
      const nearBottom = window.innerHeight + window.scrollY >= document.body.offsetHeight - 400;
      if (nearBottom && !isLoading) {
        fetchProducts();
      }
    }, 150);
  });

  (function() {
    var slides = document.querySelectorAll('.carousel-slide');
    if (slides.length === 0) return;
    var dots = document.querySelectorAll('.dot');
    var current = 0;
    var autoSlideInterval = 4000;
    var timer;

    function showSlide(index) {
      slides.forEach(function(slide, i) {
        slide.classList.toggle('active', i === index);
        dots[i].classList.toggle('active', i === index);
      });
      current = index;
    }

    function nextSlide() {
      showSlide((current + 1) % slides.length);
    }

    function prevSlide() {
      showSlide((current - 1 + slides.length) % slides.length);
    }

    document.querySelector('.next').addEventListener('click', function() {
      nextSlide();
      resetTimer();
    });

    document.querySelector('.prev').addEventListener('click', function() {
      prevSlide();
      resetTimer();
    });

    dots.forEach(function(dot, i) {
      dot.addEventListener('click', function() {
        showSlide(i);
        resetTimer();
      });
    });

    function startTimer() {
      timer = setInterval(nextSlide, autoSlideInterval);
    }

    function resetTimer() {
      clearInterval(timer);
      startTimer();
    }

    startTimer();
  })();
</script>
