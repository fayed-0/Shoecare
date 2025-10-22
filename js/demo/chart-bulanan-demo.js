// Chart Bulanan
Chart.defaults.global.defaultFontFamily = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
Chart.defaults.global.defaultFontColor = '#858796';

function number_format(number, decimals, dec_point, thousands_sep) {
  // Fungsi number_format sama seperti di atas
  // ... (copy dari chart-area-demo.js)
}

// Buat array label hari dalam bulan
var hariIni = new Date();
var jumlahHari = new Date(hariIni.getFullYear(), hariIni.getMonth() + 1, 0).getDate();
var labelsBulanan = [];
for (var i = 1; i <= jumlahHari; i++) {
    labelsBulanan.push(i);
}

// Bar Chart Example (Bulanan)
var ctx = document.getElementById("myBarChart");
var myBarChart = new Chart(ctx, {
  // ... (keep existing config)
  options: {
    scales: {
      yAxes: [{
        ticks: {
          callback: function(value, index, values) {
            return 'Rp ' + number_format(value);
          }
        }
      }]
    },
    tooltips: {
      callbacks: {
        label: function(tooltipItem, chart) {
          var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
          return datasetLabel + ': Rp ' + number_format(tooltipItem.yLabel);
        }
      }
    }
  }
});