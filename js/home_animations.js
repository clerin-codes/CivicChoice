/**
 * CivicChoice — Home page animations
 *  1. Marquee strip with scroll-velocity speed boost
 *  2. OrbitImages — ellipse orbit using CSS offset-path, responsive via ResizeObserver
 *  3. Hero title — SplitText entrance + VariableProximity mouse effect
 */

(function () {
  "use strict";

  /* ============================================================
     1. MARQUEE — scroll velocity booster
  ============================================================ */
  (function initMarquee() {
    const tracks = document.querySelectorAll(".marquee-inner");
    if (!tracks.length) return;

    const BASE_DURATION_LEFT = 28;
    const BASE_DURATION_RIGHT = 32;
    const MIN_DURATION = 6;

    let lastScrollY = window.scrollY;
    let relaxTimer = null;

    window.addEventListener(
      "scroll",
      function () {
        const dy = Math.abs(window.scrollY - lastScrollY);
        lastScrollY = window.scrollY;
        const boost = Math.min(dy * 0.25, 12);
        tracks.forEach(function (t) {
          const base = t.classList.contains("going-right")
            ? BASE_DURATION_RIGHT
            : BASE_DURATION_LEFT;
          t.style.animationDuration =
            Math.max(MIN_DURATION, base - boost) + "s";
        });
        clearTimeout(relaxTimer);
        relaxTimer = setTimeout(function () {
          tracks.forEach(function (t) {
            t.style.animationDuration = "";
          });
        }, 350);
      },
      { passive: true },
    );
  })();

  /* ============================================================
     2. ORBIT — CSS offset-path ellipse, responsive
  ============================================================ */
  (function initOrbit() {
    const outer = document.querySelector(".orbit-outer");
    const wrap = document.getElementById("orbitWrap");
    const items = document.querySelectorAll(".orbit-item");
    if (!outer || !wrap || !items.length) return;

    const DESIGN_HEIGHT = 520;
    const RY_RATIO = 0.38;
    const DURATION = 30;

    function buildEllipsePath(cx, cy, rx, ry) {
      var x0 = cx - rx,
        x1 = cx + rx;
      return (
        "M " +
        x0 +
        " " +
        cy +
        " A " +
        rx +
        " " +
        ry +
        " 0 1 0 " +
        x1 +
        " " +
        cy +
        " A " +
        rx +
        " " +
        ry +
        " 0 1 0 " +
        x0 +
        " " +
        cy
      );
    }

    function update() {
      var containerW = outer.clientWidth;
      if (!containerW) return;
      var scale = containerW / 800;
      wrap.style.transform =
        "translate(-50%,-50%) rotate(-8deg) scale(" + scale + ")";
      var rx = 220,
        ry = Math.round(rx * RY_RATIO);
      var cx = 400,
        cy = DESIGN_HEIGHT / 2;
      var pathStr = 'path("' + buildEllipsePath(cx, cy, rx, ry) + '")';
      items.forEach(function (el) {
        el.style.offsetPath = pathStr;
      });
    }

    items.forEach(function (el, i) {
      el.style.animationDelay = -((i / items.length) * DURATION) + "s";
    });

    update();
    if (window.ResizeObserver) {
      new ResizeObserver(update).observe(outer);
    } else {
      window.addEventListener("resize", update, { passive: true });
    }
  })();

  /* ============================================================
     3. ORBIT HEADING — rotating accent word
  ============================================================ */
  (function initOrbitHeadingRotation() {
    var rotating = document.getElementById("orbitRotatingText");
    if (!rotating) return;

    var stage = rotating.querySelector(".orbit-rotating-stage");
    var sr = rotating.querySelector(".orbit-rotating-sr");
    var texts = (rotating.getAttribute("data-texts") || "")
      .split("|")
      .map(function (text) {
        return text.trim();
      })
      .filter(Boolean);
    var rotationInterval = Number(
      rotating.getAttribute("data-rotation-interval") || 2200,
    );
    var staggerDuration = 28;
    var currentIndex = 0;
    var intervalId = null;

    if (!stage || texts.length === 0) return;

    function splitIntoCharacters(text) {
      if (typeof Intl !== "undefined" && Intl.Segmenter) {
        var segmenter = new Intl.Segmenter("en", { granularity: "grapheme" });
        return Array.from(segmenter.segment(text), function (segment) {
          return segment.segment;
        });
      }
      return Array.from(text);
    }

    function getDelay(index, total) {
      return (total - 1 - index) * staggerDuration;
    }

    function buildLine(text, mode) {
      var line = document.createElement("span");
      var words = text.split(" ");
      line.className = "orbit-rotating-line";

      words.forEach(function (word, wordIndex) {
        var group = document.createElement("span");
        var chars = splitIntoCharacters(word);
        group.className = "orbit-rotating-group";

        chars.forEach(function (char, charIndex) {
          var charEl = document.createElement("span");
          charEl.className = "orbit-rotating-char";
          charEl.textContent = char;
          charEl.style.setProperty(
            "--char-delay",
            getDelay(charIndex, chars.length) + "ms",
          );
          if (mode === "enter") {
            charEl.classList.add("is-entering");
          } else {
            charEl.classList.add("is-exiting");
          }
          group.appendChild(charEl);
        });

        line.appendChild(group);
        if (wordIndex < words.length - 1) {
          line.appendChild(document.createTextNode(" "));
        }
      });

      return line;
    }

    function setScreenReaderText(text) {
      if (sr) {
        sr.textContent = "Community " + text;
      }
    }

    function renderInitial() {
      stage.innerHTML = "";
      stage.appendChild(buildLine(texts[currentIndex], "enter"));
      setScreenReaderText(texts[currentIndex]);
    }

    function rotate() {
      var previous = stage.querySelector(".orbit-rotating-line");
      var nextIndex = (currentIndex + 1) % texts.length;
      var nextLine = buildLine(texts[nextIndex], "enter");

      if (previous) {
        previous
          .querySelectorAll(".orbit-rotating-char")
          .forEach(function (char) {
            char.classList.remove("is-entering");
            char.classList.add("is-exiting");
          });
        window.setTimeout(function () {
          if (previous.parentNode) {
            previous.parentNode.removeChild(previous);
          }
        }, 900);
      }

      stage.appendChild(nextLine);
      currentIndex = nextIndex;
      setScreenReaderText(texts[currentIndex]);
    }

    document.fonts.ready.then(function () {
      renderInitial();
      if (texts.length > 1) {
        intervalId = window.setInterval(rotate, rotationInterval);
      }
    });

    document.addEventListener("visibilitychange", function () {
      if (!texts.length || texts.length < 2) return;
      if (document.hidden) {
        if (intervalId) {
          clearInterval(intervalId);
          intervalId = null;
        }
        return;
      }
      if (!intervalId) {
        intervalId = window.setInterval(rotate, rotationInterval);
      }
    });
  })();

  /* ============================================================
     4. HERO TITLE — SplitText entrance + VariableProximity
     - Splits each .vp-word into individual .vp-char <span>s
     - On load: chars slide up with stagger (SplitText effect)
     - On mousemove: nearby chars get heavier weight (VariableProximity)
  ============================================================ */
  (function initHeroTitle() {
    var container = document.getElementById("heroTitle");
    if (!container) return;

    var FROM_SETTINGS = { wght: 400 };
    var TO_SETTINGS = { wght: 700 };
    var RADIUS = 110; // px — influence radius
    var STAGGER_MS = 90; // ms between each char's entrance

    // ── Split words into chars ──────────────────────────────
    var words = container.querySelectorAll(".vp-word");
    var allChars = [];

    words.forEach(function (word) {
      var text = word.textContent;
      word.textContent = "";
      text.split("").forEach(function (letter) {
        var span = document.createElement("span");
        span.className = "vp-char";
        span.textContent = letter === " " ? "\u00A0" : letter;
        span.setAttribute("aria-hidden", "true");
        word.appendChild(span);
        allChars.push(span);
      });
    });

    // ── SplitText entrance (staggered slide-up) ────────────
    document.fonts.ready.then(function () {
      allChars.forEach(function (char, i) {
        setTimeout(
          function () {
            char.classList.add("vp-char--in");
          },
          200 + i * STAGGER_MS,
        );
      });
    });

    // ── VariableProximity — mouse influence ────────────────
    var mouse = { x: -9999, y: -9999 };

    function lerp(a, b, t) {
      return a + (b - a) * t;
    }

    function calcFalloff(dist) {
      // gaussian falloff — softer, more natural feel
      var norm = dist / RADIUS;
      return Math.exp(-(norm * norm) * 2);
    }

    function applyProximity() {
      var containerRect = container.getBoundingClientRect();
      allChars.forEach(function (char) {
        var r = char.getBoundingClientRect();
        var cx = r.left + r.width / 2 - containerRect.left;
        var cy = r.top + r.height / 2 - containerRect.top;
        var dx = mouse.x - cx;
        var dy = mouse.y - cy;
        var dist = Math.sqrt(dx * dx + dy * dy);

        var influence = dist < RADIUS ? calcFalloff(dist) : 0;
        var wght = Math.round(
          lerp(FROM_SETTINGS.wght, TO_SETTINGS.wght, influence),
        );

        char.style.fontVariationSettings = "'wght' " + wght;
      });
    }

    var rafId = null;
    window.addEventListener(
      "mousemove",
      function (e) {
        var rect = container.getBoundingClientRect();
        mouse.x = e.clientX - rect.left;
        mouse.y = e.clientY - rect.top;
        if (rafId) return;
        rafId = requestAnimationFrame(function () {
          applyProximity();
          rafId = null;
        });
      },
      { passive: true },
    );

    // Reset on mouse leave
    container.addEventListener("mouseleave", function () {
      mouse.x = mouse.y = -9999;
      allChars.forEach(function (char) {
        char.style.fontVariationSettings = "'wght' " + FROM_SETTINGS.wght;
      });
    });
  })();
})();
