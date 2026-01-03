<?php 
$pageTitle = "All for BL";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo $pageTitle; ?></title>
 <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- Navigation -->
  <nav class="main-nav">
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="about.php">About</a></li>
      <li><a href="series.php">Series</a></li>
      <li><a href="thoughts.php">Thoughts</a></li>
    </ul>
  </nav>

  <!-- Hero -->
  <section class="hero">
    <div class="hero-content">
      <h1>Just a girl</h1>
        <p style="font-family: 'Dancing Script', cursive; font-weight:400;">
    Who loves BL
    </p>
      <a href="#carousel" class="btn">Explore</a>
    </div>
  </section>

<!-- Carousel -->
<section class="carousel-section" id="carousel">
  <button class="carousel-arrow arrow-left"><i class="fas fa-chevron-left"></i></button>
  <div class="carousel-container" id="carouselContainer">
    <div class="carousel-card">
        <img src="https://i.pinimg.com/1200x/e4/63/d8/e463d8d7603c57e15ce002db80c99035.jpg">
      <div class="bookmark"><i class="fas fa-bookmark"></i></div>
    </div>
    <div class="carousel-card">
      <img src="https://i.pinimg.com/736x/52/cc/b0/52ccb00948a13006e2a569bdd956b986.jpg">
      <div class="bookmark"><i class="fas fa-bookmark"></i></div>
    </div>
    <div class="carousel-card">
        <img src="https://i.pinimg.com/736x/b9/11/86/b9118635de777cf2550bc0ad9e2d3017.jpg">
       <div class="bookmark"><i class="fas fa-bookmark"></i></div>
    </div>
    <div class="carousel-card">
      <img src="https://i.pinimg.com/736x/67/93/06/679306f8405b7417781ad2a006f5d435.jpg">
      <div class="bookmark"><i class="fas fa-bookmark"></i></div>
    </div>
    <div class="carousel-card">
        <img src="https://i.pinimg.com/736x/74/83/cd/7483cd0385a124e48c8db906722164b6.jpg">
       <div class="bookmark"><i class="fas fa-bookmark"></i></div>
    </div>
  
  </div>

  <button class="carousel-arrow arrow-right"><i class="fas fa-chevron-right"></i></button>

  <!-- Dots -->
  <div class="carousel-dots" id="carouselDots">
    <!-- JS will populate these to match pages -->
  </div>
</section>

<!-- BL Favorites Section -->
<section class="bl-section">
  <h2 class="section-title">All The Time Fave BL</h2>
  
  <div class="bl-grid">
    <div class="bl-item">
      <div class="image-placeholder">
        <img src="https://i.pinimg.com/736x/55/2c/37/552c378004f08374d090ae4c4b9df308.jpg" alt="Revenged Love BL Series">
      </div>
      <h3>Revenged Love</h3>
      <p>A rich man with a big snake and my forever always sulking baby, WeiWei.</p>
    </div>

    <div class="bl-item">
      <div class="image-placeholder">
        <img src="https://i.pinimg.com/736x/ad/c0/c6/adc0c67665e612d6e2de6ab467a3ee3d.jpg" alt="Khemjira BL Series">
      </div>
      <h3>Khemjira</h3>
      <p>A shaman and a boy who is cursed all his life and destined to die at 21.</p>
    </div>

    <div class="bl-item">
      <div class="image-placeholder">
        <img src="https://i.pinimg.com/1200x/c5/3c/15/c53c1522a51d413cdffc695811f25ef3.jpg" alt="2gether The Series BL">
      </div>
      <h3>2gether The Series</h3>
      <p>A fake relationship turns real between two popular university students in this sweet campus romance.</p>
    </div>
    
    <div class="bl-item">
      <div class="image-placeholder">
        <img src="https://i.pinimg.com/1200x/a7/a5/fc/a7a5fc56e005722c2f8d8620aa9c0342.jpg" alt="Bad Buddy BL Series">
      </div>
      <h3>Bad Buddy</h3>
      <p>Neighbors from rival families become unlikely roommates and discover unexpected love against all odds.</p>
    </div>
  </div>
</section>

<!-- Dream Destination Section -->
<section class="dream-destination">
  <h2 class="section-title">Dream Destination</h2>
  <p style="font-family: 'Dancing Script', cursive; font-size: 1.2rem; font-weight:400; margin: 10px 0 40px 0; color: #666;">
    I aspire to feel it underneath my skin, the beauty and everything intertwined
  </p>

  <div class="destination-grid" id="destinationGrid">
    <div class="destination-card">
      <img src="https://i.pinimg.com/736x/1a/2b/a1/1a2ba15c03c4bfc8317fa4fcb848763b.jpg" alt="Destination 1">
    </div>
    <div class="destination-card">
      <img src="https://i.pinimg.com/736x/34/2e/22/342e22d9146b5942a9fceadb202b6d55.jpg" alt="Destination 2">
    </div>
    <div class="destination-card">
      <img src="https://i.pinimg.com/1200x/93/e4/d0/93e4d0fba9964b1ca91975209ce714b3.jpg" alt="Destination 3">
    </div>
    <div class="destination-card">
      <img src="https://i.pinimg.com/736x/af/14/e1/af14e143bf6915b6ef27f8960747ea9f.jpg" alt="Destination 4">
    </div>
    <div class="destination-card">
      <img src="https://i.pinimg.com/1200x/47/b9/e0/47b9e0e218a5d53905583e2989244b3a.jpg" alt="Destination 5">
    </div>
    <div class="destination-card">
      <img src="https://i.pinimg.com/1200x/32/bd/d2/32bdd28530afb0ae08fe88e0616d9688.jpg" alt="Destination 6">
    </div>
     <div class="destination-card">
      <img src="https://i.pinimg.com/736x/0c/07/82/0c07821dd03db80d0ccee666e2ec8432.jpg" alt="Destination 5">
    </div>
    <div class="destination-card">
      <img src="https://i.pinimg.com/1200x/12/2e/ef/122eefd9d9c2f7ef7cc3a1bd394d946b.jpg" alt="Destination 6">
    </div>
