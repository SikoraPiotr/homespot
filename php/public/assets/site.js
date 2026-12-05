(function () {
  var header = document.querySelector(".site-header");
  var home = document.body.dataset.home === "1";
  if (header && home) {
    var onScroll = function () {
      header.classList.toggle("is-solid", window.scrollY > 24);
    };
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
  }

  var menuButton = document.querySelector(".site-header__menu-btn");
  var drawer = document.getElementById("mobile-nav");
  if (menuButton && drawer) {
    var menuOpenIcon = '<span class="site-header__menu-close" aria-hidden="true">X</span>';
    var menuClosedIcon =
      '<span class="site-header__menu-icon" aria-hidden="true"><span></span><span></span><span></span></span>';
    menuButton.addEventListener("click", function () {
      var open = drawer.classList.toggle("is-open");
      menuButton.setAttribute("aria-expanded", open ? "true" : "false");
      drawer.setAttribute("aria-hidden", open ? "false" : "true");
      document.body.style.overflow = open ? "hidden" : "";
      var label = menuButton.querySelector(".sr-only");
      if (label) label.textContent = open ? "Zamknij menu" : "Otwórz menu";
      var glyph = menuButton.querySelector(".site-header__menu-icon, .site-header__menu-close");
      if (glyph) {
        glyph.outerHTML = open ? menuOpenIcon : menuClosedIcon;
      }
    });
  }

  document.querySelectorAll(".reveal").forEach(function (node) {
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
      node.classList.add("is-visible");
      return;
    }
    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            node.classList.add("is-visible");
            observer.disconnect();
          }
        });
      },
      { threshold: 0.18, rootMargin: "0px 0px -8% 0px" }
    );
    observer.observe(node);
  });

  document.querySelectorAll(".flip-card__toggle").forEach(function (button) {
    button.addEventListener("click", function () {
      var card = button.closest(".flip-card");
      if (!card) return;
      var flipped = card.classList.toggle("is-flipped");
      button.setAttribute("aria-pressed", flipped ? "true" : "false");
      var label = button.querySelector(".sr-only");
      var title = (label && label.textContent ? label.textContent.replace(/^Pokaż (tył|przód) karty:\s*/, "") : "") || "kartę";
      if (label) {
        label.textContent = flipped ? "Pokaż przód karty: " + title : "Pokaż tył karty: " + title;
      }
    });
  });

  var board = document.querySelector(".process__board");
  var track = document.querySelector(".process__track");
  if (board && track) {
    var edge = 18;
    var average = function (values) {
      return values.reduce(function (sum, value) { return sum + value; }, 0) / values.length;
    };
    var draw = function () {
      var rect = board.getBoundingClientRect();
      var points = Array.prototype.map.call(board.querySelectorAll(".process__dot"), function (dot) {
        var box = dot.getBoundingClientRect();
        return { x: box.left + box.width / 2 - rect.left, y: box.top + box.height / 2 - rect.top };
      });
      if (points.length !== 8) return;
      var y1 = average(points.slice(0, 3).map(function (point) { return point.y; }));
      var y2 = average(points.slice(3, 5).map(function (point) { return point.y; }));
      var y3 = average(points.slice(5, 8).map(function (point) { return point.y; }));
      var rightRadius = (y2 - y1) / 2;
      var leftRadius = (y3 - y2) / 2;
      var right = rect.width - edge;
      var left = edge;
      var path = [
        "M " + points[0].x + " " + y1,
        "L " + points[1].x + " " + y1,
        "L " + points[2].x + " " + y1,
        "L " + (right - rightRadius) + " " + y1,
        "A " + rightRadius + " " + rightRadius + " 0 0 1 " + (right - rightRadius) + " " + y2,
        "L " + points[3].x + " " + y2,
        "L " + points[4].x + " " + y2,
        "L " + (left + leftRadius) + " " + y2,
        "A " + leftRadius + " " + leftRadius + " 0 0 0 " + (left + leftRadius) + " " + y3,
        "L " + points[5].x + " " + y3,
        "L " + points[6].x + " " + y3,
        "L " + points[7].x + " " + y3
      ].join(" ");
      track.setAttribute("viewBox", "0 0 " + rect.width + " " + rect.height);
      track.innerHTML = "<path d=\"" + path + "\"></path>";
    };
    draw();
    if (window.ResizeObserver) new ResizeObserver(draw).observe(board);
  }

  var viewport = document.querySelector(".reviews__viewport");
  if (viewport) {
    var trackEl = viewport.querySelector(".reviews__track");
    var items = viewport.querySelectorAll(".reviews__item");
    var count = document.querySelector(".reviews__count");
    var prev = document.querySelector("[data-reviews='prev']");
    var next = document.querySelector("[data-reviews='next']");
    var index = 0;
    var visible = function () {
      if (window.matchMedia("(min-width: 64rem)").matches) return 3;
      if (window.matchMedia("(min-width: 40rem)").matches) return 2;
      return 1;
    };
    var paint = function () {
      var shown = visible();
      var max = Math.max(0, items.length - shown);
      index = Math.min(index, max);
      viewport.style.setProperty("--reviews-visible", String(shown));
      viewport.style.setProperty("--reviews-gap", "16px");
      viewport.style.setProperty("--reviews-index", String(index));
      if (trackEl) trackEl.style.transform = "";
      if (count) count.textContent = (index + 1) + "-" + Math.min(index + shown, items.length) + " z " + items.length;
      if (prev) prev.disabled = index <= 0;
      if (next) next.disabled = index >= max;
    };
    if (prev) prev.addEventListener("click", function () { index = Math.max(0, index - 1); paint(); });
    if (next) next.addEventListener("click", function () { index += 1; paint(); });
    paint();
    window.addEventListener("resize", paint);
  }
})();
