/**
 * CivicChoice — admin_charts.js
 * Chart.js initialization for admin dashboard + reports pages.
 * Expects barLabels, barData, yesCount, noCount to be set in the page <script> block.
 */
(function () {
  "use strict";

  // Shared chart defaults for hand-drawn aesthetic
  Chart.defaults.font.family = "'Patrick Hand', cursive";
  Chart.defaults.font.size = 13;
  Chart.defaults.color = "#2d2d2d";

  // ---- Bar Chart: Top 5 products by YES votes ----
  var barEl = document.getElementById("barChart");
  if (barEl && typeof barLabels !== "undefined") {
    new Chart(barEl, {
      type: "bar",
      data: {
        labels: barLabels,
        datasets: [
          {
            label: "YES Votes",
            data: barData,
            backgroundColor: "rgba(34, 197, 94, 0.75)",
            borderColor: "#2d2d2d",
            borderWidth: 2,
            borderRadius: 6,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: function (ctx) {
                return " " + ctx.parsed.y + " YES votes";
              },
            },
          },
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: { stepSize: 1 },
            grid: { color: "rgba(0,0,0,0.05)" },
          },
          x: {
            grid: { display: false },
          },
        },
      },
    });
  }

  // ---- Doughnut Chart: YES vs NO ----
  var donutEl = document.getElementById("doughnutChart");
  if (donutEl && typeof yesCount !== "undefined") {
    new Chart(donutEl, {
      type: "doughnut",
      data: {
        labels: ["YES", "NO"],
        datasets: [
          {
            data: [yesCount, noCount],
            backgroundColor: ["rgba(34,197,94,0.8)", "rgba(255,77,77,0.8)"],
            borderColor: ["#2d2d2d", "#2d2d2d"],
            borderWidth: 2,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: "bottom",
            labels: { padding: 16, font: { size: 14 } },
          },
          tooltip: {
            callbacks: {
              label: function (ctx) {
                var total = ctx.dataset.data.reduce(function (a, b) {
                  return a + b;
                }, 0);
                var pct =
                  total > 0 ? Math.round((ctx.parsed / total) * 100) : 0;
                return " " + ctx.parsed + " votes (" + pct + "%)";
              },
            },
          },
        },
      },
    });
  }

  // ---- Category Bar Chart (reports.php) ----
  var catBarEl = document.getElementById("categoryChart");
  if (catBarEl && typeof catLabels !== "undefined") {
    new Chart(catBarEl, {
      type: "bar",
      data: {
        labels: catLabels,
        datasets: [
          {
            label: "YES",
            data: catYesData,
            backgroundColor: "rgba(34,197,94,0.75)",
            borderColor: "#2d2d2d",
            borderWidth: 2,
            borderRadius: 4,
          },
          {
            label: "NO",
            data: catNoData,
            backgroundColor: "rgba(255,77,77,0.75)",
            borderColor: "#2d2d2d",
            borderWidth: 2,
            borderRadius: 4,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: "bottom" } },
        scales: {
          y: { beginAtZero: true, ticks: { stepSize: 1 } },
          x: { grid: { display: false } },
        },
      },
    });
  }
})();
