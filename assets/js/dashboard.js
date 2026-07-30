function initDashboardChart() {
  const canvas = document.getElementById("auditChart");
  if (!canvas || !window.Chart) return;
  const ctx = canvas.getContext("2d");
  const primaryColor = "#00288e";
  const secondaryColor = "#b7c8e1";
  const gridColor = "#f2f4f6";
  const textColor = "#444653";
  new Chart(ctx, {
    type: "line",
    data: {
      labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun"],
      datasets: [
        {
          label: "Completed Audits",
          data: [45, 52, 48, 61, 59, 72],
          borderColor: primaryColor,
          backgroundColor: "rgba(0, 40, 142, 0.1)",
          borderWidth: 2,
          tension: 0.4,
          fill: true,
          pointBackgroundColor: "#ffffff",
          pointBorderColor: primaryColor,
          pointBorderWidth: 2,
          pointRadius: 4,
          pointHoverRadius: 6,
        },
        {
          label: "Identified Issues",
          data: [12, 19, 15, 8, 11, 5],
          borderColor: secondaryColor,
          borderWidth: 2,
          borderDash: [5, 5],
          tension: 0.4,
          fill: false,
          pointBackgroundColor: "#ffffff",
          pointBorderColor: secondaryColor,
          pointBorderWidth: 2,
          pointRadius: 3,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: "top",
          align: "end",
          labels: {
            color: textColor,
            font: {
              family: "'Inter', sans-serif",
              size: 12,
            },
            usePointStyle: true,
            boxWidth: 8,
          },
        },
        tooltip: {
          backgroundColor: "#2d3133",
          titleFont: {
            family: "'Inter', sans-serif",
            size: 13,
          },
          bodyFont: {
            family: "'Inter', sans-serif",
            size: 12,
          },
          padding: 12,
          cornerRadius: 4,
          displayColors: true,
        },
      },
      scales: {
        y: {
          beginAtZero: true,
          grid: {
            color: gridColor,
            drawBorder: false,
          },
          ticks: {
            color: textColor,
            font: {
              family: "'Inter', sans-serif",
              size: 11,
            },
          },
        },
        x: {
          grid: {
            display: false,
            drawBorder: false,
          },
          ticks: {
            color: textColor,
            font: {
              family: "'Inter', sans-serif",
              size: 11,
            },
          },
        },
      },
      interaction: {
        mode: "index",
        intersect: false,
      },
    },
  });
}
