<?php
include('includes/dbconnection.php');

?>

<!DOCTYPE html>
<html>
<head>
    <title>ระบบจองรถบรรทุกขนส่งสินค้า | วิเคราะห์การจองรถ</title>
    <link href="assets/plugins/bootstrap/bootstrap.css" rel="stylesheet" />
    <link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/plugins/pace/pace-theme-big-counter.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />
    <link href="assets/css/main-style.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.1/chart.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chartjs-plugin-datalabels/2.0.0/chartjs-plugin-datalabels.min.js"></script>
</head>

<body>
    <div id="wrapper">
        <?php include_once('includes/header.php'); ?>
        <?php include_once('includes/sidebar.php'); ?>

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">วิเคราะห์ปริมาณการจองรถ</h1>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-md-8">
                                    <h4>ปริมาณการจองรถแต่ละประเภทรายเดือน</h4>
                                </div>
                                <div class="col-md-4 text-right">
                                    <form id="filterForm" class="form-inline">
                                        <div class="form-group">
                                            <label for="yearFilter">ปี: </label>
                                            <select id="yearFilter" class="form-control input-sm" name="year">
                                                <?php
                                                $current_year = date('Y');
                                                for ($i = $current_year - 2; $i <= $current_year; $i++) {
                                                    $selected = ($i == $current_year) ? 'selected' : '';
                                                    echo "<option value='$i' $selected>$i</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="form-group ml-2">
                                            <label for="chartType">ประเภทกราฟ: </label>
                                            <select id="chartType" class="form-control input-sm" name="chartType">
                                                <option value="bar">กราฟแท่ง</option>
                                              <!--  <option value="line">กราฟเส้น</option> -->
                                                <option value="pie">กราฟวงกลม (รวมทั้งปี)</option>
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-sm">กรอง</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="chart-container" style="position: relative; height:50vh; width:100%">
                                        <canvas id="bookingChart"></canvas>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mt-4">
                                <div class="col-lg-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover" id="dataTable">
                                            <thead>
                                                <tr>
                                                    <th>ประเภทรถ</th>
                                                    <th>ม.ค.</th>
                                                    <th>ก.พ.</th>
                                                    <th>มี.ค.</th>
                                                    <th>เม.ย.</th>
                                                    <th>พ.ค.</th>
                                                    <th>มิ.ย.</th>
                                                    <th>ก.ค.</th>
                                                    <th>ส.ค.</th>
                                                    <th>ก.ย.</th>
                                                    <th>ต.ค.</th>
                                                    <th>พ.ย.</th>
                                                    <th>ธ.ค.</th>
                                                    <th>รวมทั้งปี</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tableBody">
                                               
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h4>สรุปการใช้งาน</h4>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="panel panel-primary">
                                        <div class="panel-heading">
                                            <h3 class="panel-title">ประเภทรถที่มีการจองสูงสุด</h3>
                                        </div>
                                        <div class="panel-body" id="topVehicleTypes">
                                            
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="panel panel-warning">
                                        <div class="panel-heading">
                                            <h3 class="panel-title">ช่วงเวลาที่มีการจองสูงสุด</h3>
                                        </div>
                                        <div class="panel-body" id="peakMonths">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/plugins/jquery-1.10.2.js"></script>
    <script src="assets/plugins/bootstrap/bootstrap.min.js"></script>
    <script src="assets/plugins/metisMenu/jquery.metisMenu.js"></script>
    <script src="assets/plugins/pace/pace.js"></script>
    <script src="assets/scripts/siminta.js"></script>

    <script>
        let bookingChart = null;
        
        $(document).ready(function() {
            
            loadBookingData();
            
           
            $("#filterForm").on("submit", function(e) {
                e.preventDefault();
                loadBookingData();
            });
        });
        
        function loadBookingData() {
            const year = $("#yearFilter").val();
            const chartType = $("#chartType").val();
            
            $.ajax({
                url: "ajax-get-booking-data.php",
                type: "GET",
                data: { year: year },
                dataType: "json",
                success: function(data) {
                    renderChart(data, chartType);
                    renderTable(data);
                    renderSummary(data);
                },
                error: function(xhr, status, error) {
                    console.error("Error loading data:", error);
                    alert("เกิดข้อผิดพลาดในการโหลดข้อมูล: " + error);
                }
            });
        }
        
        // ในส่วนของการสร้างกราฟ Pie Chart ให้แก้ไขเป็นดังนี้:

function renderChart(data, chartType) {
    const ctx = document.getElementById('bookingChart').getContext('2d');
    
    // ทำลายกราฟเดิม (ถ้ามี)
    if (bookingChart) {
        bookingChart.destroy();
    }
    
    if (chartType === 'pie') {
        // สำหรับกราฟวงกลม
        const totalsByVehicleType = {};
        
        data.forEach(item => {
            const vehicleTotal = item.months.reduce((sum, count) => sum + count, 0);
            totalsByVehicleType[item.vehicleType] = vehicleTotal;
        });
        
        // คำนวณเปอร์เซ็นต์
        const labels = Object.keys(totalsByVehicleType);
        const values = Object.values(totalsByVehicleType);
        const total = values.reduce((sum, val) => sum + val, 0);
        const percentages = values.map(value => Math.round((value / total) * 100));
        
        // สร้างข้อความที่จะแสดงใน labels (รวมเปอร์เซ็นต์)
        const labelWithPercentages = labels.map((label, index) => {
            return `${label}: ${percentages[index]}%`;
        });
        
        bookingChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: labelWithPercentages,
                datasets: [{
                    data: values,
                    backgroundColor: generateColors(labels.length),
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            font: {
                                size: 12
                            }
                        }
                    },
                    title: {
                        display: true,
                        text: 'สัดส่วนการจองรถแต่ละประเภททั้งปี ' + $("#yearFilter").val(),
                        font: { size: 16 }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                return `${value} คัน`;
                            }
                        }
                    },
                    // แสดงเปอร์เซ็นต์ที่กราฟโดยตรง
                    datalabels: {
                        display: true,
                        color: '#fff',
                        font: {
                            weight: 'bold',
                            size: 14
                        },
                        formatter: (value, ctx) => {
                            const total = ctx.chart.data.datasets[0].data.reduce((a, b) => a + b, 0);
                            const percentage = Math.round((value / total) * 100);
                            return percentage + '%';
                        }
                    }
                }
            },
            plugins: [ChartDataLabels]
        });
    } else {
        // คงเดิม - สำหรับกราฟประเภทอื่น (bar, line) ไม่เปลี่ยนแปลง
        const monthNames = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
        const datasets = [];
        const colors = generateColors(data.length);
        
        data.forEach((item, index) => {
            datasets.push({
                label: item.vehicleType,
                data: item.months,
                backgroundColor: chartType === 'line' ? colors[index] : colors[index] + '80', 
                borderColor: colors[index],
                borderWidth: 1,
                tension: 0.1,
                fill: chartType === 'line' ? false : undefined
            });
        });
        
        bookingChart = new Chart(ctx, {
            type: chartType,
            data: {
                labels: monthNames,
                datasets: datasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'จำนวนรถที่จอง (คัน)'
                        },
                        ticks: {
                            precision: 0
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'เดือน'
                        }
                    }
                },
                plugins: {
                    title: {
                        display: true,
                        text: 'ปริมาณการจองรถแต่ละประเภทปี ' + $("#yearFilter").val(),
                        font: { size: 16 }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.dataset.label || '';
                                const value = context.raw || 0;
                                return `${label}: ${value} คัน`;
                            }
                        }
                    }
                }
            }
        });
    }
}
        
        function renderTable(data) {
            const tableBody = $("#tableBody");
            tableBody.empty();
            
            data.forEach(item => {
                const total = item.months.reduce((sum, val) => sum + val, 0);
                let row = `<tr>
                    <td>${item.vehicleType}</td>`;
                
              
                item.months.forEach(count => {
                    row += `<td>${count}</td>`;
                });
                
            
                row += `<td><strong>${total}</strong></td></tr>`;
                tableBody.append(row);
            });
            
           
            const monthTotals = Array(12).fill(0);
            let grandTotal = 0;
            
            data.forEach(item => {
                item.months.forEach((count, idx) => {
                    monthTotals[idx] += count;
                    grandTotal += count;
                });
            });
            
            let summaryRow = `<tr class="bg-info">
                <td><strong>รวมทุกประเภท</strong></td>`;
            
            monthTotals.forEach(total => {
                summaryRow += `<td><strong>${total}</strong></td>`;
            });
            
            summaryRow += `<td><strong>${grandTotal}</strong></td></tr>`;
            tableBody.append(summaryRow);
        }
        
        function renderSummary(data) {
          
            const vehicleTotals = data.map(item => {
                return {
                    type: item.vehicleType,
                    total: item.months.reduce((sum, val) => sum + val, 0)
                };
            }).sort((a, b) => b.total - a.total);
            
            let topVehiclesHtml = '';
            for (let i = 0; i < Math.min(3, vehicleTotals.length); i++) {
                const percentage = Math.round((vehicleTotals[i].total / vehicleTotals.reduce((sum, item) => sum + item.total, 0)) * 100);
                topVehiclesHtml += `<div class="alert alert-success">
                    <strong>${i+1}. ${vehicleTotals[i].type}</strong>: ${vehicleTotals[i].total} คัน (${percentage}% ของการจองทั้งหมด)
                </div>`;
            }
            $("#topVehicleTypes").html(topVehiclesHtml || 'ไม่มีข้อมูลการจอง');
            
            const monthNames = ['มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน', 
                               'กรกฎาคม', 'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'];
            
            const monthTotals = Array(12).fill(0);
            data.forEach(item => {
                item.months.forEach((count, idx) => {
                    monthTotals[idx] += count;
                });
            });
            
            const peakMonthIndices = monthTotals
                .map((total, idx) => ({ index: idx, total: total }))
                .sort((a, b) => b.total - a.total)
                .slice(0, 3);
            
            let peakMonthsHtml = '';
            peakMonthIndices.forEach((month, idx) => {
                if (month.total > 0) {
                    const percentage = Math.round((month.total / monthTotals.reduce((sum, val) => sum + val, 0)) * 100);
                    peakMonthsHtml += `<div class="alert alert-warning">
                        <strong>${idx+1}. ${monthNames[month.index]}</strong>: ${month.total} คัน (${percentage}% ของการจองทั้งปี)
                    </div>`;
                }
            });
            $("#peakMonths").html(peakMonthsHtml || 'ไม่มีข้อมูลการจอง');
        }
    
        function generateColors(count) {
            const baseColors = [
                '#4e73df', '#1cc88a', '#f6c23e', '#e74a3b', '#36b9cc',
                '#6f42c1', '#fd7e14', '#20c9a6', '#858796', '#f19066',
                '#3c40c6', '#0fbcf9', '#00d8d6', '#05c46b', '#ffa801'
            ];
            
            if (count <= baseColors.length) {
                return baseColors.slice(0, count);
            }
            
            const colors = [...baseColors];
            for (let i = baseColors.length; i < count; i++) {
                const r = Math.floor(Math.random() * 255);
                const g = Math.floor(Math.random() * 255);
                const b = Math.floor(Math.random() * 255);
                colors.push(`rgb(${r}, ${g}, ${b})`);
            }
            
            return colors;
        }
    </script>
</body>

</html>