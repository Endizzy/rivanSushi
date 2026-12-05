(() => {
  const nav = document.getElementById("rivan-cat-nav");
  const toggle = document.querySelector("[data-rivan-nav-toggle]");
  const header = document.querySelector(".rivan-header");
  const navHome = nav?.parentElement || null;
  const mq = window.matchMedia("(max-width: 1180px)");

  const syncNavTop = () => {
    if (!header) return;
    const bottom = Math.round(header.getBoundingClientRect().bottom);
    document.documentElement.style.setProperty("--rivan-nav-top", `${bottom}px`);
  };

  const mountNav = (open) => {
    if (!nav || !navHome) return;
    if (open && mq.matches) {
      syncNavTop();
      if (nav.parentElement !== document.body) {
        document.body.appendChild(nav);
      }
      return;
    }
    if (nav.parentElement !== navHome) {
      // Keep desktop grid order: after toggle, before tools.
      const tools = navHome.querySelector(".rivan-header__tools");
      if (tools) {
        navHome.insertBefore(nav, tools);
      } else {
        navHome.appendChild(nav);
      }
    }
  };

  const setOpen = (open) => {
    if (!nav || !toggle) return;
    mountNav(open);
    nav.classList.toggle("is-open", open);
    toggle.setAttribute("aria-expanded", open ? "true" : "false");
    document.documentElement.classList.toggle("rivan-nav-lock", open && mq.matches);
  };

  if (toggle && nav) {
    toggle.addEventListener("click", (event) => {
      event.stopPropagation();
      setOpen(!nav.classList.contains("is-open"));
    });

    nav.addEventListener("click", (event) => {
      const link = event.target.closest("a");
      if (link && mq.matches) {
        setOpen(false);
      }
    });

    document.addEventListener("click", (event) => {
      if (!nav.classList.contains("is-open")) return;
      if (nav.contains(event.target) || toggle.contains(event.target)) return;
      setOpen(false);
    });

    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape") setOpen(false);
    });

    window.addEventListener(
      "resize",
      () => {
        if (nav.classList.contains("is-open") && mq.matches) syncNavTop();
      },
      { passive: true }
    );

    const onViewportChange = () => {
      if (!mq.matches) setOpen(false);
    };

    if (typeof mq.addEventListener === "function") {
      mq.addEventListener("change", onViewportChange);
    } else if (typeof mq.addListener === "function") {
      mq.addListener(onViewportChange);
    }
  }

  // Custom shop sort dropdown.
  document.querySelectorAll("[data-rivan-sort]").forEach((form) => {
    const select = form.querySelector("select.orderby");
    const trigger = form.querySelector("[data-rivan-sort-trigger]");
    const menu = form.querySelector("[data-rivan-sort-menu]");
    const valueEl = form.querySelector("[data-rivan-sort-value]");
    if (!select || !trigger || !menu || !valueEl) return;

    const setOpen = (open) => {
      trigger.setAttribute("aria-expanded", open ? "true" : "false");
      menu.hidden = !open;
      form.classList.toggle("is-open", open);
    };

    trigger.addEventListener("click", (event) => {
      event.preventDefault();
      event.stopPropagation();
      setOpen(menu.hidden);
    });

    menu.addEventListener("click", (event) => {
      const option = event.target.closest("[role='option']");
      if (!option) return;
      const value = option.getAttribute("data-value");
      if (!value || value === select.value) {
        setOpen(false);
        return;
      }

      select.value = value;
      valueEl.textContent = option.textContent.trim();
      menu.querySelectorAll("[role='option']").forEach((item) => {
        item.setAttribute(
          "aria-selected",
          item === option ? "true" : "false"
        );
      });
      setOpen(false);
      select.dispatchEvent(new Event("change", { bubbles: true }));
      form.submit();
    });

    document.addEventListener("click", (event) => {
      if (!form.contains(event.target)) setOpen(false);
    });

    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape") setOpen(false);
    });
  });

  // Stagger product cards on load.
  document.querySelectorAll(".rivan-card, .products > li").forEach((el, i) => {
    el.style.animationDelay = `${Math.min(i * 0.05, 0.4)}s`;
  });
})();
