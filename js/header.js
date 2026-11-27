// Add scrolled class to header when scrolling
let lastScrollTop = 0;
const header = document.querySelector("header");

window.addEventListener("scroll", function () {
  const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

  if (scrollTop > 50) {
    header.classList.add("scrolled");
  } else {
    header.classList.remove("scrolled");
  }

  lastScrollTop = scrollTop;
});

// Close mobile menu when clicking overlay
document.addEventListener("click", function (e) {
  const mainNav = document.querySelector(".main-nav");
  const mobileToggle = document.querySelector(".mobile-menu-toggle");

  if (
    mainNav &&
    mainNav.classList.contains("active") &&
    !mainNav.contains(e.target) &&
    !mobileToggle.contains(e.target)
  ) {
    mainNav.classList.remove("active");
    document.body.style.overflow = "";
  }
});

// Mobile Mega Menu Toggle
document.addEventListener("DOMContentLoaded", function () {
  if (window.innerWidth <= 768) {
    const menuItems = document.querySelectorAll(
      ".main-menu > li.has-mega-menu > a",
    );

    menuItems.forEach((item) => {
      item.addEventListener("click", function (e) {
        e.preventDefault();
        const parent = this.parentElement;
        const wasActive = parent.classList.contains("active");

        // Close all other mega menus
        document
          .querySelectorAll(".main-menu > li.has-mega-menu")
          .forEach((li) => {
            li.classList.remove("active");
          });

        // Toggle current menu
        if (!wasActive) {
          parent.classList.add("active");
        }
      });
    });
  }
});

// Mobile search toggle
function toggleMobileSearch() {
  const searchBox = document.querySelector(".search-box");

  if (searchBox.classList.contains("active")) {
    searchBox.classList.remove("active");
  } else {
    searchBox.classList.add("active");
    setTimeout(() => {
      const input = searchBox.querySelector("input");
      if (input) {
        input.focus();
      }
    }, 100);
  }
}

// Close mobile search when clicking outside
document.addEventListener("click", function (event) {
  const searchBox = document.querySelector(".search-box");
  const searchIcon = document.querySelector(".search-box i");

  if (
    window.innerWidth <= 1024 &&
    searchBox &&
    searchBox.classList.contains("active")
  ) {
    if (!searchBox.contains(event.target) && event.target !== searchIcon) {
      searchBox.classList.remove("active");
    }
  }
});

// Language Selector
document.addEventListener("DOMContentLoaded", function () {
  const languageSelector = document.querySelector(".language-selector");
  const languageBtn = document.querySelector(".language-btn");
  const languageDropdown = document.querySelector(".language-dropdown");

  if (languageBtn && languageSelector && languageDropdown) {
    languageBtn.addEventListener("click", function (e) {
      e.stopPropagation();
      languageSelector.classList.toggle("active");
      const expanded = languageSelector.classList.contains("active");
      languageBtn.setAttribute("aria-expanded", expanded ? "true" : "false");
      languageDropdown.setAttribute("aria-hidden", expanded ? "false" : "true");
    });

    document.addEventListener("click", function (e) {
      if (!languageSelector.contains(e.target)) {
        languageSelector.classList.remove("active");
        languageBtn.setAttribute("aria-expanded", "false");
        languageDropdown.setAttribute("aria-hidden", "true");
      }
    });
  }
});

// Mobile Sidebar Functions
function openMobileMenu() {
  const sidebar = document.getElementById("mobileSidebar");
  const body = document.body;

  // Mở sidebar
  sidebar.classList.add("active");
  body.classList.add("sidebar-open");
}

function closeMobileMenu() {
  const sidebar = document.getElementById("mobileSidebar");
  const body = document.body;

  sidebar.classList.remove("active");
  body.classList.remove("sidebar-open");

  // Đóng tất cả submenu khi đóng sidebar
  document.querySelectorAll(".mobile-item.active").forEach((item) => {
    item.classList.remove("active");
  });
}

