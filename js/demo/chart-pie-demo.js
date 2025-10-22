// Set default font (Chart.js 3+)
Chart.defaults.font.family = 'Nunito, -apple-system, system-ui, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif';
Chart.defaults.color = '#858796';
Chart.defaults.font.size = 14;


// Doughnut Chart for Layanan
var ctx = document.getElementById("myPieChart");
var myPieChart = new Chart(ctx, {
  type: 'doughnut',
  data: {
    labels: <?php echo json_encode($layanan); ?>,
    datasets: [{
      data: <?php echo json_encode($jumlah_layanan); ?>,
      backgroundColor: [
        '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b',
        '#858796', '#5a5c69', '#4e73df', '#1cc88a', '#36b9cc'
      ],
      hoverBackgroundColor: [
        '#2e59d9', '#17a673', '#2c9faf', '#dda20a', '#be2617',
        '#656769', '#3a3b45', '#2e59d9', '#17a673', '#2c9faf'
      ],
      hoverBorderColor: "rgba(234, 236, 244, 1)",
      borderWidth: 0,
    }],
  },
  options: {
    maintainAspectRatio: false,
    responsive: true,
    plugins: {
      tooltip: {
        backgroundColor: "rgb(255,255,255)",
        bodyColor: "#858796",
        borderColor: '#dddfeb',
        borderWidth: 1,
        padding: 15,
        displayColors: false,
        caretPadding: 10,
        bodyFont: {
          size: 14
        },
        callbacks: {
          label: function(context) {
            let label = context.label || '';
            let value = context.raw || 0;
            return `${label}: ${value} pesanan`;
          }
        }
      },
      legend: {
        display: true,
        position: 'bottom',
        align: 'center',
        labels: {
          padding: 25, // Increased padding for legend items
          usePointStyle: true,
          pointStyle: 'circle',
          boxWidth: 12,
          font: {
            size: 14
          },
          color: '#858796'
        }
      },
      title: {
        display: true,
        text: 'Distribusi Layanan', // Chart title
        padding: {
          top: 20, // Space above title
          bottom: 30 // Space between title and chart
        },
        font: {
          size: 16,
          weight: 'bold'
        }
      }
    },
    cutout: '65%',
    radius: '90%',
    layout: {
      padding: {
        top: 40, // Increased top padding
        bottom: 40, // Increased bottom padding
        left: 20,
        right: 20
      }
    },
    animation: {
      animateScale: true,
      animateRotate: true
    }
  }
});