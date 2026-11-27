// Toggle submenu - Only when clicking the chevron icon
function toggleSubmenu(event) {
  event.preventDefault();
  event.stopPropagation();

  const icon = event.target;
  const wrapper = icon.closest(".sidebar-item-wrapper");
  const allWrappers = document.querySelectorAll(".sidebar-item-wrapper");

  // Close all other submenus
  allWrappers.forEach((w) => {
    if (w !== wrapper) {
      w.classList.remove("open");
    }
  });

  // Toggle current submenu
  wrapper.classList.toggle("open");
}

// Close submenu when clicking outside
document.addEventListener("click", function (event) {
  const sidebar = document.querySelector(".sidebar");
  const clickedInside = sidebar && sidebar.contains(event.target);

  if (!clickedInside) {
    const allWrappers = document.querySelectorAll(".sidebar-item-wrapper");
    allWrappers.forEach((w) => {
      w.classList.remove("open");
    });
  }
});

// Prevent submenu links from closing the menu
document.addEventListener("DOMContentLoaded", function () {
  const submenuItems = document.querySelectorAll(".submenu-item");
  submenuItems.forEach((item) => {
    item.addEventListener("click", function (e) {
      e.stopPropagation();
      // Optional: Close submenu after clicking a submenu item
      // const wrapper = this.closest('.sidebar-item-wrapper');
      // wrapper.classList.remove('open');
    });
  });
});

// Optional: Function to fetch posts (example)
/*
async function fetchPosts(page) {
  try {
    const response = await fetch(`/api/posts?page=${page}`);
    const data = await response.json();
    
    // Update posts grid with new data
    const postsGrid = document.querySelector('.latest-posts-grid');
    postsGrid.innerHTML = data.posts.map(post => `
      <article class="post-card">
        <div class="post-card-image">
          <img src="${post.image}" alt="${post.title}">
        </div>
        <div class="post-card-content">
          <div class="category-badge">
            <a href="#">${post.category}</a>
          </div>
          <h3 class="post-card-title">
            <a href="${post.url}">${post.title}</a>
          </h3>
          <div class="article-meta">
            <div class="date">
              <i class="fa-regular fa-calendar"></i>
              <span>${post.date}</span>
            </div>
          </div>
        </div>
      </article>
    `).join('');
  } catch (error) {
    console.error('Error fetching posts:', error);
  }
}
*/

// Prevent submenu links from closing the menu
document.addEventListener("DOMContentLoaded", function () {
  const submenuItems = document.querySelectorAll(".submenu-item");
  submenuItems.forEach((item) => {
    item.addEventListener("click", function (e) {
      e.stopPropagation();
    });
  });
});