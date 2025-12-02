<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Grafik Total Penjualan per Item</title>
    <script src="https://code.highcharts.com/highcharts.js"></script>
</head>
<body>
    <div class="content-wrapper">
        <section class="content">
            <div>
                <div id="grafikTotalPenjualanPerItem"></div>
            </div>
        </section>
    </div>

    <script>
        function tampilkanGrafikTotalPenjualanPerItem(dataTotalPenjualanPerItem) {
            Highcharts.chart('grafikTotalPenjualanPerItem', {
                chart: {
                    type: 'column'
                },
                title: {
                    text: 'Total Penjualan per Item'
                },
                xAxis: {
                    categories: dataTotalPenjualanPerItem.map(item => item.nama_produk)
                },
                yAxis: {
                    title: {
                        text: 'Total Penjualan'
                    }
                },
                series: [{
                    name: 'Total Penjualan',
                    data: dataTotalPenjualanPerItem.map(item => item.total_penjualan)
                }]
            });
        }

        $(document).ready(function () {
            var dataTotalPenjualanPerItem = <?php echo json_encode($total_penjualan_per_item); ?>;
            tampilkanGrafikTotalPenjualanPerItem(dataTotalPenjualanPerItem);
        });
    </script>
</body>
</html>
