<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The RuMa | Credit Manager</title>
    <link rel="stylesheet" href="{{ asset('css/credit_manager.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <div class="wrapper">
        <div class="sidebar">
            <div class="logo-container">
                <img src="assets/logo.png" alt="Logo" class="nav-logo-img">
                <div class="logo-text-wrapper">
                    <h2 class="gold-text" style="margin: 0; line-height: 1.2; font-size: 24px; letter-spacing: 3px; font-weight: bold;">THE RUMA</h2>
                    <span style="color: #c5a059; font-size: 10px; letter-spacing: 2px; text-transform: uppercase;">HOTEL AND RESIDENCES</span>
                </div>
            </div>
            <div class="admin-badge">Role: Credit Manager</div>
            <ul class="menu-list">
                <li class="menu-item" onclick="showSection('analytics')">Profit Analytics</li>
                <li class="menu-item" onclick="showSection('billing')">Billing Records</li>
                <li class="menu-item" id="menuLogout" style="margin-top: 40px; border-left: 3px solid #ff4500; color: #ff4500; background: rgba(255, 69, 0, 0.05);">🚪 Logout</li>
            </ul>
        </div>

        <div class="main-content">
            <div id="analytics" class="section">
                <h1 class="content-title">Profit Analytics</h1>
                <button onclick="toggleView()" class="menu-item" style="display:inline-block; width:auto;">Toggle Table/Chart View</button>
                <button onclick="window.print()" class="menu-item" style="display:inline-block; width:auto;">Generate Report</button>
                <div id="tableArea" style="margin-top:20px;">
                    <table><thead><tr><th>Category</th><th>Profit (RM)</th></tr></thead><tbody><tr><td>Deluxe Room</td><td>45,000</td></tr></tbody></table>
                </div>
                <div id="chartArea" class="hidden" style="margin-top:20px; width:600px;"><canvas id="myChart"></canvas></div>
            </div>

            <div id="billing" class="section hidden">
                <h1 class="content-title">Billing Records</h1>
                <input type="text" id="searchBar" placeholder="Search..." style="padding:10px; width:100%; margin-bottom:20px; background:#1a1a1a; color:white; border:1px solid #444;">
                <h3>Personal Billing</h3>
                <table id="tblPersonal">
                    <thead><tr><th>INVOICE ID</th><th>GUEST NAME</th><th>ROOM NO</th><th>METHOD</th><th>GRAND TOTAL</th><th>STATUS</th></tr></thead>
                    <tbody><tr><td>#INV-8432</td><td>Hani Wafiyyah</td><td>Deluxe 103</td><td>Credit Card</td><td>RM 3,190.00</td><td><span class="status-paid">PAID</span></td></tr></tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="footer-bar">2026 THE RUMA HOTEL AND RESIDENCES | All rights reserved.</div>
    <script src="credit_manager.js"></script>
</body>
<footer style="text-align: center; padding: 20px; font-size: 12px; color: #888; position: fixed; bottom: 0; width: 100%; background-color: #000000; border-top: 1px solid #c5a059;">
    &copy; 2026 The RuMa Hotel and Residences | Developed by Hani Wafiyyah | All rights reserved.
</footer>
</html>