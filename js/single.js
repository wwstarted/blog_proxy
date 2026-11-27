// =============================================
// TABLE OF CONTENTS & SINGLE POST - COMPLETE FIX
// =============================================

document.addEventListener("DOMContentLoaded", () => {
  // Đợi plugin TOC render xong (Easy TOC thường render muộn)
  setTimeout(() => {
    initTOCActiveHighlight();
  }, 500);

  initShareButtons();
  initMobileTOCToggle();
  addSmoothAnimations();
});

// =============================================
// MOBILE TOC TOGGLE
// =============================================
function initMobileTOCToggle() {
  const mobileTocWrapper = document.querySelector(".mobile-toc-wrapper");
  if (!mobileTocWrapper) return;

  const tocTitle = mobileTocWrapper.querySelector(".mobile-toc-title");
  const tocContainer = mobileTocWrapper.querySelector(".mobile-toc-container");
  const toggleBtn = mobileTocWrapper.querySelector(".toc-toggle");

  if (!tocTitle || !tocContainer || !toggleBtn) return;

  function toggleTOC() {
    const isActive = tocContainer.classList.contains("active");
    if (isActive) {
      tocContainer.classList.remove("active");
      toggleBtn.classList.remove("active");
    } else {
      tocContainer.classList.add("active");
      toggleBtn.classList.add("active");
    }
  }

  tocTitle.addEventListener("click", (e) => {
    if (window.innerWidth <= 820) {
      toggleTOC();
    }
  });

  function checkScreenSize() {
    if (window.innerWidth > 820) {
      tocContainer.classList.remove("active");
      toggleBtn.classList.remove("active");
    }
  }

  let resizeTimeout;
  window.addEventListener("resize", () => {
    if (resizeTimeout) clearTimeout(resizeTimeout);
    resizeTimeout = setTimeout(checkScreenSize, 100);
  });

  checkScreenSize();
}

