(() => {
  const root = document.getElementById("rivan-product-modal");
  if (!root || !window.rivanTheme) return;

  const dialog = root.querySelector("[data-modal-dialog]");
  const media = root.querySelector("[data-modal-media]");
  const badge = root.querySelector("[data-modal-badge]");
  const title = root.querySelector("[data-modal-title]");
  const includes = root.querySelector("[data-modal-includes]");
  const note = root.querySelector("[data-modal-note]");
  const shortEl = root.querySelector("[data-modal-short]");
  const compositionWrap = root.querySelector("[data-modal-composition]");
  const compositionList = root.querySelector("[data-modal-composition-list]");
  const portionsWrap = root.querySelector("[data-modal-portions]");
  const portionsList = root.querySelector("[data-modal-portions-list]");
  const priceEl = root.querySelector("[data-modal-price]");
  const addBtn = root.querySelector("[data-modal-add]");
  const statusEl = root.querySelector("[data-modal-status]");

  let current = null;
  let selectedVariationId = 0;
  let lastFocus = null;
  const cache = new Map();

  const setStatus = (text, isError = false) => {
    if (!statusEl) return;
    statusEl.textContent = text || "";
    statusEl.hidden = !text;
    statusEl.classList.toggle("is-error", Boolean(isError));
  };

  const getQtyInput = () => root.querySelector("[data-modal-qty]");

  const readQty = () => {
    const input = getQtyInput();
    return Math.max(1, parseInt(String(input?.value || "1"), 10) || 1);
  };

  const setQty = (value) => {
    const input = getQtyInput();
    if (!input) return;
    const next = Math.max(1, Math.min(99, Number(value) || 1));
    input.value = String(next);
  };

  root.addEventListener("change", (event) => {
    if (event.target?.matches?.("[data-modal-qty]")) setQty(readQty());
  });

  const close = () => {
    root.classList.remove("is-open");
    root.setAttribute("aria-hidden", "true");
    document.body.classList.remove("rivan-modal-open");
    current = null;
    selectedVariationId = 0;
    setStatus("");
    if (dialog) dialog.classList.remove("is-loading");
    if (lastFocus && typeof lastFocus.focus === "function") lastFocus.focus();
  };

  const openShell = () => {
    root.classList.add("is-open");
    root.setAttribute("aria-hidden", "false");
    document.body.classList.add("rivan-modal-open");
    const closeBtn = root.querySelector("[data-modal-close]");
    if (closeBtn) closeBtn.focus();
  };

  const renderComposition = (items, label) => {
    if (!compositionWrap || !compositionList) return;
    compositionList.innerHTML = "";
    if (!items || !items.length) {
      compositionWrap.hidden = true;
      return;
    }
    compositionWrap.hidden = false;
    const heading = compositionWrap.querySelector("[data-modal-composition-label]");
    if (heading) heading.textContent = label || "";
    items.forEach((item) => {
      const li = document.createElement("li");
      li.textContent = item;
      compositionList.appendChild(li);
    });
  };

  const renderPortions = (product) => {
    if (!portionsWrap || !portionsList) return;
    portionsList.innerHTML = "";
    selectedVariationId = 0;

    if (product.type !== "variable" || !product.variations?.length) {
      portionsWrap.hidden = true;
      if (priceEl) priceEl.innerHTML = product.price_html || "";
      return;
    }

    portionsWrap.hidden = false;
    const heading = portionsWrap.querySelector("[data-modal-portions-label]");
    if (heading) heading.textContent = product.labels?.choose || "";

    product.variations.forEach((variation, index) => {
      const btn = document.createElement("button");
      btn.type = "button";
      btn.className = "rivan-modal__portion";
      const best = variation.best
        ? `<em class="rivan-modal__portion-badge">${product.labels?.best || ""}</em>`
        : "";
      btn.innerHTML = `<span>${variation.label}</span><span class="rivan-modal__portion-meta">${best}<strong>${variation.price_html}</strong></span>`;
      btn.disabled = !variation.is_in_stock;
      btn.addEventListener("click", () => {
        portionsList.querySelectorAll(".rivan-modal__portion").forEach((el) => el.classList.remove("is-active"));
        btn.classList.add("is-active");
        selectedVariationId = variation.id;
        if (priceEl) priceEl.innerHTML = variation.price_html || "";
      });
      if (index === 0 && variation.is_in_stock) {
        btn.classList.add("is-active");
        selectedVariationId = variation.id;
        if (priceEl) priceEl.innerHTML = variation.price_html || "";
      }
      portionsList.appendChild(btn);
    });
  };

  const fill = (product) => {
    current = product;
    if (media) {
      media.innerHTML = product.image
        ? `<img src="${product.image}" alt="${String(product.title || "").replace(/"/g, "&quot;")}" decoding="async" />`
        : "";
    }
    if (badge) {
      if (product.badge && product.badge_label) {
        badge.hidden = false;
        badge.className = `rivan-badge rivan-badge--${product.badge} rivan-badge--single`;
        badge.textContent = product.badge_label;
      } else {
        badge.hidden = true;
        badge.textContent = "";
      }
    }
    if (title) title.textContent = product.title || "";
    if (includes) {
      includes.textContent = product.includes || "";
      includes.hidden = !product.includes;
    }
    if (note) note.textContent = product.image_note || "";
    if (shortEl) {
      shortEl.textContent = product.short || "";
      shortEl.hidden = !product.short;
    }
    renderComposition(product.composition, product.labels?.composition);
    renderPortions(product);
    setQty(1);
    if (addBtn) {
      addBtn.textContent = product.labels?.add || "Add";
      addBtn.disabled = !product.is_purchasable || !product.is_in_stock;
    }
    if (product.type !== "variable" && priceEl) {
      priceEl.innerHTML = product.price_html || "";
    }
  };

  const readEmbeddedPayload = (host, productId) => {
    if (cache.has(productId)) return cache.get(productId);

    const node = host?.querySelector?.(".rivan-product-payload");
    if (!node) return null;

    try {
      const data = JSON.parse(node.textContent || "");
      if (data?.id) cache.set(String(data.id), data);
      return data;
    } catch (_err) {
      return null;
    }
  };

  const openProduct = (productId, host) => {
    const id = String(productId);
    const embedded = readEmbeddedPayload(host, id);

    // Instant open — no waiting spinner when payload is already on the card.
    if (embedded) {
      fill(embedded);
      setStatus("");
      if (dialog) dialog.classList.remove("is-loading");
      openShell();
      return;
    }

    setStatus(window.rivanTheme.i18n?.loading || "…");
    if (dialog) dialog.classList.add("is-loading");
    openShell();

    const url = new URL(window.rivanTheme.ajaxUrl);
    url.searchParams.set("action", "rivan_product_modal");
    url.searchParams.set("product_id", id);

    fetch(url.toString(), { credentials: "same-origin" })
      .then((res) => res.json())
      .then((json) => {
        if (!json?.success) throw new Error(json?.data?.message || "Error");
        cache.set(id, json.data);
        fill(json.data);
        setStatus("");
      })
      .catch((err) => setStatus(err.message || "Error", true))
      .finally(() => {
        if (dialog) dialog.classList.remove("is-loading");
      });
  };

  const addToCart = async () => {
    if (!current || !addBtn) return;
    if (current.type === "variable" && !selectedVariationId) {
      setStatus(current.labels?.choose || "", true);
      return;
    }

    addBtn.disabled = true;
    setStatus(window.rivanTheme.i18n?.loading || "…");

    const body = new FormData();
    body.append("action", "rivan_modal_add_to_cart");
    body.append("product_id", String(current.id));
    body.append("quantity", String(readQty()));
    if (selectedVariationId) body.append("variation_id", String(selectedVariationId));

    try {
      const res = await fetch(window.rivanTheme.ajaxUrl, {
        method: "POST",
        credentials: "same-origin",
        body,
      });
      const json = await res.json();
      if (!json?.success) throw new Error(json?.data?.message || "Error");

      document.querySelectorAll(".rivan-cart-count").forEach((el) => {
        if (json.data.count_html) {
          el.outerHTML = json.data.count_html;
        } else {
          el.textContent = String(json.data.cart_count ?? 0);
        }
      });

      const toastTitle = json.data.message || window.rivanTheme.i18n?.added || "";
      const toastMessage = json.data.product_name || current?.title || "";
      close();
      if (typeof window.rivanToast === "function") {
        window.rivanToast({
          title: toastTitle,
          message: toastMessage,
          type: "success",
        });
      } else {
        setStatus(toastTitle);
      }
      addBtn.disabled = false;
    } catch (err) {
      setStatus(err.message || "Error", true);
      addBtn.disabled = false;
      if (typeof window.rivanToast === "function") {
        window.rivanToast({
          title: err.message || "Error",
          type: "error",
        });
      }
    }
  };

  const addVariationToCart = async (button, productId, variationId, productName) => {
    if (!productId || !variationId || button.dataset.loading === "1") return;
    button.dataset.loading = "1";
    button.disabled = true;

    const body = new FormData();
    body.append("action", "rivan_modal_add_to_cart");
    body.append("product_id", String(productId));
    body.append("variation_id", String(variationId));
    body.append("quantity", "1");

    try {
      const res = await fetch(window.rivanTheme.ajaxUrl, {
        method: "POST",
        credentials: "same-origin",
        body,
      });
      const json = await res.json();
      if (!json?.success) throw new Error(json?.data?.message || "Error");

      document.querySelectorAll(".rivan-cart-count").forEach((el) => {
        if (json.data.count_html) {
          el.outerHTML = json.data.count_html;
        } else {
          el.textContent = String(json.data.cart_count ?? 0);
        }
      });

      if (typeof window.rivanToast === "function") {
        window.rivanToast({
          title: json.data.message || window.rivanTheme.i18n?.added || "",
          message: json.data.product_name || productName || "",
          type: "success",
        });
      }
    } catch (err) {
      if (typeof window.rivanToast === "function") {
        window.rivanToast({
          title: err.message || "Error",
          type: "error",
        });
      }
    } finally {
      button.dataset.loading = "0";
      button.disabled = false;
    }
  };

  document.addEventListener("click", (event) => {
    const portion = event.target.closest(".rivan-card__portion");
    if (portion) {
      event.preventDefault();
      event.stopPropagation();
      if (portion.disabled) return;
      const card = portion.closest(".rivan-card, .product");
      card?.querySelectorAll(".rivan-card__portion").forEach((el) => {
        const active = el === portion;
        el.classList.toggle("is-active", active);
        el.setAttribute("aria-pressed", active ? "true" : "false");
      });
      const add = card?.querySelector(".rivan-card__add");
      if (add) add.dataset.variationId = portion.dataset.variationId || "";
      return;
    }

    const cardAdd = event.target.closest(".rivan-card__add");
    if (cardAdd) {
      event.preventDefault();
      event.stopPropagation();
      const card = cardAdd.closest(".rivan-card, .product");
      const name = card?.querySelector(".rivan-card__title, .woocommerce-loop-product__title")?.textContent?.trim() || "";
      addVariationToCart(
        cardAdd,
        cardAdd.dataset.productId || card?.getAttribute("data-product-id"),
        cardAdd.dataset.variationId,
        name
      );
      return;
    }

    const addLink = event.target.closest(".add_to_cart_button, .ajax_add_to_cart, .rivan-btn--cart");
    if (addLink && addLink.closest(".rivan-card, .product")) {
      return;
    }

    const cardLink = event.target.closest(".rivan-card a.woocommerce-LoopProduct-link, .product a.woocommerce-LoopProduct-link");
    const card = event.target.closest(".rivan-card[data-product-id], .product[data-product-id]");
    if (cardLink || (card && event.target.closest(".rivan-card__media, .rivan-card__title, .woocommerce-loop-product__title"))) {
      const host = card || cardLink?.closest("[data-product-id]");
      const id = host?.getAttribute("data-product-id");
      if (!id) return;
      event.preventDefault();
      lastFocus = event.target;
      openProduct(id, host);
    }
  });

  root.querySelectorAll("[data-modal-close]").forEach((el) => {
    el.addEventListener("click", close);
  });

  root.addEventListener("click", (event) => {
    if (event.target === root) close();
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && root.classList.contains("is-open")) close();
  });

  if (addBtn) addBtn.addEventListener("click", addToCart);
})();
