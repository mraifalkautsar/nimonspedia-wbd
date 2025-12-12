<?php require_once __DIR__ . "/../layouts/_header.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/catalog.css">
    <link rel="stylesheet" href="/assets/css/loading.css">
</head>

<?php if (
    isset($_SESSION["user"]) &&
    ($_SESSION["user"]["role"] ?? "") === "BUYER"
): ?>
<a href="/chat" class="floating-chat-btn" aria-label="Buka Chat">
    <div class="floating-chat-btn__inner">
        <div class="floating-chat-btn__content">
            <div class="floating-chat-btn__icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                     class="lucide lucide-message-square-text-icon">
                    <path d="M22 17a2 2 0 0 1-2 2H6.828a2 2 0 0 0-1.414.586l-2.202 2.202A.71.71 0 0 1 2 21.286V5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2z"/>
                    <path d="M7 11h10"/>
                    <path d="M7 15h6"/>
                    <path d="M7 7h8"/>
                </svg>
            </div>
            <div class="floating-chat-btn__text">Chat</div>
        </div>
    </div>
</a>
<?php endif; ?>

<?php
$isSearchOrFilter =
    !empty($_GET["keyword"]) ||
    !empty($_GET["categories"]) ||
    !empty($_GET["min_price"]) ||
    !empty($_GET["max_price"]);
if (!$isSearchOrFilter): ?>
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
<?php endif;
?>