// Toggle submenu
document.addEventListener("DOMContentLoaded", function () {
  const mobileLinks = document.querySelectorAll(".mobile-link");

  mobileLinks.forEach((link) => {
    link.addEventListener("click", function (e) {
      e.preventDefault();
      const parent = this.closest(".mobile-item");
      const wasActive = parent.classList.contains("active");

      // Đóng tất cả submenu khác cùng cấp
      const siblings = parent.parentElement.querySelectorAll(".mobile-item");
      siblings.forEach((sibling) => {
        if (sibling !== parent) {
          sibling.classList.remove("active");
        }
      });

      // Toggle submenu hiện tại
      if (wasActive) {
        parent.classList.remove("active");
      } else {
        parent.classList.add("active");
      }
    });
  });

  // Đóng sidebar khi click vào link không có submenu
  const mobileDirectLinks = document.querySelectorAll(".mobile-item > a");
  mobileDirectLinks.forEach((link) => {
    link.addEventListener("click", function () {
      closeMobileMenu();
    });
  });

  // Đóng sidebar khi click vào submenu link
  const submenuLinks = document.querySelectorAll(".mobile-submenu a");
  submenuLinks.forEach((link) => {
    link.addEventListener("click", function () {
      closeMobileMenu();
    });
  });
});

// Đóng sidebar khi nhấn ESC
document.addEventListener("keydown", function (e) {
  if (e.key === "Escape") {
    const sidebar = document.getElementById("mobileSidebar");
    if (sidebar && sidebar.classList.contains("active")) {
      closeMobileMenu();
    }
  }
});

// Đóng sidebar khi resize về desktop
let resizeTimer;
window.addEventListener("resize", function () {
  clearTimeout(resizeTimer);
  resizeTimer = setTimeout(function () {
    if (window.innerWidth > 1024) {
      closeMobileMenu();
    }
  }, 250);
});

// Fix mega menu position based on header height + admin bar
function updateMegaMenuPosition() {
  const header = document.querySelector("header");
  const megaMenus = document.querySelectorAll(".mega-menu");

  if (header && megaMenus.length > 0) {
    // Lấy vị trí thực tế của header bottom (bao gồm cả admin bar)
    const headerRect = header.getBoundingClientRect();
    const headerBottom = headerRect.bottom;

    megaMenus.forEach((menu) => {
      menu.style.top = `${headerBottom}px`;
    });
  }
}

// Update on page load
document.addEventListener("DOMContentLoaded", updateMegaMenuPosition);

// Update on window resize
let resizeTimeout;
window.addEventListener("resize", function () {
  clearTimeout(resizeTimeout);
  resizeTimeout = setTimeout(updateMegaMenuPosition, 100);
});

// Update on scroll (for sticky header with changing height)
window.addEventListener("scroll", function () {
  updateMegaMenuPosition();
});

// Watch for WordPress admin bar changes
if (document.getElementById("wpadminbar")) {
  // Update position after a short delay to ensure admin bar is rendered
  setTimeout(updateMegaMenuPosition, 100);

  // Create observer for admin bar changes
  const observer = new MutationObserver(updateMegaMenuPosition);
  const adminBar = document.getElementById("wpadminbar");
  if (adminBar) {
    observer.observe(adminBar, {
      attributes: true,
      childList: true,
      subtree: true,
    });
  }
}

// Custom Polylang Flags với local images
document.addEventListener("DOMContentLoaded", function () {
  // Lấy base URL của theme từ một stylesheet link
  const stylesheetLink = document.querySelector('link[href*="style.css"]');
  let themeUrl = "";

  if (stylesheetLink) {
    // Lấy URL của theme từ stylesheet
    themeUrl = stylesheetLink.href.split("/style.css")[0];
  } else {
    // Fallback: construct từ location
    // Giả sử structure: /wp-content/themes/blog9proxy/
    themeUrl = window.location.origin + "/wp-content/themes/blog9proxy";
  }

  // Map language codes với local flag paths
  // Dựa vào tên files trong thư mục images: china.png, united-states.png, vietnam.png
  const customFlags = {
    en: themeUrl + "/images/united-states.png",
    vi: themeUrl + "/images/vietnam.png",
    zh: themeUrl + "/images/china.png",
  };

  // Tìm tất cả flag images trong language selector
  const flagImages = document.querySelectorAll(
    ".language-btn .flag-circle img, .language-option .flag-circle img",
  );

  flagImages.forEach((img) => {
    // Lấy alt text để xác định ngôn ngữ
    const alt = img.getAttribute("alt");

    if (!alt) return;

    let langCode = null;

    // Map alt text với language code
    if (alt.includes("English")) {
      langCode = "en";
    } else if (alt.includes("Tiếng Việt") || alt.includes("Vietnamese")) {
      langCode = "vi";
    } else if (alt.includes("中文") || alt.includes("Chinese")) {
      langCode = "zh";
    }

    // Nếu tìm được language code, thay đổi src sang local path
    if (langCode && customFlags[langCode]) {
      img.src = customFlags[langCode];
      img.style.display = "block";
      img.style.width = "100%";
      img.style.height = "100%";
      img.style.objectFit = "cover";

    }
  });
});