</div>
</section>

<!-- Music -->
<section class="music-section">
  <h2 class="section-title">My Fave Thai Music</h2>
  <p>I just like to listen to this all the time even if I barely understand the lyrics.</p>

  <div class="music-grid">
    <div class="song">
      <h2>Same Page - Tilly Birds</h2>
      <iframe width="360" height="215" src="https://www.youtube.com/embed/afuEmcwDCqk?si=baMoInA1pj9JhRAS" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
    </div>
    
    <div class="song">
      <h2>Just Being Friendly - Nunew</h2>
      <iframe width="360" height="215" src="https://www.youtube.com/embed/JNsyZQFw4Vc?si=oDyXHTOJvFFP3rhH" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
    </div>
    
    <div class="song">
      <h2>Mantra - Keng Harit</h2>
      <iframe width="360" height="215" src="https://www.youtube.com/embed/2FCJamrtizQ?si=Fat5sbs0yf0MBDeR" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
    </div>
    
    <div class="song">
      <h2>Just Friends? - Nanon</h2>
      <iframe width="360" height="215" src="https://www.youtube.com/embed/uJyFDXKkHyQ?si=iZOUq7KUgQkXqAmF" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
    </div>
    
    <div class="song">
      <h2>Secret Love Story - YoungOhm</h2>
      <iframe width="360" height="215" src="https://www.youtube.com/embed/SI7zjhZefrM?si=NrpmpJeHc-P3mCrJ" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
    </div>
    
    <div class="song">
      <h2>Our Song - Nanon</h2>
      <iframe width="360" height="215" src="https://www.youtube.com/embed/uOKiFgaaxac?si=05dwxIZMlmHq_jP2" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
    </div>
  </div>
</section>
  <!-- Social -->
  <div class="social-icons">
    <a href="mailto:live.aela.amari@com" title="Email"><i class="fas fa-envelope"></i></a>
   </div>
 

  


  <!-- Scripts -->
  <script>
    // guard theme toggle (if you add the button later)
    const toggleBtn = document.getElementById('toggle-theme');
    if (toggleBtn) {
      const body = document.body;
      const icon = toggleBtn.querySelector('i');
      toggleBtn.addEventListener('click', () => {
        body.classList.toggle('dark-mode');
        if (icon) {
          icon.classList.toggle('fa-moon');
          icon.classList.toggle('fa-sun');
        }
      });
    }

    // Carousel: arrows + clickable dots (keeps your design & CSS)
    (function () {
      const carousel = document.getElementById('carouselContainer');
      const dotsContainer = document.getElementById('carouselDots');
      const btnLeft = document.querySelector('.arrow-left');
      const btnRight = document.querySelector('.arrow-right');
      if (!carousel || !dotsContainer) return;

      const cards = Array.from(carousel.querySelectorAll('.carousel-card'));
      if (!cards.length) return;

      const style = getComputedStyle(carousel);
      const gap = parseInt(style.gap || 24, 10) || 24;

      function cardWidth() {
        return Math.round(cards[0].getBoundingClientRect().width);
      }

      function visibleCount() {
        // how many cards fit into the visible carousel width (account for gap)
        return Math.max(1, Math.floor((carousel.clientWidth + gap) / (cardWidth() + gap)));
      }

      function pageWidth() {
        const v = visibleCount();
        return v * cardWidth() + Math.max(0, v - 1) * gap;
      }

      function pages() {
        return Math.max(1, Math.ceil(cards.length / visibleCount()));
      }

      function renderDots() {
        dotsContainer.innerHTML = '';
        for (let i = 0; i < pages(); i++) {
          const span = document.createElement('span');
          span.dataset.page = i;
          if (i === 0) span.classList.add('active');
          span.addEventListener('click', () => scrollToPage(i));
          dotsContainer.appendChild(span);
        }
      }

      function scrollToPage(pageIndex) {
        const pw = pageWidth();
        const maxLeft = carousel.scrollWidth - carousel.clientWidth;
        const left = Math.min(pageIndex * pw, maxLeft);
        carousel.scrollTo({ left, behavior: 'smooth' });
      }

      function updateDotsOnScroll() {
        const pw = pageWidth();
        const page = pw ? Math.round(carousel.scrollLeft / pw) : 0;
        const spans = dotsContainer.children;
        for (let i = 0; i < spans.length; i++) {
          spans[i].classList.toggle('active', i === page);
        }
      }

      // arrows: go to previous/next page
      if (btnRight) {
        btnRight.addEventListener('click', () => {
          const currentPage = Math.round(carousel.scrollLeft / pageWidth());
          const next = Math.min(pages() - 1, currentPage + 1);
          scrollToPage(next);
        });
      }
      if (btnLeft) {
        btnLeft.addEventListener('click', () => {
          const currentPage = Math.round(carousel.scrollLeft / pageWidth());
          const prev = Math.max(0, currentPage - 1);
          scrollToPage(prev);
        });
      }

      // debounce helper
      let resizeTimer;
      function debounce(fn, wait = 80) {
        return function () {
          clearTimeout(resizeTimer);
          resizeTimer = setTimeout(fn, wait);
        };
      }

      carousel.addEventListener('scroll', debounce(updateDotsOnScroll, 60));
      window.addEventListener('resize', debounce(() => { renderDots(); updateDotsOnScroll(); }, 120));

      // initial
      renderDots();
      updateDotsOnScroll();
    })();
  </script>
</body>
</html>
