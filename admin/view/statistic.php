<div style="display: flex; justify-content: space-between; align-items: center;">
  <div id="myChart" style="width:100%; max-width:600px; height:500px;"></div>
  <div id="myChartNew" style="width:100%; max-width:600px; height:500px;"></div>
</div>


<script>
google.charts.load('current', {'packages':['corechart']});
google.charts.setOnLoadCallback(drawChart);

function drawChart() {
const data = google.visualization.arrayToDataTable([
  ['Tên sản phẩm', 'Số lượng'],
  <?php foreach($products as $p) { ?>
    ['<?=$p['TenSanPham']?>',<?=$p['SoLuong']?>],
  <?php } ?>
]);

const options = {
  title:'Thống kê sản phẩm theo số lượng'
};

const chart = new google.visualization.BarChart(document.getElementById('myChart'));
  chart.draw(data, options);
}



google.charts.load('current', {'packages':['corechart']});
google.charts.setOnLoadCallback(drawChartNew);

function drawChartNew() {
const dataNew = google.visualization.arrayToDataTable([
  ['Tên Thể loại', 'Số lượng'],
  <?php foreach($products as $p) { ?>
    ['<?=$p['TenSanPham']?>',<?=$p['Hot']?>],
  <?php } ?>
]);

const optionsNew = {
  title:'Thống kê sản phẩm nổi bật',
  is3D:true
};

const chartNew = new google.visualization.PieChart(document.getElementById('myChartNew'));
  chartNew.draw(dataNew, optionsNew);
}





</script>

