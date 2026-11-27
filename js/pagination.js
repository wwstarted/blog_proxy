/**
 * ============================================================================
 * PAGINATION JAVASCRIPT - HỖ TRỢ HOME, CATEGORY, SEARCH, AUTHOR
 * ============================================================================
 */

(function () {
  "use strict";

  // Khởi tạo khi DOM ready
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }

  function init() {
    const pagination = document.querySelector(".pagination");
    if (!pagination) return;

    // Sử dụng event delegation cho hiệu suất tốt
    pagination.addEventListener("click", handleClick);
  }

  function handleClick(e) {
    const btn = e.target.closest(".pagination-btn");

    // Bỏ qua nếu không phải button hoặc button disabled
    if (!btn || btn.disabled || btn.classList.contains("dots")) {
      return;
    }

    const pageNum = parseInt(btn.dataset.page, 10);

    // Validate page number
    if (!pageNum || pageNum < 1) {
      return;
    }

    e.preventDefault();
    goToPage(pageNum);
  }

  function goToPage(pageNum) {
    const url = buildPageUrl(pageNum);
    window.location.href = url;
  }

  function buildPageUrl(pageNum) {
    const currentUrl = new URL(window.location.href);
    let pathname = currentUrl.pathname;
    const searchParam = currentUrl.searchParams.get("s");

    // Remove trailing slash for processing
    pathname = pathname.replace(/\/$/, "");

    // Remove existing /page/X
    pathname = pathname.replace(/\/page\/\d+$/, "");

    // Kiểm tra page type
    const isSearch = searchParam && searchParam.trim() !== "";
    const isAuthor = pathname.includes("/author/");

    let finalUrl = "";

    if (isSearch) {
      // SEARCH PAGE
      if (pageNum === 1) {
        finalUrl = pathname + "/?s=" + encodeURIComponent(searchParam);
      } else {
        finalUrl =
          pathname +
          "/page/" +
          pageNum +
          "/?s=" +
          encodeURIComponent(searchParam);
      }
    } else if (isAuthor) {
      // AUTHOR PAGE - GIỮ NGUYÊN AUTHOR SLUG
      if (pageNum === 1) {
        finalUrl = pathname + "/";
      } else {
        finalUrl = pathname + "/page/" + pageNum + "/";
      }
    } else {
      // NORMAL PAGE (Home / Category)
      if (pageNum === 1) {
        finalUrl = pathname + "/";
      } else {
        finalUrl = pathname + "/page/" + pageNum + "/";
      }
    }

    return finalUrl;
  }
})();
