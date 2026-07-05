<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">

<title>Revenue Analytics</title>
<link rel="stylesheet" href="{{ asset('css/revenue.css') }}">

</head>

<body>

<div class="wrapper">
        <div class="sidebar">
            <div class="logo-container">
                <img src="assets/logo.png" alt="Logo" class="nav-logo-img">
                <div class="logo-text-wrapper">
                    <h2 class="gold-text" style="margin: 0; line-height: 1.2; font-size: 24px; letter-spacing: 3px;">THE RUMA</h2>
                    <span style="color: #c5a059; font-size: 10px; letter-spacing: 2px; text-transform: uppercase;">HOTEL AND RESIDENCES</span>
                </div>
            </div>
        <div class="role-badge">
            Role : Credit Manager
        </div>

        <ul class="menu-list">
            <li class="menu-item {{ request()->is('credit-history') ? 'active' : '' }}">
                <a href="/credit-history" style="text-decoration:none; color:inherit;">
                    📜 Billing History
                </a>
            </li>

            <li class="menu-item {{ request()->is('profit-analysis') ? 'active' : '' }}">
                <a href="/profit-analysis" style="text-decoration:none; color:inherit;">
                    📈 Revenue Analytics
                </a>
            </li>

            <a href="{{ route('logout') }}" style="text-decoration:none;">
                <li class="menu-item" style="margin-top: 40px; color: #ff4500;">
                    🚪 Logout
                </li>
            </a>
        </ul>
    </div>

    <div class="main-content">

        <!-- HEADER -->

        <div class="page-header">

            <div>

                <h1>Revenue Analytics</h1>

                <p class="subtitle">
                    Business Intelligence Dashboard
                </p>

                <p class="date">
                    {{ date('d F Y') }}
                </p>

            </div>

            <a id="btnDownloadPdf" class="download-btn" href="#">
                📄 Download Report
            </a>

        </div>

        <!-- KPI CARDS -->

        <div class="kpi-grid">

            <div class="card">
                <h3>Total Revenue</h3>

                <h2 id="totalRevenue">
                    RM {{ number_format($totalRevenue,2) }}
                </h2>
            </div>

            <div class="card">
                <h3>Paid Revenue</h3>

                <h2 id="paidRevenue">
                    RM {{ number_format($paidRevenue,2) }}
                </h2>
            </div>

            <div class="card">
                <h3>Pending Revenue</h3>

                <h2 id="pendingRevenue">
                    RM {{ number_format($pendingRevenue,2) }}
                </h2>
            </div>

            <div class="card">
                <h3>Total Invoices</h3>

                <h2 id="totalInvoices">
                    {{ $totalInvoices }}
                </h2>
            </div>

            <div class="card">
                <h3>Services Sold</h3>

                <h2 id="totalServices">
                    {{ $totalServices }}
                </h2>
            </div>

        </div>

        <div class="insight-grid">
            <div class="insight-card">
                <h4>🏨 Highest Revenue Room</h4>

                <h2 id="highestRoomName">
                    {{ $highestRoom->room_category ?? '-' }}
                </h2>

                <p id="highestRoomRevenue">
                    RM {{ number_format($highestRoom->revenue ?? 0,2) }}
                </p>

            </div>

            <div class="insight-card">

                <h4>🛎 Most Popular Service</h4>

                <h2 id="popularServiceName">
                    {{ $popularService->service_name ?? '-' }}
                </h2>

                <p id="popularServiceSold">
                    {{ $popularService->sold ?? 0 }} Sold
                </p>

            </div>

            <div class="insight-card">

                <h4>💳 Collection Rate</h4>

                <h2 id="collectionRate">
                    {{ $collectionRate }}%
                </h2>

            </div>

            <div class="insight-card">

                <h4>⏳ Outstanding Revenue</h4>

                <h2 id="outstandingRevenue">
                    RM {{ number_format($outstandingRevenue,2) }}
                </h2>

            </div>

            <div class="insight-card">

                <h4>📅 Best Revenue Month</h4>

                <h2 id="bestMonth">
                    {{ $bestMonth->month ?? '-' }}
                </h2>

            </div>

            <div class="insight-card">

                <h4>⚠ Highest Pending Room</h4>

                <h2 id="highestPendingRoom">
                    {{ $highestPendingRoom->room_category ?? '-' }}
                </h2>

                <p id="highestPendingValue">
                    RM {{ number_format($highestPendingRoom->pending ?? 0,2) }}
                </p>

            </div>

        </div>

        <!-- FILTER -->

        <div class="filter-box">
            <div class="filter-group">
                <label>View By</label>

                <select id="viewBy">
                    <option value="daily">Daily</option>
                    <option value="weekly">Weekly</option>
                    <option value="monthly" selected>Monthly</option>
                    <option value="yearly">Yearly</option>
                    <option value="custom">Custom Date</option>
                </select>
            </div>

            <div class="filter-group">
                <label>Month</label>
                <input type="month" id="monthPicker" value="{{ date('Y-m') }}">
            </div>

            <div class="filter-group" id="yearContainer" style="display:none;">
                <label>Year</label>

                <input type="number" id="yearPicker"
                    value="{{ date('Y') }}"
                    min="2024"
                    max="2035">
            </div>

            <div class="filter-group" id="customContainer" style="display:none;">
                <label>From</label>
                <input type="date" id="fromDate">
            </div>

            <div class="filter-group" id="customContainer2" style="display:none;">
                <label>To</label>
                <input type="date" id="toDate">
            </div>

            <button id="btnApplyFilter">
                Apply Filter
            </button>
        </div>

        <!-- TOGGLE -->
        <div class="view-toggle">

            <button id="btnTableView" class="active">
                📋 Table
            </button>

            <button id="btnBarChart">
                📊 Bar Chart
            </button>

            <button id="btnPieChart">
                🥧 Pie Chart
            </button>

            <button id="btnTrendChart">
                📈 Trend
            </button>

        </div>

        <h2>
            Revenue Analytics Chart
        </h2>

        <!-- PLACEHOLDER -->
        <div id="tableView" class="content-box">

            <h2>🏨 Room Revenue</h2>

                <table class="report-table">

                <thead>

                <tr>
                    <th>Room Category</th>
                    <th>Paid</th>
                    <th>Pending</th>
                    <th>Total</th>
                </tr>

                </thead>

                <tbody id="roomTableBody">
                    @foreach($roomBreakdown as $room)
                    <tr>

                        <td>
                            {{ $room->room_category }}
                        </td>

                        <td id="roomGrandPaid" class="paid">
                            RM {{ number_format($room->paid,2) }}
                        </td>

                        <td id="roomGrandPending" class="pending">
                            RM {{ number_format($room->pending,2) }}
                        </td>

                        <td id="roomGrandTotal">
                            <strong>
                                RM {{ number_format($room->total,2) }}
                            </strong>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

                <tfoot>
                    <tr class="grand-total">
                        <td>
                            <strong>Grand Total</strong>
                        </td>
                        <td>
                            <strong id="roomGrandPaid">
                            RM {{ number_format($roomGrandTotal['paid'],2) }}
                            </strong>
                        </td>
                        <td>
                            <strong id="roomGrandPending">
                            RM {{ number_format($roomGrandTotal['pending'],2) }}
                            </strong>
                        </td>
                        <td>
                            <strong id="roomGrandTotal">
                            RM {{ number_format($roomGrandTotal['total'],2) }}
                            </strong>
                        </td>
                    </tr>
                </tfoot>
            </table>

            <h2 style="margin-top:50px;">
                🛎 Service Revenue
            </h2>

            <table class="report-table">

            <thead>
                <tr>
                    <th>Service Category</th>
                    <th>Paid</th>
                    <th>Pending</th>
                    <th>Total</th>
                </tr>
            </thead>

                <tbody id="serviceTableBody">
                    @foreach($serviceBreakdown as $service)
                    <tr>
                    <td>
                        {{ $service->category_name }}
                    </td>
                    <td id="serviceGrandPaid" class="paid">
                        RM {{ number_format($service->paid,2) }}
                    </td>

                    <td id="serviceGrandPending" class="pending">
                        RM {{ number_format($service->pending,2) }}
                    </td>

                    <td id="serviceGrandTotal">
                        <strong>
                            RM {{ number_format($service->total,2) }}
                        </strong>
                    </td>
                    </tr>
                    @endforeach
                </tbody>

                <tfoot>
                    <tr class="grand-total">
                        <td>
                            <strong>Grand Total</strong>
                        </td>
                        <td>
                            <strong id="serviceGrandPaid">
                            RM {{ number_format($serviceGrandTotal['paid'],2) }}
                            </strong>
                        </td>
                        <td>
                            <strong id="serviceGrandPending">
                            RM {{ number_format($serviceGrandTotal['pending'],2) }}
                            </strong>
                        </td>
                        <td>
                            <strong id="serviceGrandTotal">
                            RM {{ number_format($serviceGrandTotal['total'],2) }}
                            </strong>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div id="barChartView" style="display:none;">
            <div class="chart-card">
                <h2>🏨 Room Revenue</h2>
                <canvas id="roomChart"></canvas>
            </div>

            <div class="chart-card">
                <h2>🛎 Service Revenue</h2>
                <canvas id="serviceChart"></canvas>
            </div>
        </div>

        <div id="pieChartView" style="display:none;">
            <div class="chart-card">
                <div class="chart-toolbar">

                    <label>
                        Distribution By
                    </label>

                    <select id="pieType">

                        <option value="room">
                            Room Revenue
                        </option>

                        <option value="service">
                            Service Revenue
                        </option>

                    </select>
                </div>
                    <canvas id="pieChart"></canvas>
                </div>
        </div>

        <div id="trendChartView" style="display:none;">

            <div class="chart-card">
                <h2>Revenue Trend</h2>
                <canvas id="trendChart"></canvas>
            </div>
        </div>
        </div>
        </div>
    </div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="{{ asset('js/revenue.js') }}"></script>
<script>
currentRevenueData = {
    trendData:@json($trendData),
    roomBreakdown:@json($roomBreakdown),
    serviceBreakdown:@json($serviceBreakdown)
};

renderRoomChart(currentRevenueData);
renderServiceChart(currentRevenueData);
renderPieChart(currentRevenueData);
renderTrendChart(currentRevenueData);
</script>
</body>
<footer style="text-align: center; padding: 20px; font-size: 12px; color: #888; position: fixed; bottom: 0; width: 100%; background-color: #000000; border-top: 1px solid #c5a059;">
    &copy; 2026 The RuMa Hotel and Residences | Developed by Hani Wafiyyah | All rights reserved.
</footer>
</html>