// =============================================
// TOC ACTIVE HIGHLIGHT + AUTO GENERATE TOC (NO PLUGIN)
// =============================================
function initTOCActiveHighlight() {

  const postContent = document.querySelector(".post-content");
  if (!postContent) {
    return;
  }

  // Quét tất cả h2, h3, h4 (không cần id trước)
  let headings = postContent.querySelectorAll("h2, h3, h4");

  // Tự động thêm id nếu chưa có
  headings.forEach((heading, index) => {
    if (!heading.id) {
      let text = heading.textContent.trim();

      // Tạo slug: lowercase, replace space bằng -, remove special chars
      let slug = text
        .toLowerCase()
        .replace(/\s+/g, "-")
        .replace(/[^\w\-]+/g, "")
        .replace(/\-\-+/g, "-")
        .replace(/^-+/, "")
        .replace(/-+$/, "");

      // QUAN TRỌNG: Nếu slug rỗng (tiếng Trung/ký tự đặc biệt), dùng fallback
      if (!slug || slug.length === 0) {
        slug = `heading-${index}`;
      }

      // Đảm bảo id unique (nếu trùng thì thêm số)
      let id = slug;
      let counter = 1;
      while (document.getElementById(id)) {
        id = `${slug}-${counter}`;
        counter++;
      }

      heading.id = id;
    }
  });

  // Bây giờ quét lại với id chắc chắn có
  headings = postContent.querySelectorAll("h2[id], h3[id], h4[id]");

  if (headings.length === 0) {
    return;
  }

  // Tạo cấu trúc TOC nested với số thứ tự ĐÚNG (1., 1.1., 1.1.1.)
  const tocList = document.createElement("ul");
  const stack = []; // lưu { level, counterIndex }
  const counters = [0, 0, 0, 0]; // index 0: H2, 1: H3, 2: H4, 3: H5...

  headings.forEach((heading) => {
    const level = parseInt(heading.tagName.charAt(1)); // 2,3,4
    const id = heading.id;
    const text = heading.textContent.trim();

    const li = document.createElement("li");
    const a = document.createElement("a");
    a.href = `#${id}`;

    // CHỈ H2 mới có số thứ tự
    if (level === 2) {
      const counterIndex = level - 2; // H2 → 0
      counters[counterIndex]++;

      // Reset các counter con
      for (let i = counterIndex + 1; i < counters.length; i++) {
        counters[i] = 0;
      }

      const numbering = counters[0] + ".";
      const numberSpan = document.createElement("span");
      numberSpan.className = "toc-number";
      numberSpan.textContent = numbering;

      const textSpan = document.createElement("span");
      textSpan.className = "toc-text";
      textSpan.textContent = text;

      a.append(numberSpan, document.createTextNode(" "), textSpan);
    } else {
      // H3, H4 KHÔNG có số - chỉ có text
      const textSpan = document.createElement("span");
      textSpan.className = "toc-text";
      textSpan.textContent = text;
      a.appendChild(textSpan);
    }

    // Giữ class cũ để CSS không bị ảnh hưởng
    if (level === 2) li.className = "ez-toc-heading-level-2";
    else if (level === 3) li.className = "ez-toc-heading-level-3";
    else if (level === 4) li.className = "ez-toc-heading-level-4";

    li.appendChild(a);

    // Xử lý nested chính xác theo level
    while (stack.length > 0 && stack[stack.length - 1].level >= level) {
      stack.pop();
    }

    if (stack.length === 0) {
      tocList.appendChild(li);
    } else {
      const parent = stack[stack.length - 1];
      if (!parent.ul) {
        parent.ul = document.createElement("ul");
        parent.li.appendChild(parent.ul);
      }
      parent.ul.appendChild(li);
    }

    // Đẩy vào stack
    stack.push({ level, li, ul: null });
  });

  // Chèn TOC vào cả desktop và mobile
  const desktopContainer = document.getElementById("desktop-toc-list");
  const mobileContainer = document.getElementById("mobile-toc-list");

  if (desktopContainer) {
    desktopContainer.innerHTML = "";
    desktopContainer.appendChild(tocList.cloneNode(true));
  }
  if (mobileContainer) {
    mobileContainer.innerHTML = "";
    mobileContainer.appendChild(tocList.cloneNode(true));
  }


  // ===== Từ đây trở đi giữ nguyên logic active cũ (chỉ thay allTocLinks) =====
  const allTocLinks = [
    ...document.querySelectorAll("#desktop-toc-list a[href^='#']"),
    ...document.querySelectorAll("#mobile-toc-list a[href^='#']"),
  ];

  if (allTocLinks.length === 0) return;

  const sections = [];
  headings.forEach((heading, index) => {
    const headingId = heading.id;
    const matchingLinks = allTocLinks.filter(
      (link) => link.getAttribute("href") === `#${headingId}`,
    );
    if (matchingLinks.length > 0) {
      sections.push({
        id: headingId,
        element: heading,
        links: matchingLinks,
        text: heading.textContent.trim(),
      });
    }
  });

  if (sections.length === 0) return;


  let isUserScrolling = true;
  let scrollTimeout;
  let lastActiveIndex = -1;

  function clearActive() {
    allTocLinks.forEach((link) => link.classList.remove("active"));
  }

  function setActive(links, sectionText) {
    clearActive();
    links.forEach((link) => link.classList.add("active"));
  }

  function updateActiveSection() {
    if (!isUserScrolling) return;

    const scrollPos = window.scrollY;
    const windowHeight = window.innerHeight;
    const docHeight = document.documentElement.scrollHeight;

    if (scrollPos + windowHeight >= docHeight - 100) {
      const lastSection = sections[sections.length - 1];
      if (lastActiveIndex !== sections.length - 1) {
        setActive(lastSection.links, lastSection.text);
        lastActiveIndex = sections.length - 1;
      }
      return;
    }

    const offset = 200;
    const triggerPoint = scrollPos + offset;

    let activeIndex = -1;
    for (let i = sections.length - 1; i >= 0; i--) {
      const sectionTop = sections[i].element.offsetTop;
      if (triggerPoint >= sectionTop) {
        activeIndex = i;
        break;
      }
    }

    if (activeIndex === -1 && sections.length > 0) {
      activeIndex = 0;
    }

    if (activeIndex !== -1 && activeIndex !== lastActiveIndex) {
      const section = sections[activeIndex];
      setActive(section.links, section.text);
      lastActiveIndex = activeIndex;
    }
  }

  function handleScroll() {
    isUserScrolling = true;
    if (scrollTimeout) clearTimeout(scrollTimeout);
    scrollTimeout = setTimeout(updateActiveSection, 50);
  }

  // Click handler - phần mới (thay thế toàn bộ phần cũ)
  allTocLinks.forEach((link) => {
    link.addEventListener("click", (e) => {
      e.preventDefault();
      const href = link.getAttribute("href");
      if (!href || href === "#") return;

      const targetId = href.substring(1);
      const targetElement = document.getElementById(targetId);
      if (!targetElement) return;

      const sectionIndex = sections.findIndex((s) => s.id === targetId);
      if (sectionIndex === -1) return;

      isUserScrolling = false;
      setActive(sections[sectionIndex].links, sections[sectionIndex].text);
      lastActiveIndex = sectionIndex;

      history.pushState(null, null, href);

      const isMobile = window.innerWidth <= 820;
      const offset = isMobile ? 60 : 80;

      if (isMobile) {
        const mobileContainer = document.querySelector(".mobile-toc-container");
        const toggleBtn = document.querySelector(
          ".mobile-toc-wrapper .toc-toggle",
        );

        if (mobileContainer && mobileContainer.classList.contains("active")) {
          // Đóng TOC
          mobileContainer.classList.remove("active");
          if (toggleBtn) toggleBtn.classList.remove("active");

          // Đợi animation đóng hoàn tất rồi mới scroll
          const onTransitionEnd = () => {
            window.scrollTo({
              top: targetElement.offsetTop - offset,
              behavior: "smooth",
            });
            mobileContainer.removeEventListener(
              "transitionend",
              onTransitionEnd,
            );
          };

          mobileContainer.addEventListener("transitionend", onTransitionEnd);

          // Phòng trường hợp transitionend không trigger (hiếm), fallback bằng timeout
          setTimeout(onTransitionEnd, 500);
        } else {
          // TOC đã đóng sẵn → scroll ngay
          window.scrollTo({
            top: targetElement.offsetTop - offset,
            behavior: "smooth",
          });
        }
      } else {
        // Desktop: scroll ngay
        window.scrollTo({
          top: targetElement.offsetTop - offset,
          behavior: "smooth",
        });
      }

      // Khôi phục flag sau khi scroll xong (an toàn)
      setTimeout(() => {
        isUserScrolling = true;
      }, 1500);
    });
  });

  window.addEventListener("scroll", handleScroll, { passive: true });

  // Initial load
  setTimeout(() => {
    const hash = window.location.hash;
    if (hash) {
      const targetId = hash.substring(1);
      const sectionIndex = sections.findIndex((s) => s.id === targetId);
      if (sectionIndex !== -1) {
        setActive(sections[sectionIndex].links, sections[sectionIndex].text);
        lastActiveIndex = sectionIndex;
        return;
      }
    }
    updateActiveSection();
  }, 100);

  window.addEventListener("hashchange", () => {
    setTimeout(updateActiveSection, 100);
  });

  let resizeTimeout;
  window.addEventListener("resize", () => {
    if (resizeTimeout) clearTimeout(resizeTimeout);
    resizeTimeout = setTimeout(updateActiveSection, 200);
  });

}

