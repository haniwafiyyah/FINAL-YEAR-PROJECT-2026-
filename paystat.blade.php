<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Payment Status</title>

<link rel="stylesheet" href="{{ asset('css/biling.css') }}">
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
            <div class="role-badge">
                Role : Finance Staff
            </div>
            <ul class="menu-list">

            <li class="menu-item {{ request()->is('finance-staff') ? 'active' : '' }}">
                <a href="/finance-staff" style="text-decoration:none; color:inherit;">
                    📝 New Billing
                </a>
            </li>

            <li class="menu-item {{ request()->is('billing-history') ? 'active' : '' }}">
                <a href="/history" style="text-decoration:none; color:inherit;">
                    📜 Billing History
                </a>
            </li>

            <li class="menu-item {{ request()->is('payment-status') ? 'active' : '' }}">
                <a href="/payment-status" style="text-decoration:none; color:inherit;">
                    💳 Payment Status
                </a>
            </li>

            <li class="menu-item {{ request()->is('edit-invoice') ? 'active' : '' }}">
                <a href="/edit-invoice" style="text-decoration:none; color:inherit;">
                    ⚙️ Edit Invoices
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
        <h1>Payment Status & Overview</h1>
        <p class="description">Monitor payment collections and easily filter invoices.</p>

        <div class="stats-container">
            <div class="stats-card paid">
                <div class="stats-title">TOTAL COLLECTED (PAID)</div>
                <div class="stats-value">RM {{ number_format($totalPaid, 2) }}</div>
            </div>
            <div class="stats-card pending">
                <div class="stats-title">TOTAL OUTSTANDING (PENDING)</div>
                <div class="stats-value">RM {{ number_format($totalPending, 2) }}</div>
            </div>
        </div>

        <input type="text" id="searchInput" class="search-bar" placeholder="🔍 Search by name, ID, or room..." onkeyup="filterTable()" style="width: 100%; padding: 10px; margin-bottom: 20px;">

        <div class="filter-wrapper" style="margin-bottom: 20px;">
            <label style="color: #c5a059; margin-right: 10px;">Filter By Status:</label>
            <select id="statusFilter" class="search-bar" style="padding: 10px; background: #333; color: white; border: 1px solid #444; border-radius: 5px;">
                <option value="all">Show All Invoices</option>
                <option value="paid">Paid</option>
                <option value="pending">Pending</option>
            </select>
        </div>

        <h2>Personal Billing</h2>
        <table id="personalTable">
            <thead>
                <tr><th>INVOICE ID</th><th>GUEST NAME</th><th>ROOM NO</th><th>METHOD</th><th>TOTAL</th><th>STATUS</th><th>ACTION</th></tr>
            </thead>
            <tbody>
                @foreach($personal as $p)
                <tr>
                    <td>#{{ $p->invoice_id }}</td>
                    <td>{{ $p->guest_name }}</td>
                    <td>{{ $p->room_number }}</td>
                    <td>{{ $p->payment_method }}</td>
                    <td>RM {{ number_format($p->grand_total, 2) }}</td>
                    <td>{{ $p->payment_status }}</td>
                    <td>
                        @if(strtolower($p->payment_status) == 'pending')
                            <button class="btn-mark-paid" data-id="{{ $p->invoice_id }}">
                                ✏️ Mark as Paid
                            </button>
                        @else
                            <span style="color: #6c757d;">Settled</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <h2>Bill to Company</h2>
        <table id="companyTable">
            <thead>
                <tr><th>INVOICE ID</th><th>COMPANY NAME</th><th>PIC</th><th>ROOM NO</th><th>METHOD</th><th>TOTAL</th><th>STATUS</th><th>ACTION</th></tr>
            </thead>
            <tbody>
                @foreach($company as $c)
                <tr>
                    <td>#{{ $c->invoice_id }}</td>
                    <td>{{ $c->company_name }}</td>
                    <td>{{ $c->pic_name }}</td>
                    <td>{{ $c->room_number }}</td>
                    <td>{{ $c->payment_method }}</td>
                    <td>RM {{ number_format($c->grand_total, 2) }}</td>
                    <td>{{ $c->payment_status }}</td>
                    <td>
                        @if(strtolower($c->payment_status) == 'pending')
                            <button class="btn-mark-paid" data-id="{{ $c->invoice_id }}">
                                ✏️ Mark as Paid
                            </button>
                        @else
                            <span style="color: #6c757d;">Settled</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<script defer src="{{ asset('js/paystat.js') }}"></script>
</body>
<footer style="text-align: center; padding: 20px; font-size: 12px; color: #888; position: fixed; bottom: 0; width: 100%; background-color: #000000; border-top: 1px solid #c5a059;">
    &copy; 2026 The RuMa Hotel and Residences | Developed by Hani Wafiyyah | All rights reserved.
</footer>
</html>