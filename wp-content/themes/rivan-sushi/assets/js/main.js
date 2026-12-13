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

  // Hero banner carousel.
  document.querySelectorAll("[data-rivan-hero-carousel]").forEach((root) => {
    const slides = [...root.querySelectorAll("[data-rivan-hero-slide]")];
    if (slides.length < 2) return;

    const dots = [...root.querySelectorAll("[data-rivan-hero-dot]")];
    const intervalMs = 6000;
    const swipeThreshold = 40;
    let index = Math.max(
      0,
      slides.findIndex((slide) => slide.classList.contains("is-active"))
    );
    let timer = null;
    let touchStartX = 0;
    let touchStartY = 0;
    let touchDeltaX = 0;
    let swiping = false;

    const show = (nextIndex) => {
      index = (nextIndex + slides.length) % slides.length;
      slides.forEach((slide, i) => {
        const active = i === index;
        slide.classList.toggle("is-active", active);
        slide.hidden = !active;
        slide.setAttribute("aria-hidden", active ? "false" : "true");
      });
      dots.forEach((dot, i) => {
        const active = i === index;
        dot.classList.toggle("is-active", active);
        dot.setAttribute("aria-selected", active ? "true" : "false");
      });
    };

    const stop = () => {
      if (timer) {
        clearInterval(timer);
        timer = null;
      }
    };

    const start = () => {
      stop();
      timer = window.setInterval(() => show(index + 1), intervalMs);
    };

    dots.forEach((dot) => {
      dot.addEventListener("click", () => {
        const target = Number(dot.getAttribute("data-rivan-hero-dot"));
        if (Number.isNaN(target)) return;
        show(target);
        start();
      });
    });

    root.addEventListener(
      "touchstart",
      (event) => {
        if (event.touches.length !== 1) return;
        const touch = event.touches[0];
        touchStartX = touch.clientX;
        touchStartY = touch.clientY;
        touchDeltaX = 0;
        swiping = true;
        stop();
      },
      { passive: true }
    );

    root.addEventListener(
      "touchmove",
      (event) => {
        if (!swiping || event.touches.length !== 1) return;
        const touch = event.touches[0];
        touchDeltaX = touch.clientX - touchStartX;
        const touchDeltaY = touch.clientY - touchStartY;
        // Ignore mostly-vertical scrolls.
        if (Math.abs(touchDeltaY) > Math.abs(touchDeltaX)) {
          swiping = false;
        }
      },
      { passive: true }
    );

    root.addEventListener(
      "touchend",
      () => {
        if (!swiping) {
          start();
          return;
        }
        swiping = false;
        if (Math.abs(touchDeltaX) >= swipeThreshold) {
          show(touchDeltaX < 0 ? index + 1 : index - 1);
        }
        start();
      },
      { passive: true }
    );

    root.addEventListener("touchcancel", () => {
      swiping = false;
      start();
    });

    root.addEventListener("mouseenter", stop);
    root.addEventListener("mouseleave", start);
    root.addEventListener("focusin", stop);
    root.addEventListener("focusout", (event) => {
      if (!root.contains(event.relatedTarget)) start();
    });

    document.addEventListener("visibilitychange", () => {
      if (document.hidden) stop();
      else start();
    });

    start();
  });

  // Shared +/- quantity counters (cart, product, modal).
  const adjustQtyInput = (input, delta) => {
    if (!input || input.readOnly || input.disabled) return;
    const step = Math.max(1, parseFloat(input.step) || 1);
    const min = input.min !== "" ? parseFloat(input.min) : 0;
    const max = input.max !== "" ? parseFloat(input.max) : 99;
    const current = parseFloat(input.value);
    const base = Number.isFinite(current) ? current : min;
    let next = base + delta * step;
    if (Number.isFinite(min)) next = Math.max(min, next);
    if (Number.isFinite(max) && max > 0) next = Math.min(max, next);
    if (!Number.isInteger(step)) {
      input.value = String(next);
    } else {
      input.value = String(Math.round(next));
    }
    input.dispatchEvent(new Event("input", { bubbles: true }));
    input.dispatchEvent(new Event("change", { bubbles: true }));
  };

  document.addEventListener("click", (event) => {
    const minus = event.target.closest("[data-rivan-qty-minus]");
    const plus = event.target.closest("[data-rivan-qty-plus]");
    if (!minus && !plus) return;

    const wrap = (minus || plus).closest(".rivan-qty, .quantity");
    const input = wrap?.querySelector("input.qty, input[type='number']");
    if (!input) return;

    event.preventDefault();
    event.stopPropagation();
    adjustQtyInput(input, minus ? -1 : 1);
  });

  document.addEventListener(
    "blur",
    (event) => {
      const input = event.target;
      if (!input?.matches?.(".rivan-qty input, .quantity input.qty")) return;
      adjustQtyInput(input, 0);
    },
    true
  );

  // Cart page: auto-update totals when quantity changes (no Update cart button).
  (() => {
    const form = document.querySelector("form.woocommerce-cart-form");
    if (!form || !window.rivanTheme?.ajaxUrl) return;

    const nonceInput = form.querySelector('[name="woocommerce-cart-nonce"]');
    let timer = 0;
    let requestId = 0;

    const cartItemKeyFromInput = (input) => {
      const match = String(input?.name || "").match(/^cart\[(.+)\]\[qty\]$/);
      return match ? match[1] : "";
    };

    const applyFragments = (fragments) => {
      if (!fragments || typeof fragments !== "object") return;
      Object.keys(fragments).forEach((selector) => {
        document.querySelectorAll(selector).forEach((el) => {
          const wrap = document.createElement("div");
          wrap.innerHTML = fragments[selector];
          const next = wrap.firstElementChild;
          if (next) el.replaceWith(next);
        });
      });
    };

    const updateCartQty = async (input) => {
      const cartItemKey = cartItemKeyFromInput(input);
      if (!cartItemKey || !nonceInput) return;

      const row = input.closest(".rivan-cart-item, .cart_item");
      const cartRoot = document.querySelector(".rivan-cart");
      const thisRequest = ++requestId;

      row?.classList.add("is-updating");
      cartRoot?.classList.add("is-updating");

      const body = new FormData();
      body.append("action", "rivan_update_cart_qty");
      body.append("woocommerce-cart-nonce", nonceInput.value);
      body.append("cart_item_key", cartItemKey);
      body.append("quantity", String(input.value));

      try {
        const res = await fetch(window.rivanTheme.ajaxUrl, {
          method: "POST",
          credentials: "same-origin",
          body,
        });
        const json = await res.json();
        if (thisRequest !== requestId) return;

        if (!json?.success || !json.data) {
          throw new Error("update_failed");
        }

        const data = json.data;

        if (data.is_empty) {
          window.location.reload();
          return;
        }

        if (data.removed) {
          row?.remove();
        } else if (data.items?.[cartItemKey] && row) {
          const totalEl = row.querySelector(".rivan-cart-item__total");
          if (totalEl) totalEl.innerHTML = data.items[cartItemKey].subtotal;
          input.value = String(data.items[cartItemKey].quantity);
        }

        Object.entries(data.items || {}).forEach(([key, item]) => {
          const otherInput = form.querySelector(`input[name="cart[${key}][qty]"]`);
          const otherRow = otherInput?.closest(".rivan-cart-item, .cart_item");
          const totalEl = otherRow?.querySelector(".rivan-cart-item__total");
          if (totalEl && item?.subtotal) totalEl.innerHTML = item.subtotal;
        });

        if (data.cart_totals_html) {
          const totals = document.querySelector(".cart_totals, .rivan-cart-totals");
          if (totals) {
            const wrap = document.createElement("div");
            wrap.innerHTML = data.cart_totals_html;
            const next = wrap.firstElementChild;
            if (next) totals.replaceWith(next);
          }
        }

        if (data.cart_count_html) {
          document.querySelectorAll(".rivan-cart-count").forEach((el) => {
            const wrap = document.createElement("div");
            wrap.innerHTML = data.cart_count_html;
            const next = wrap.firstElementChild;
            if (next) el.replaceWith(next);
          });
        }

        applyFragments(data.fragments);
        document.body.dispatchEvent(new Event("updated_wc_div"));
        document.body.dispatchEvent(new CustomEvent("rivan_cart_updated", { detail: data }));
      } catch (_err) {
        if (thisRequest === requestId) {
          window.location.reload();
        }
      } finally {
        if (thisRequest === requestId) {
          row?.classList.remove("is-updating");
          cartRoot?.classList.remove("is-updating");
        }
      }
    };

    const scheduleUpdate = (input) => {
      if (!cartItemKeyFromInput(input)) return;
      window.clearTimeout(timer);
      timer = window.setTimeout(() => updateCartQty(input), 280);
    };

    form.addEventListener("change", (event) => {
      const input = event.target;
      if (!input?.matches?.("input.qty, .rivan-qty input")) return;
      scheduleUpdate(input);
    });
  })();

  // Toast notifications (cart / success / error).
  const ensureToastHost = () => {
    let host = document.querySelector("[data-rivan-toast-host]");
    if (host) return host;
    host = document.createElement("div");
    host.className = "rivan-toast-host";
    host.setAttribute("data-rivan-toast-host", "");
    host.setAttribute("aria-live", "polite");
    host.setAttribute("aria-relevant", "additions");
    document.body.appendChild(host);
    return host;
  };

  const showToast = (options = {}) => {
    const {
      title = window.rivanTheme?.i18n?.added || "",
      message = "",
      type = "success",
      duration = 4200,
    } = typeof options === "string" ? { title: options } : options;

    const host = ensureToastHost();
    const toast = document.createElement("div");
    toast.className = `rivan-toast rivan-toast--${type}`;
    toast.setAttribute("role", "status");

    const cartUrl = window.rivanTheme?.cartUrl || "";
    const viewCart = window.rivanTheme?.i18n?.viewCart || "";

    toast.innerHTML = `
      <span class="rivan-toast__icon" aria-hidden="true">${type === "error" ? "!" : "✓"}</span>
      <div class="rivan-toast__body">
        <p class="rivan-toast__title"></p>
        ${message ? `<p class="rivan-toast__message"></p>` : ""}
        ${type === "success" && cartUrl ? `<a class="rivan-toast__link" href="${cartUrl}"></a>` : ""}
      </div>
      <button type="button" class="rivan-toast__close" aria-label="${window.rivanTheme?.i18n?.close || "Close"}">×</button>
    `;

    const titleEl = toast.querySelector(".rivan-toast__title");
    const messageEl = toast.querySelector(".rivan-toast__message");
    const linkEl = toast.querySelector(".rivan-toast__link");
    if (titleEl) titleEl.textContent = title;
    if (messageEl) messageEl.textContent = message;
    if (linkEl) linkEl.textContent = viewCart;

    const remove = () => {
      toast.classList.remove("is-visible");
      window.setTimeout(() => toast.remove(), 280);
    };

    toast.querySelector(".rivan-toast__close")?.addEventListener("click", remove);
    host.appendChild(toast);
    requestAnimationFrame(() => toast.classList.add("is-visible"));

    if (duration > 0) {
      window.setTimeout(remove, duration);
    }

    return toast;
  };

  window.rivanToast = showToast;

  // WooCommerce loop AJAX add-to-cart toast.
  if (window.jQuery) {
    window.jQuery(document.body).on("added_to_cart", (_event, _fragments, _hash, $button) => {
      const btn = $button && $button.jquery ? $button.get(0) : $button;
      const name =
        ($button && $button.jquery && $button.data("product_name")) ||
        btn?.closest?.(".product, .rivan-card")?.querySelector?.(".woocommerce-loop-product__title, .rivan-card__title")?.textContent?.trim() ||
        "";
      showToast({
        title: window.rivanTheme?.i18n?.added || "",
        message: name,
        type: "success",
      });
    });
  }
})();