// =============================================
// SHARE BUTTONS
// =============================================
function initShareButtons() {
  const pageUrl = encodeURIComponent(window.location.href);
  const pageTitle = encodeURIComponent(document.title);

  const facebookBtn = document.querySelector(".share-facebook");
  if (facebookBtn) {
    facebookBtn.addEventListener("click", (e) => {
      e.preventDefault();
      const shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${pageUrl}`;
      window.open(shareUrl, "facebook-share", "width=600,height=400");
    });
  }

  const twitterBtn = document.querySelector(".share-twitter");
  if (twitterBtn) {
    twitterBtn.addEventListener("click", (e) => {
      e.preventDefault();
      const shareUrl = `https://twitter.com/intent/tweet?url=${pageUrl}&text=${pageTitle}`;
      window.open(shareUrl, "twitter-share", "width=600,height=400");
    });
  }

  const telegramBtn = document.querySelector(".share-telegram");
  if (telegramBtn) {
    telegramBtn.addEventListener("click", (e) => {
      e.preventDefault();
      const shareUrl = `https://t.me/share/url?url=${pageUrl}&text=${pageTitle}`;
      window.open(shareUrl, "telegram-share", "width=600,height=400");
    });
  }
}

// =============================================
// SMOOTH ANIMATIONS
// =============================================
function addSmoothAnimations() {
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry, index) => {
        if (entry.isIntersecting) {
          setTimeout(() => {
            entry.target.style.opacity = "1";
            entry.target.style.transform = "translateY(0)";
          }, index * 100);
          observer.unobserve(entry.target);
        }
      });
    },
    {
      threshold: 0.1,
      rootMargin: "0px 0px -50px 0px",
    },
  );

  document.querySelectorAll(".related-post-card").forEach((card) => {
    card.style.opacity = "0";
    card.style.transform = "translateY(30px)";
    card.style.transition = "opacity 0.6s ease, transform 0.6s ease";
    observer.observe(card);
  });
}