<main class="catalog" id="product-grid">
  <?php if (empty($products)): ?>
    <div class="catalog-no-results">
        <h2>Tidak ada produk yang ditemukan</h2>
        <p>Coba gunakan kata kunci lain atau hapus filter.</p>
    </div>
  <?php else: ?>
        <?php foreach ($products as $product): ?>
          <a href="/product/<?php echo $product->product_id; ?>" class="product-card-link">
            <div class="product-card <?php echo $product->stock <= 0
                ? "out-of-stock"
                : ""; ?>">
              <div class="product-image">
                <img src="<?php echo str_replace(
                    "public/",
                    "/",
                    htmlspecialchars($product->main_image_path ?? ""),
                ); ?>" alt="<?php echo htmlspecialchars(
    $product->product_name ?? "",
); ?>">
              </div>
              <div class="product-info">
                <div class="product-name"><?php echo htmlspecialchars(
                    $product->product_name ?? "",
                ); ?></div>
                <div class="product-price">Rp<?php echo number_format(
                    $product->price,
                    0,
                    ",",
                    ".",
                ); ?></div>
                <div class="product-store">
                  <div class="store-icon">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-store-icon lucide-store"><path d="M15 21v-5a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v5"/><path d="M17.774 10.31a1.12 1.12 0 0 0-1.549 0 2.5 2.5 0 0 1-3.451 0 1.12 1.12 0 0 0-1.548 0 2.5 2.5 0 0 1-3.452 0 1.12 1.12 0 0 0-1.549 0 2.5 2.5 0 0 1-3.77-3.248l2.889-4.184A2 2 0 0 1 7 2h10a2 2 0 0 1 1.653.873l2.895 4.192a2.5 2.5 0 0 1-3.774 3.244"/><path d="M4 10.95V19a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8.05"/>
                      </svg>
                  </div>
                  <span><?php echo htmlspecialchars(
                      $product->store_name ?? "",
                  ); ?></span>
                </div>
              </div>
          <?php if ($product->stock <= 0): ?>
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

  let currentCategories = <?php echo json_encode($selectedCategories ?? []); ?>;
  let currentMinPrice = <?php echo json_encode($minPrice ?? null); ?>;
  let currentMaxPrice = <?php echo json_encode($maxPrice ?? null); ?>;
  let currentAdvancedSearch = <?php echo json_encode(
      $advancedSearch ?? false,
  ); ?>;

  // --- DOM ELEMENTS ---
  const productGrid = document.getElementById('product-grid');
  const searchInput = document.getElementById('product-search-input');

  // --- DEBOUNCE UTILITY ---
  function debounce(func, delay) {
    let timeoutId;
    return function(...args) {
      clearTimeout(timeoutId);
      timeoutId = setTimeout(() =>
      func.apply(this, args), delay);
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
      const label = document.createElement('div');
      label.className = 'sold-out-label';
      label.textContent = 'Stok Habis';
      overlay.appendChild(label);
      card.appendChild(overlay);
    }

    link.appendChild(card);

    setTimeout(() => {
        card.classList.add('product-card--visible');
    }, 10);

    return link;
  }

  function getSkeletonHTML() {
    return `
      <div class="product-card-link">
        <div class="product-card product-card--loading">
          <div class="product-image">
              <div class="product-card__image-skeleton"></div>
          </div>
          <div class="product-info">
            <div class="product-card__info-skeleton">
              <div class="skeleton-bar green"></div>
              <div class="skeleton-bar red"></div>
              <div class="skeleton-bar gray"></div>
            </div>
          </div>
        </div>
      </div>
    `;
  }

  function showLoadingSkeletons(count = limit) {
      console.log('Showing loading skeletons:', count); // Debug log

      const fragment = document.createDocumentFragment();
      for (let i = 0; i < count; i++) {
          const wrapper = document.createElement('div');
          wrapper.innerHTML = getSkeletonHTML();
          fragment.appendChild(wrapper.firstElementChild);
      }
      productGrid.appendChild(fragment);

      // Debug: check if skeletons were added
      console.log('Skeletons added. Current grid children:', productGrid.children.length);
  }

  function removeLoadingSkeletons() {
      console.log('Removing loading skeletons'); // Debug log

      const skeletons = productGrid.querySelectorAll('.product-card--loading');
      console.log('Found skeletons to remove:', skeletons.length); // Debug log

      skeletons.forEach(skeleton => {
          // Remove the parent link element, not just the card
          const parentLink = skeleton.closest('.product-card-link');
          if (parentLink) {
              parentLink.remove();
          } else {
              skeleton.remove();
          }
      });
  }

  // --- DATA FETCHING FUNCTIONS ---
  function fetchProducts() {
      console.log('fetchProducts called'); // Debug log

      if (isLoading || (productGrid.children.length >= totalProducts && totalProducts > 0)) {
          console.log('fetchProducts blocked:', { isLoading, children: productGrid.children.length, totalProducts });
          return;
      }

      isLoading = true;
      currentPage++;

      showLoadingSkeletons();

      const params = new URLSearchParams();
      params.append('page', currentPage);
      params.append('limit', limit);

      if (currentKeyword) {
          params.append('keyword', currentKeyword);
      }

      if (currentCategories && currentCategories.length > 0) {
          currentCategories.forEach(cat => params.append('categories[]', cat));
      }

      if (currentMinPrice !== null) {
          params.append('min_price', currentMinPrice);
      }

      if (currentMaxPrice !== null) {
          params.append('max_price', currentMaxPrice);
      }

      if (currentAdvancedSearch) {
          params.append('advanced_search', '1');
      }

      const url = `/api/products?${params.toString()}`;
      console.log('Fetching URL:', url);

      const xhr = new XMLHttpRequest();
      xhr.open('GET', url, true);
      xhr.onload = function() {
          setTimeout(() => {
              removeLoadingSkeletons();
              isLoading = false;

              if (xhr.status >= 200 && xhr.status < 300) {
                  try {
                      const response = JSON.parse(xhr.responseText);
                      console.log('API Response:', response); // Debug log

                      if (response && response.data) {
                          totalProducts = response.total || totalProducts;

                          const fragment = document.createDocumentFragment();
                          response.data.forEach(product => {
                              fragment.appendChild(createProductCard(product));
                          });
                          productGrid.appendChild(fragment);

                          console.log('Products added. Total in grid:', productGrid.children.length);
                      }
                  } catch (e) {
                      console.error('Error parsing response:', e);
                  }
              } else {
                  console.error('Error loading products:', xhr.status);
              }
          }, 500); // Minimum 500ms delay
      };

      xhr.onerror = function() {
          setTimeout(() => {
              removeLoadingSkeletons();
              isLoading = false;
              console.error('Network error loading products');
          }, 500);
      };

      xhr.send();
  }

  function performSearch(keyword) {
    // Hide carousel when searching
    const carousel = document.getElementById('home-carousel');
    if (carousel) {
      carousel.style.display = keyword ? 'none' : 'block';
    }

    currentKeyword = keyword;
    resetAndReload();
  }

  function resetAndReload() {
    // Reset pagination state
    currentPage = 0;
    totalProducts = 0;

    // Clear current products
    productGrid.innerHTML = '';

    // Load first page with new filters
    fetchProducts();
  }

  // Add filter change handler
  function handleFilterChange(filters) {
    currentCategories = filters.categories || [];
    currentMinPrice = filters.min_price || null;
    currentMaxPrice = filters.max_price || null;
    currentAdvancedSearch = filters.advanced_search || false;

    resetAndReload();
  }

  // --- EVENT LISTENERS & INITIALIZATION ---
  const debouncedSearch = debounce(performSearch, 500);

  if (searchInput) {
    searchInput.addEventListener('input', function(e) {
      debouncedSearch(e.target.value);
    });
  }

  const searchForm = searchInput ? searchInput.closest('form') : null;
  if (searchForm) {
    searchForm.addEventListener('submit', function(e) {
      e.preventDefault();
      performSearch(searchInput.value);
    });
  }

  // Listen for filter modal submissions
  document.addEventListener('filterApplied', function(e) {
    handleFilterChange(e.detail);
  });

  let scrollTimeout = null;
  window.addEventListener('scroll', function() {
    if (scrollTimeout) {
      clearTimeout(scrollTimeout);
    }
    scrollTimeout = setTimeout(() => {
      if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight - 1000) {
        fetchProducts();
      }
    }, 500);
  });

  // Carousel functionality
  (function() {
    const carousel = document.getElementById('home-carousel');
    if (!carousel) return;

    const slides = carousel.querySelectorAll('.carousel-slide');
    const dots = carousel.querySelectorAll('.dot');
    const prevBtn = carousel.querySelector('.prev');
    const nextBtn = carousel.querySelector('.next');

    let currentSlide = 0;
    let intervalId;

    function showSlide(index) {
      slides.forEach((slide, i) => {
        slide.classList.toggle('active', i === index);
      });
      dots.forEach((dot, i) => {
        dot.classList.toggle('active', i === index);
      });
      currentSlide = index;
    }

    function nextSlide() {
      showSlide((currentSlide + 1) % slides.length);
    }

    function prevSlide() {
      showSlide((currentSlide - 1 + slides.length) % slides.length);
    }

    function startTimer() {
      intervalId = setInterval(nextSlide, 5000);
    }

    function stopTimer() {
      if (intervalId) {
        clearInterval(intervalId);
      }
    }

    if (nextBtn) nextBtn.addEventListener('click', () => { stopTimer(); nextSlide(); startTimer(); });
    if (prevBtn) prevBtn.addEventListener('click', () => { stopTimer(); prevSlide(); startTimer(); });

    dots.forEach((dot, index) => {
      dot.addEventListener('click', () => {
        stopTimer();
        showSlide(index);
        startTimer();
      });
    });

    carousel.addEventListener('mouseenter', stopTimer);
    carousel.addEventListener('mouseleave', startTimer);

    startTimer();
  })();
</script>
