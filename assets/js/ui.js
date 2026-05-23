function initUI() {
  const header = document.querySelector(".site-header");
  const banner = document.querySelector(".hero-slider");
  const rightCards = document.querySelector(".right-cards");
  const scrollTopBtn = document.querySelector(".scroll-top");

  function getBannerBottom() {
    return banner ? banner.offsetTop + banner.offsetHeight : 0;
  }

  // Sticky Header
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

  // Content Animation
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

  // Right Cards
  if (rightCards) {
    function isNearBottom() {
      const scrollY = window.scrollY;
      const windowHeight = window.innerHeight;
      const docHeight = document.documentElement.scrollHeight;

      return scrollY + windowHeight > docHeight - 150;
    }

    function getRightCardsThreshold() {
      if (banner) {
        return getBannerBottom() - 300;
      }

      return 300;
    }

    function toggleRightCards() {
      const threshold = getRightCardsThreshold();

      if (window.scrollY > threshold && !isNearBottom()) {
        rightCards.classList.add("visible");
      } else {
        rightCards.classList.remove("visible");
      }
    }

    window.addEventListener("scroll", toggleRightCards);

    toggleRightCards();
  }

  // Scroll Top
  if (scrollTopBtn) {
    function getScrollTopThreshold() {
      if (banner) {
        return getBannerBottom() - 100;
      }

      return 200;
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
      window.scrollTo({
        top: 0,
        behavior: "smooth",
      });
    });
  }

  // Fade Up
  const fadeUpSections = document.querySelectorAll(".fade-up");

  if (fadeUpSections.length) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("animated");

            observer.unobserve(entry.target);
          }
        });
      },
      {
        threshold: 0.15,
      },
    );

    fadeUpSections.forEach((section) => {
      observer.observe(section);
    });
  }
}
