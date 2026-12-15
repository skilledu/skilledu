
    SVGInject(document.querySelectorAll("img.injectable"));

    // Client-side instant blog search & filter
    document.addEventListener("DOMContentLoaded", function () {
      const searchInput = document.getElementById("blog-search-input");
      const searchForm = document.getElementById("blog-search-form");
      const cards = document.querySelectorAll(".blog-card-col");
      const noResults = document.getElementById("no-results-msg");
      const resetBtn = document.getElementById("reset-search-btn");

      // Card-level click handler to make anywhere on the card redirect to its page
      document.addEventListener("click", function (e) {
        const card = e.target.closest(".blog__post-item");
        if (card && !e.target.closest("a")) {
          const mainLink = card.querySelector(".title a") || card.querySelector("a.shine__animate-link") || card.querySelector("a.blog__read-more");
          if (mainLink && mainLink.getAttribute("href")) {
            window.location.href = mainLink.getAttribute("href");
          }
        }
      });

      function filterBlogs(query) {
        const q = (query || "").toLowerCase().trim();
        let matchCount = 0;

        cards.forEach(card => {
          const keywords = (card.getAttribute("data-keywords") || "").toLowerCase();
          const text = card.textContent.toLowerCase();

          if (!q || text.includes(q) || keywords.includes(q)) {
            card.style.display = "";
            matchCount++;
          } else {
            card.style.display = "none";
          }
        });

        if (noResults) {
          noResults.style.display = matchCount === 0 ? "block" : "none";
        }
      }

      if (searchForm) {
        searchForm.addEventListener("submit", function (e) {
          e.preventDefault();
          filterBlogs(searchInput.value);
        });
      }

      if (searchInput) {
        searchInput.addEventListener("input", function () {
          filterBlogs(this.value);
        });
      }

      if (resetBtn) {
        resetBtn.addEventListener("click", function () {
          if (searchInput) searchInput.value = "";
          filterBlogs("");
          if (history.pushState) {
            history.pushState(null, "", "/blog");
          }
        });
      }

      // Check query parameters
      const urlParams = new URLSearchParams(window.location.search);
      const searchParam = urlParams.get("search");
      if (searchParam) {
        if (searchInput) searchInput.value = searchParam;
        filterBlogs(searchParam);
      }
    });
  