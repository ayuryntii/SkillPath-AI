document.addEventListener("DOMContentLoaded", () => {

  new Chart(document.getElementById("skillChart"), {
    type: "doughnut",
    data: {
      labels: ["AI", "Web", "Data", "Mobile", "Soft Skill"],
      datasets: [{
        data: [40, 25, 15, 10, 10],
        borderWidth: 0
      }]
    },
    options: {
      plugins: {
        legend: {
          labels: { color: "#E5E7EB" }
        }
      }
    }
  });

  new Chart(document.getElementById("progressChart"), {
    type: "line",
    data: {
      labels: ["Jan","Feb","Mar","Apr","Mei"],
      datasets: [{
        label: "Progress (%)",
        data: [45, 60, 70, 82, 90],
        tension: 0.4
      }]
    },
    options: {
      plugins: {
        legend: {
          labels: { color: "#E5E7EB" }
        }
      }
    }
  });

});
