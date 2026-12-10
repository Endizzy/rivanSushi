(() => {
  const cfg = window.rivanDelivery;
  const root = document.querySelector("[data-rivan-delivery-check]");
  if (!cfg || !root || typeof L === "undefined") return;

  const form = root.querySelector("[data-rivan-delivery-form]");
  const input = root.querySelector("[data-rivan-delivery-input]");
  const suggestions = root.querySelector("[data-rivan-delivery-suggestions]");
  const result = root.querySelector("[data-rivan-delivery-result]");
  const mapEl = document.getElementById("rivan-delivery-map");
  if (!form || !input || !suggestions || !result || !mapEl) return;

  const i18n = cfg.i18n || {};
  const zones = cfg.zones || {};
  const restaurant = cfg.restaurant || { lat: 56.928092, lng: 24.0762802 };

  delete L.Icon.Default.prototype._getIconUrl;
  L.Icon.Default.mergeOptions({
    iconRetinaUrl: "https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png",
    iconUrl: "https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png",
    shadowUrl: "https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png",
  });

  const map = L.map(mapEl, {
    scrollWheelZoom: false,
    attributionControl: true,
  }).setView([restaurant.lat, restaurant.lng], 12);

  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
  }).addTo(map);

  const zoneLayer = L.geoJSON(null, {
    style: (feature) => {
      const zone = Number(feature?.properties?.zone) || 0;
      const color = zones[zone]?.color || feature?.properties?.color || "#888";
      return {
        color,
        weight: 1.5,
        opacity: 0.95,
        fillColor: color,
        fillOpacity: 0.28,
      };
    },
  }).addTo(map);

  let addressMarker = null;
  let suggestTimer = null;
  let activeSuggest = -1;
  let suggestItems = [];

  const restaurantIcon = L.icon({
    iconUrl: cfg.restaurantIconUrl,
    iconSize: [30, 42],
    iconAnchor: [15, 42],
    popupAnchor: [0, -38],
  });

  L.marker([restaurant.lat, restaurant.lng], {
    icon: restaurantIcon,
    zIndexOffset: 200,
  })
    .addTo(map)
    .bindPopup(cfg.restaurantLabel || "Rivan Sushi");

  const pointInRing = (lng, lat, ring) => {
    let inside = false;
    for (let i = 0, j = ring.length - 1; i < ring.length; j = i++) {
      const xi = ring[i][0];
      const yi = ring[i][1];
      const xj = ring[j][0];
      const yj = ring[j][1];
      const intersect =
        yi > lat !== yj > lat &&
        lng < ((xj - xi) * (lat - yi)) / (yj - yi + 0.0) + xi;
      if (intersect) inside = !inside;
    }
    return inside;
  };

  const pointInPolygon = (lng, lat, geometry) => {
    if (!geometry) return false;
    if (geometry.type === "Polygon") {
      const rings = geometry.coordinates;
      if (!rings?.length || !pointInRing(lng, lat, rings[0])) return false;
      for (let h = 1; h < rings.length; h++) {
        if (pointInRing(lng, lat, rings[h])) return false;
      }
      return true;
    }
    if (geometry.type === "MultiPolygon") {
      return geometry.coordinates.some((poly) =>
        pointInPolygon(lng, lat, { type: "Polygon", coordinates: poly })
      );
    }
    return false;
  };

  const findZone = (lat, lng) => {
    const hits = [];
    zoneLayer.eachLayer((layer) => {
      const feature = layer.feature;
      if (!feature) return;
      if (pointInPolygon(lng, lat, feature.geometry)) {
        hits.push(Number(feature.properties.zone) || 99);
      }
    });
    if (!hits.length) return null;
    return Math.min(...hits);
  };

  const setResult = (html, ok) => {
    result.hidden = false;
    result.classList.toggle("is-ok", !!ok);
    result.classList.toggle("is-fail", ok === false);
    result.innerHTML = html;
  };

  const clearSuggestions = () => {
    suggestions.innerHTML = "";
    suggestions.hidden = true;
    suggestItems = [];
    activeSuggest = -1;
    input.setAttribute("aria-expanded", "false");
  };

  const renderSuggestions = (items) => {
    suggestItems = items;
    activeSuggest = -1;
    if (!items.length) {
      clearSuggestions();
      return;
    }
    suggestions.innerHTML = items
      .map(
        (item, index) =>
          `<button type="button" class="rivan-delivery-check__suggestion" role="option" data-index="${index}">${item.label}</button>`
      )
      .join("");
    suggestions.hidden = false;
    input.setAttribute("aria-expanded", "true");
  };

  const placeMarker = (lat, lng) => {
    if (addressMarker) {
      addressMarker.setLatLng([lat, lng]);
    } else {
      addressMarker = L.marker([lat, lng]).addTo(map);
    }
    map.setView([lat, lng], 14, { animate: true });
  };

  const showZoneResult = (zoneId, label) => {
    const zone = zones[zoneId];
    if (!zone) {
      setResult(`<p>${i18n.outside || ""}</p>`, false);
      return;
    }
    setResult(
      `
      <p class="rivan-delivery-check__status">${i18n.found || ""}</p>
      <p class="rivan-delivery-check__address">${label}</p>
      <ul class="rivan-delivery-check__meta">
        <li><span>${i18n.zone || ""}</span><strong style="color:${zone.color}">${zone.name}</strong></li>
        <li><span>${i18n.fee || ""}</span><strong>${zone.fee}</strong></li>
        <li><span>${i18n.time || ""}</span><strong>${zone.time}</strong></li>
        <li><span>${i18n.free || ""}</span><strong>${zone.free}</strong></li>
      </ul>
      `,
      true
    );
  };

  const resolvePoint = (lat, lng, label) => {
    placeMarker(lat, lng);
    const zoneId = findZone(lat, lng);
    if (!zoneId) {
      setResult(
        `<p class="rivan-delivery-check__status">${i18n.outside || ""}</p><p class="rivan-delivery-check__address">${label}</p>`,
        false
      );
      return;
    }
    showZoneResult(zoneId, label);
  };

  const searchNominatim = async (query, limit = 5) => {
    const url = new URL("https://nominatim.openstreetmap.org/search");
    url.searchParams.set("q", query);
    url.searchParams.set("format", "jsonv2");
    url.searchParams.set("addressdetails", "1");
    url.searchParams.set("countrycodes", "lv");
    url.searchParams.set("limit", String(limit));
    const res = await fetch(url.toString(), {
      headers: { Accept: "application/json" },
    });
    if (!res.ok) throw new Error("geocode failed");
    const data = await res.json();
    return (Array.isArray(data) ? data : []).map((row) => ({
      lat: Number(row.lat),
      lng: Number(row.lon),
      label: row.display_name,
    }));
  };

  const checkAddress = async (query) => {
    const q = query.trim();
    if (q.length < 3) {
      setResult(`<p>${i18n.enterAddress || ""}</p>`, false);
      return;
    }
    setResult(`<p>${i18n.loading || "..."}</p>`, null);
    clearSuggestions();
    try {
      const items = await searchNominatim(q, 1);
      if (!items.length) {
        setResult(`<p>${i18n.notFound || ""}</p>`, false);
        return;
      }
      resolvePoint(items[0].lat, items[0].lng, items[0].label);
    } catch (err) {
      setResult(`<p>${i18n.error || ""}</p>`, false);
    }
  };

  fetch(cfg.zonesUrl)
    .then((res) => res.json())
    .then((geojson) => {
      zoneLayer.addData(geojson);
      const bounds = zoneLayer.getBounds();
      if (bounds.isValid()) {
        map.fitBounds(bounds.pad(0.08));
      }
    })
    .catch(() => {
      // Map still usable for restaurant marker.
    });

  input.addEventListener("input", () => {
    const q = input.value.trim();
    window.clearTimeout(suggestTimer);
    if (q.length < 3) {
      clearSuggestions();
      return;
    }
    suggestTimer = window.setTimeout(async () => {
      try {
        const items = await searchNominatim(q, 5);
        renderSuggestions(items);
      } catch (err) {
        clearSuggestions();
      }
    }, 320);
  });

  suggestions.addEventListener("click", (event) => {
    const btn = event.target.closest("[data-index]");
    if (!btn) return;
    const item = suggestItems[Number(btn.getAttribute("data-index"))];
    if (!item) return;
    input.value = item.label;
    clearSuggestions();
    resolvePoint(item.lat, item.lng, item.label);
  });

  input.addEventListener("keydown", (event) => {
    if (suggestions.hidden || !suggestItems.length) return;
    if (event.key === "ArrowDown") {
      event.preventDefault();
      activeSuggest = (activeSuggest + 1) % suggestItems.length;
    } else if (event.key === "ArrowUp") {
      event.preventDefault();
      activeSuggest =
        (activeSuggest - 1 + suggestItems.length) % suggestItems.length;
    } else if (event.key === "Enter" && activeSuggest >= 0) {
      event.preventDefault();
      const item = suggestItems[activeSuggest];
      input.value = item.label;
      clearSuggestions();
      resolvePoint(item.lat, item.lng, item.label);
      return;
    } else if (event.key === "Escape") {
      clearSuggestions();
      return;
    } else {
      return;
    }
    [...suggestions.children].forEach((el, i) => {
      el.classList.toggle("is-active", i === activeSuggest);
    });
  });

  form.addEventListener("submit", (event) => {
    event.preventDefault();
    checkAddress(input.value);
  });

  document.addEventListener("click", (event) => {
    if (!root.contains(event.target)) clearSuggestions();
  });

  window.setTimeout(() => map.invalidateSize(), 120);
})();
