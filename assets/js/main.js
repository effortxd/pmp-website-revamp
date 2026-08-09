/* Perpetual Memorial Park — shared behaviour (no dependencies) */
(function () {
  "use strict";

  /* Mobile nav toggle */
  var toggle = document.querySelector(".nav__toggle");
  var nav = document.querySelector(".nav");
  if (toggle && nav) {
    toggle.addEventListener("click", function () {
      var header = document.querySelector(".site-header");
      if (header) nav.style.top = header.getBoundingClientRect().bottom + "px";
      var open = nav.classList.toggle("open");
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
    });
  }

  /* Dropdown groups (click-driven, keyboard friendly) */
  document.querySelectorAll(".nav__group").forEach(function (group) {
    var btn = group.querySelector("button");
    if (!btn) return;
    btn.addEventListener("click", function (e) {
      e.stopPropagation();
      var willOpen = !group.classList.contains("open");
      document.querySelectorAll(".nav__group.open").forEach(function (g) {
        g.classList.remove("open");
        var b = g.querySelector("button");
        if (b) b.setAttribute("aria-expanded", "false");
      });
      group.classList.toggle("open", willOpen);
      btn.setAttribute("aria-expanded", willOpen ? "true" : "false");
    });
  });
  document.addEventListener("click", function () {
    document.querySelectorAll(".nav__group.open").forEach(function (g) {
      g.classList.remove("open");
      var b = g.querySelector("button");
      if (b) b.setAttribute("aria-expanded", "false");
    });
  });
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
      document.querySelectorAll(".nav__group.open").forEach(function (g) {
        g.classList.remove("open");
        var b = g.querySelector("button");
        if (b) b.setAttribute("aria-expanded", "false");
      });
      if (nav) nav.classList.remove("open");
      if (toggle) toggle.setAttribute("aria-expanded", "false");
    }
  });

  /* Scroll reveal */
  var reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var revealEls = document.querySelectorAll(".reveal");
  if (!reduced && "IntersectionObserver" in window && revealEls.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          var el = entry.target;
          var delay = el.dataset.delay ? parseInt(el.dataset.delay, 10) : 0;
          setTimeout(function () { el.classList.add("in"); }, delay);
          io.unobserve(el);
        }
      });
    }, { threshold: 0.12, rootMargin: "0px 0px -40px 0px" });
    revealEls.forEach(function (el) { io.observe(el); });
  } else {
    revealEls.forEach(function (el) { el.classList.add("in"); });
  }

  /* FAQ accordion */
  document.querySelectorAll(".accordion__q").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var item = btn.closest(".accordion__item");
      var open = item.classList.toggle("open");
      btn.setAttribute("aria-expanded", open ? "true" : "false");
    });
  });

  /* Scroll state: floating WhatsApp + shrinking brand plaque */
  var wa = document.querySelector(".float-wa");
  var onScroll = function () {
    if (wa) {
      if (window.scrollY > 420) wa.classList.add("show");
      else wa.classList.remove("show");
    }
    document.documentElement.classList.toggle("scrolled", window.scrollY > 60);
  };
  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  /* Opening splash — once per session, skippable, never under reduced motion */
  var splash = document.getElementById("splash");
  if (splash) {
    var seen = false;
    try { seen = !!sessionStorage.getItem("pmpSplash"); } catch (e) {}
    if (seen || reduced) {
      splash.remove();
    } else {
      try { sessionStorage.setItem("pmpSplash", "1"); } catch (e) {}
      var dismiss = function () { splash.classList.add("done"); };
      setTimeout(dismiss, 3150);
      splash.addEventListener("click", dismiss);
    }
  }
})();
