/**
 * CivicChoice — vote.js
 * AJAX YES/NO voting. Handles both:
 *  - Single-product page (#vote-form with data-product)
 *  - All-products list page (.btn-yes / .btn-no with data-product)
 */
(function () {
  "use strict";

  // Delegate click on any YES/NO vote button
  document.addEventListener("click", function (e) {
    const btn = e.target.closest("[data-vote]");
    if (!btn) return;

    const vote = btn.dataset.vote; // 'yes' | 'no'
    const productId =
      btn.dataset.product || // list view attribute
      document.querySelector("[data-product]")?.dataset.product ||
      document.querySelector('input[name="product_id"]')?.value;

    if (!vote || !productId) return;

    e.preventDefault();

    // Optimistic UI — disable buttons while in flight
    const card = document.getElementById("vote-card-" + productId);
    const allBtns = card
      ? card.querySelectorAll("[data-vote]")
      : document.querySelectorAll("[data-vote]");
    allBtns.forEach((b) => {
      b.disabled = true;
      b.style.opacity = "0.6";
    });

    const body = new FormData();
    body.append("product_id", productId);
    body.append("vote", vote);

    fetch("/civicChoice/actions/do_vote.php", {
      method: "POST",
      body: body,
      credentials: "same-origin",
    })
      .then(function (res) {
        if (!res.ok) throw new Error("HTTP " + res.status);
        return res.json();
      })
      .then(function (data) {
        if (!data.success) throw new Error(data.message || "Vote failed");

        // --- Update counts ---
        const yesEl = document.getElementById("yes-count-" + productId);
        const noEl = document.getElementById("no-count-" + productId);
        if (yesEl) yesEl.textContent = data.yes_count;
        if (noEl) noEl.textContent = data.no_count;

        // --- Single product page: update progress bars ---
        const yesBar = document.getElementById("yes-bar");
        const noBar = document.getElementById("no-bar");
        if (yesBar && noBar) {
          var total = data.yes_count + data.no_count;
          var yesPct =
            total > 0 ? Math.round((data.yes_count / total) * 100) : 0;
          var noPct = total > 0 ? Math.round((data.no_count / total) * 100) : 0;
          yesBar.style.width = yesPct + "%";
          noBar.style.width = noPct + "%";
        }

        // --- Update voted badge ---
        const badge = document.getElementById("voted-badge-" + productId);
        if (badge) {
          badge.className = "voted-badge voted-badge-" + data.user_vote;
          badge.innerHTML =
            data.user_vote === "yes"
              ? "&#10003; Voted Yes"
              : "&#10007; Voted No";
          badge.style.display = "";
        }

        // Re-enable buttons, dim the chosen one
        allBtns.forEach(function (b) {
          b.disabled = false;
          b.style.opacity = b.dataset.vote === data.user_vote ? "0.6" : "1";
        });
      })
      .catch(function (err) {
        console.error("Vote error:", err);
        allBtns.forEach(function (b) {
          b.disabled = false;
          b.style.opacity = "1";
        });
        alert("Could not record your vote. Please try again.");
      });
  });
})();
