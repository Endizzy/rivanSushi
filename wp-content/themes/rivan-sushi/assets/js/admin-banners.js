(() => {
  const list = document.getElementById("rivan-banners-list");
  const addBtn = document.getElementById("rivan-banners-add");
  const tpl = document.getElementById("rivan-banner-tpl");
  if (!list || !addBtn || !tpl) return;

  const i18n = window.rivanBannersAdmin?.i18n || {};
  let mediaFrame = null;

  const renumber = () => {
    const cards = [...list.querySelectorAll("[data-rivan-banner-card]")];
    cards.forEach((card, index) => {
      const num = card.querySelector("[data-rivan-banner-num]");
      if (num) num.textContent = String(index + 1);

      card.querySelectorAll("[name]").forEach((input) => {
        const name = input.getAttribute("name");
        if (!name) return;
        input.setAttribute(
          "name",
          name.replace(/rivan_banners\[[^\]]+]/, `rivan_banners[${index}]`)
        );
      });
    });
  };

  const bindCard = (card) => {
    const pick = card.querySelector("[data-rivan-banner-pick]");
    const clear = card.querySelector("[data-rivan-banner-clear]");
    const preview = card.querySelector("[data-rivan-banner-preview]");
    const imageInput = card.querySelector("[data-rivan-banner-image-id]");
    const up = card.querySelector("[data-rivan-banner-up]");
    const down = card.querySelector("[data-rivan-banner-down]");
    const remove = card.querySelector("[data-rivan-banner-remove]");

    pick?.addEventListener("click", (event) => {
      event.preventDefault();
      if (typeof wp === "undefined" || !wp.media) return;

      if (!mediaFrame) {
        mediaFrame = wp.media({
          title: i18n.choose || "Choose image",
          button: { text: i18n.use || "Use image" },
          multiple: false,
          library: { type: "image" },
        });
      }

      mediaFrame.off("select");
      mediaFrame.on("select", () => {
        const attachment = mediaFrame.state().get("selection").first().toJSON();
        if (!imageInput || !preview) return;
        imageInput.value = String(attachment.id);
        const src =
          attachment.sizes?.medium?.url ||
          attachment.sizes?.thumbnail?.url ||
          attachment.url;
        preview.innerHTML = `<img src="${src}" alt="">`;
        if (clear) clear.disabled = false;
        if (pick) pick.textContent = i18n.change || "Change image";
      });

      mediaFrame.open();
    });

    clear?.addEventListener("click", (event) => {
      event.preventDefault();
      if (!imageInput || !preview) return;
      imageInput.value = "0";
      preview.innerHTML = `<span class="rivan-banner-card__placeholder">${
        i18n.choose || "No image"
      }</span>`;
      clear.disabled = true;
      if (pick) pick.textContent = i18n.choose || "Choose image";
    });

    up?.addEventListener("click", (event) => {
      event.preventDefault();
      const prev = card.previousElementSibling;
      if (prev) {
        list.insertBefore(card, prev);
        renumber();
      }
    });

    down?.addEventListener("click", (event) => {
      event.preventDefault();
      const next = card.nextElementSibling;
      if (next) {
        list.insertBefore(next, card);
        renumber();
      }
    });

    remove?.addEventListener("click", (event) => {
      event.preventDefault();
      const cards = list.querySelectorAll("[data-rivan-banner-card]");
      if (cards.length <= 1) {
        // Keep one empty card instead of wiping the form.
        card.querySelectorAll("input[type='text'], input[type='url']").forEach((input) => {
          input.value = "";
        });
        if (imageInput) imageInput.value = "0";
        if (preview) {
          preview.innerHTML = `<span class="rivan-banner-card__placeholder">${
            i18n.choose || "No image"
          }</span>`;
        }
        if (clear) clear.disabled = true;
        return;
      }
      if (!window.confirm(i18n.confirm || "Remove this banner?")) return;
      card.remove();
      renumber();
    });
  };

  list.querySelectorAll("[data-rivan-banner-card]").forEach(bindCard);
  renumber();

  addBtn.addEventListener("click", (event) => {
    event.preventDefault();
    const html = tpl.innerHTML.replace(/__INDEX__/g, String(Date.now()));
    const wrap = document.createElement("div");
    wrap.innerHTML = html.trim();
    const card = wrap.firstElementChild;
    if (!card) return;
    list.appendChild(card);
    bindCard(card);
    renumber();
    card.scrollIntoView({ behavior: "smooth", block: "nearest" });
  });
})();
