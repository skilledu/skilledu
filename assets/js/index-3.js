
      // Centralized Blog Registry for Skilled.u Homepage
      // When adding new blogs, prepend them to this array (up to 4 will automatically display)
      (function () {
        const publishedBlogs = [
          {
            title: "Why Do Some Applications Need Java While Others Use C++?",
            date: "16 Nov, 2026",
            author: "Skilled.U",
            url: "blog/why-some-applications-use-java-others-cpp",
            image: "assets/img/blog/why-some-applications-use-java-others-cpp.jpg",
            alt: "Why Do Some Applications Need Java While Others Use C++?"
          },
          {
            title: "Frontend vs Backend vs Full Stack: Which Web Development Path Should You Choose?",
            date: "16 Nov, 2026",
            author: "Skilled.U",
            url: "blog/frontend-vs-backend-vs-full-stack",
            image: "assets/img/blog/frontend-vs-backend-vs-full-stack.jpg",
            alt: "Frontend vs Backend vs Full Stack: Which Web Development Path Should You Choose?"
          },
          {
            title: "How Does an API Help Different Applications Communicate?",
            date: "16 Nov, 2026",
            author: "Skilled.U",
            url: "blog/how-apis-help-applications-communicate",
            image: "assets/img/blog/how-apis-help-applications-communicate.jpg",
            alt: "How Does an API Help Different Applications Communicate?"
          },
          {
            title: "Why Is JavaScript Behind Almost Every Interactive Website?",
            date: "16 Nov, 2026",
            author: "Skilled.U",
            url: "blog/why-javascript-powers-interactive-websites",
            image: "assets/img/blog/why-javascript-powers-interactive-websites.jpg",
            alt: "Why Is JavaScript Behind Almost Every Interactive Website?"
          },
          {
            title: "Why Do Some Websites Feel Amazing While Others Feel Frustrating?",
            date: "16 Nov, 2026",
            author: "Skilled.U",
            url: "blog/why-some-websites-feel-amazing-others-frustrating",
            image: "assets/img/blog/why-some-websites-feel-amazing-others-frustrating.jpg",
            alt: "Why Do Some Websites Feel Amazing While Others Feel Frustrating?"
          },
          {
            title: "Can Machines Learn from Their Mistakes? Understanding Machine Learning",
            date: "16 Nov, 2026",
            author: "Skilled.U",
            url: "blog/can-machines-learn-from-their-mistakes",
            image: "assets/img/blog/can-machines-learn-from-their-mistakes.jpg",
            alt: "Can Machines Learn from Their Mistakes? Understanding Machine Learning"
          },
          {
            title: "Why Do Developers Use Frameworks Instead of Building Everything Manually?",
            date: "16 Nov, 2026",
            author: "Skilled.U",
            url: "blog/why-developers-use-frameworks",
            image: "assets/img/blog/why-developers-use-frameworks.jpg",
            alt: "Why Do Developers Use Frameworks Instead of Building Everything Manually?"
          },
          {
            title: "How GitHub Changed the Way Developers Work Together",
            date: "16 Nov, 2026",
            author: "Skilled.U",
            url: "blog/how-github-changed-developer-collaboration",
            image: "assets/img/blog/how-github-changed-developer-collaboration.jpg",
            alt: "How GitHub Changed the Way Developers Work Together"
          },
          {
            title: "What Makes a Website Fast, Secure and User-Friendly?",
            date: "16 Nov, 2026",
            author: "Skilled.U",
            url: "blog/what-makes-a-website-fast-secure-user-friendly",
            image: "assets/img/blog/what-makes-a-website-fast-secure-user-friendly.jpg",
            alt: "What Makes a Website Fast, Secure and User-Friendly?"
          },
          {
            title: "Can AI Think Like a Human? Understanding the Technology Behind AI Agents",
            date: "16 Nov, 2026",
            author: "Skilled.U",
            url: "blog/can-ai-think-like-a-human-ai-agents",
            image: "assets/img/blog/can-ai-think-like-a-human-ai-agents.jpg",
            alt: "Can AI Think Like a Human? Understanding the Technology Behind AI Agents"
          },
          {
            title: "What Does a Full-Stack Developer Actually Do? Skills, Tools, and Daily Responsibilities",
            date: "16 Nov, 2026",
            author: "Skilled.U",
            url: "blog/what-does-a-full-stack-developer-do",
            image: "assets/img/blog/what-does-a-full-stack-developer-do.jpg",
            alt: "What Does a Full-Stack Developer Actually Do? Skills, Tools, and Daily Responsibilities"
          },
          {
            title: "How Does YouTube Know Which Video You Might Watch Next?",
            date: "16 Nov, 2026",
            author: "Skilled.U",
            url: "blog/how-youtube-recommends-videos",
            image: "assets/img/blog/how-youtube-recommends-videos.png",
            alt: "How Does YouTube Know Which Video You Might Watch Next?"
          },
          {
            title: "How AI Helps Developer, 7 Ways Artificial Intelligence Is Changing Web Development",
            date: "14 Nov, 2026",
            author: "Skilled.U",
            url: "blog/how-ai-helps-developers",
            image: "assets/img/blog/how-ai-helps-developers.jpg",
            alt: "How AI Helps Developer, 7 Ways Artificial Intelligence Is Changing Web Development"
          }
        ];

        const grid = document.getElementById("home-blog-grid");
        if (!grid) return;

        // Card-level click handler to make anywhere on the card redirect to its page
        document.addEventListener("click", function (e) {
          const card = e.target.closest(".home-blog-area .blog__post-item");
          if (card && !e.target.closest("a")) {
            const mainLink = card.querySelector(".title a") || card.querySelector("a.shine__animate-link");
            if (mainLink && mainLink.getAttribute("href")) {
              window.location.href = mainLink.getAttribute("href");
            }
          }
        });

        // Automatically display up to the latest four published blogs if additional blogs exist
        if (publishedBlogs.length > 0) {
          grid.innerHTML = "";
          const latestBlogs = publishedBlogs.slice(0, 4);
          latestBlogs.forEach((blog, index) => {
            const col = document.createElement("div");
            col.className = latestBlogs.length === 2
              ? "col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-6"
              : (latestBlogs.length === 3
                ? "col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 col-xxl-4"
                : (latestBlogs.length === 1 ? "col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-6" : "col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 col-xxl-3"));

            const article = document.createElement("article");
            article.className = "blog__post-item shine__animate-item";

            const thumb = document.createElement("div");
            thumb.className = "blog__post-thumb";
            const thumbLink = document.createElement("a");
            thumbLink.href = String(blog.url || "#");
            thumbLink.className = "shine__animate-link";
            const img = document.createElement("img");
            img.src = String(blog.image || "");
            img.alt = String(blog.alt || "");
            thumbLink.appendChild(img);
            thumb.appendChild(thumbLink);

            const content = document.createElement("div");
            content.className = "blog__post-content";

            const meta = document.createElement("div");
            meta.className = "blog__post-meta";
            const ul = document.createElement("ul");
            ul.className = "list-wrap";

            const dateLi = document.createElement("li");
            const dateIcon = document.createElement("i");
            dateIcon.className = "flaticon-calendar";
            dateLi.appendChild(dateIcon);
            dateLi.appendChild(document.createTextNode(" " + String(blog.date || "")));

            const authorLi = document.createElement("li");
            const authorIcon = document.createElement("i");
            authorIcon.className = "flaticon-user-1";
            authorLi.appendChild(authorIcon);
            authorLi.appendChild(document.createTextNode(" by "));
            const authorLink = document.createElement("a");
            authorLink.href = String(blog.url || "#");
            authorLink.textContent = String(blog.author || "");
            authorLi.appendChild(authorLink);

            ul.appendChild(dateLi);
            ul.appendChild(authorLi);
            meta.appendChild(ul);

            const titleEl = document.createElement("h3");
            titleEl.className = "title";
            const titleLink = document.createElement("a");
            titleLink.href = String(blog.url || "#");
            titleLink.textContent = String(blog.title || "");
            titleEl.appendChild(titleLink);

            content.appendChild(meta);
            content.appendChild(titleEl);
            article.appendChild(thumb);
            article.appendChild(content);
            col.appendChild(article);
            grid.appendChild(col);
          });
        }
      })();
    