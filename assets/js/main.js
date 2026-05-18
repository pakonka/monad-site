document.addEventListener("DOMContentLoaded", function () {
  // --- Các phần tử DOM ---
  const header = document.querySelector(".site-header");
  const banner = document.querySelector(".hero-slider");
  const rightCards = document.querySelector(".right-cards");
  const scrollTopBtn = document.querySelector(".scroll-top");

  // --- Hàm lấy vị trí đáy banner ---
  function getBannerBottom() {
    return banner ? banner.offsetTop + banner.offsetHeight : 0;
  }

  // --- 1. Sticky header (dính khi cuộn qua banner 300px) ---
  function checkSticky() {
    if (!banner) {
      header.classList.add("is-sticky");
      return;
    }
    const bannerBottom = getBannerBottom();
    if (window.scrollY > bannerBottom) {
      header.classList.add("is-sticky");
    } else {
      header.classList.remove("is-sticky");
    }
  }
  window.addEventListener("scroll", checkSticky);
  checkSticky();

  // ---Slider Fade
  const slides = document.querySelectorAll(".hero-slider .slide");
  if (slides.length) {
    let current = 0;

    setInterval(() => {
      slides[current].classList.remove("active");

      current = (current + 1) % slides.length;

      slides[current].classList.add("active");
    }, 5000);
  }

  // --- 3. Kích hoạt hiệu ứng nội dung một lần (class content-activated) ---
  let contentActivated = false;
  function activateContentOnce() {
    if (contentActivated || !banner) return;
    const bannerBottom = getBannerBottom();
    if (window.scrollY > bannerBottom - 300) {
      document.body.classList.add("content-activated");
      contentActivated = true;
      window.removeEventListener("scroll", activateContentOnce);
    }
  }
  window.addEventListener("scroll", activateContentOnce);
  activateContentOnce();
  // --- 4. Right cards: hiện khi scroll qua ngưỡng và chưa gần cuối trang ---
  if (rightCards) {
    // Hàm kiểm tra gần cuối trang
    function isNearBottom() {
      const scrollY = window.scrollY;
      const windowHeight = window.innerHeight;
      const docHeight = document.documentElement.scrollHeight;
      return scrollY + windowHeight > docHeight - 150; // cách cuối 150px
    }

    // Hàm lấy ngưỡng hiển thị
    function getRightCardsThreshold() {
      if (banner) {
        const bannerBottom = banner.offsetTop + banner.offsetHeight;
        return bannerBottom - 300; // qua banner 300px
      } else {
        return 300; // trang blog: cuộn xuống 300px
      }
    }

    function toggleRightCards() {
      const scrollY = window.scrollY;
      const threshold = getRightCardsThreshold();
      if (scrollY > threshold && !isNearBottom()) {
        rightCards.classList.add("visible");
      } else {
        rightCards.classList.remove("visible");
      }
    }

    window.addEventListener("scroll", toggleRightCards);
    toggleRightCards();
  }

  // --- 5. Nút Scroll to Top: hiện khi scroll qua ngưỡng (có banner hoặc không) ---
  if (scrollTopBtn) {
    function getScrollTopThreshold() {
      if (banner) {
        const bannerBottom = banner.offsetTop + banner.offsetHeight;
        return bannerBottom - 100;
      } else {
        return 200; // blog: cuộn xuống 200px
      }
    }

    function toggleScrollTop() {
      const threshold = getScrollTopThreshold();
      if (window.scrollY > threshold) {
        scrollTopBtn.classList.add("show");
      } else {
        scrollTopBtn.classList.remove("show");
      }
    }

    window.addEventListener("scroll", toggleScrollTop);
    toggleScrollTop();

    scrollTopBtn.addEventListener("click", () => {
      window.scrollTo({ top: 0, behavior: "smooth" });
    });
  }

  const fadeUpSections = document.querySelectorAll(".fade-up");
  if (fadeUpSections.length) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("animated");
            observer.unobserve(entry.target); // chỉ kích hoạt một lần
          }
        });
      },
      { threshold: 0.15 },
    ); // 15% section hiện ra thì kích hoạt
    fadeUpSections.forEach((section) => observer.observe(section));
  }
});
