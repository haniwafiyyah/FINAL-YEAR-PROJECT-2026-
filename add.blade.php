<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <title>Edit Invoices & Add-ons</title>

    <link rel="stylesheet" href="{{ asset('css/biling.css') }}">
    <link rel="stylesheet" href="{{ asset('css/add.css') }}">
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

        <div class="page-header">
            <h1>Invoice Amendment & Service Charges</h1>
            <p>
                Amend guest invoices by adding approved service charges such as
                Laundry, In-Room Dining and Mini-Bar purchases.
            </p>
        </div>

        <div class="amendment-layout">

            <!-- LEFT PANEL -->
            <div class="left-panel">

                <!-- Invoice Search -->
                <div class="card">
                    <h3>Search & Select Invoice</h3>

                    <select id="invoiceSearch" style="width:100%">
                        <option value="">
                            Search Invoice ID / Guest Name / Room...
                        </option>
                    </select>
                </div>

                
                <!-- Staff Information -->
                <div class="card">
                    <h3>Logged Staff Information</h3>

                    
                    <div class="info-grid">

                        <div class="info-box">
                            <label>Staff ID</label>
                            <span id="staffIdDisplay">
                                <p>{{ session('user_id') }}</p>
                            </span>
                        </div>

                        <div class="info-box">
                            <label>Role</label>
                            <span id="staffRoleDisplay">
                                <p>{{ session('user_role') }}</p>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Add Service -->
                <div class="card">

                    <h3>Add Additional Service</h3>

                    <form id="addServiceForm">

                        @csrf

                        <input
                            type="hidden"
                            id="selectedInvoiceId"
                            name="invoice_id"
                        >

                        <div class="form-group">
                            <label>Service Category</label>

                            <select
                                id="serviceCategory"
                                name="category_name"
                                required
                            >
                                <option value="">
                                    Select Category
                                </option>

                                <option value="Laundry">
                                    Laundry
                                </option>

                                <option value="In-Room Dining">
                                    In-Room Dining
                                </option>

                                <option value="Mini-Bar">
                                    Mini-Bar
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Service Item</label>

                            <select
                                id="serviceItem"
                                name="service_name"
                                required
                            >
                                <option value="">
                                    Select Service
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Quantity</label>

                            <input
                                type="number"
                                id="quantity"
                                name="quantity"
                                min="1"
                                value="1"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label>Unit Price (RM)</label>

                            <input
                                type="text"
                                id="unitPrice"
                                readonly
                            >
                        </div>

                        <div class="form-group">
                            <label>Remarks (Optional)</label>

                            <textarea
                                id="remarks"
                                name="item_description"
                                rows="3"
                            ></textarea>
                        </div>

                        <div class="form-section-title">
                            Payment Details
                        </div>

                        <div class="form-row" style="display:flex; gap:10px;">

                            <div class="form-group" style="flex:1;">
                                <label>Payment Method</label>

                                <select id="servicePaymentMethod" required>

                                    <option value="Cash">
                                        💵 Cash
                                    </option>

                                    <option value="Credit/Debit Card">
                                        💳 Credit/Debit Card
                                    </option>

                                    <option value="Online Banking">
                                        🌐 Online Banking (FPX)
                                    </option>

                                </select>
                            </div>

                            <div class="form-group" style="flex:1;">
                                <label>Payment Status</label>

                                <select id="servicePaymentStatus" required>

                                    <option value="Pending">
                                        ⏳ Pending
                                    </option>

                                    <option value="Paid">
                                        ✅ Paid
                                    </option>

                                </select>

                            </div>

                        </div>

                        <button
                            type="submit"
                            id="btnAddService"
                            class="btn-primary"
                        >
                            + Add To Amendment List
                        </button>

                    </form>

                </div>

                <!-- Queue -->
                <div class="card">

                    <h3>Amendment Queue</h3>

                    <div class="table-wrapper">

                        <table class="service-table">

                            <thead>
                                <tr>
                                    <th>Category</th>
                                    <th>Service</th>
                                    <th>Qty</th>
                                    <th>Unit Price</th>
                                    <th>Total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody id="serviceTableBody">

                                <tr>
                                    <td colspan="6" class="empty-row">
                                        No services added yet
                                    </td>
                                </tr>

                            </tbody>

                        </table>
                        <div class="queue-actions">
                            <button
                                type="button"
                                id="btnSaveAmendments"
                                class="btn-primary"
                            >
                                Save Amendments
                            </button>
                        </div>

                    </div>

                </div>

            </div>

            <!-- RIGHT PANEL -->
            <div class="right-panel">

                <div class="invoice-preview-card">

                    <div class="invoice-header">

                        <img
                            src="{{ asset('assets/logo.png') }}"
                            class="invoice-logo"
                            alt="Logo"
                        >

                        <div>
                            <h2>THE RUMA HOTEL & RESIDENCES</h2>
                            <p>AMENDED TAX INVOICE</p>
                        </div>

                    </div>

                    <!-- Invoice Information -->
                    <div class="section">

                        <h3>Invoice Information</h3>

                        <div class="preview-grid">

                            <div>
                                <label>Invoice ID</label>
                                <p id="previewInvoiceId">-</p>
                            </div>

                            <div>
                                <label>Status</label>
                                <p id="previewStatus">-</p>
                            </div>

                            <div>
                                <label>Invoice Date</label>
                                <p id="previewInvoiceDate">-</p>
                            </div>

                        </div>

                    </div>

                    <!-- Guest / Company -->
                    <div class="section">

                        <h3>Guest / Company Information</h3>

                        <div id="customerInfo">

                            <p>
                                Select an invoice to view details
                            </p>

                        </div>

                    </div>

                    <!-- Room -->
                    <div class="section">

                        <h3>Room Information</h3>

                        <div class="preview-grid">

                            <div>
                                <label>Room Category</label>
                                <p id="previewRoomCategory">-</p>
                            </div>

                            <div>
                                <label>Room Number</label>
                                <p id="previewRoomNumber">-</p>
                            </div>

                            <div>
                                <label>Nights Stayed</label>
                                <p id="previewNights">-</p>
                            </div>

                            <div>
                                <label>Payment Method</label>
                                <p id="previewPaymentMethod">-</p>
                            </div>

                        </div>

                    </div>

                    <!-- Additional Services -->
                    <div class="section">

                        <h3>Additional Services</h3>

                        <div id="serviceList">

                            <p class="empty-text">
                                No services added
                            </p>

                        </div>

                    </div>

                    <!-- Summary -->
                    <div class="section">

                        <h3>Billing Summary</h3>

                        <div class="summary-row">
                            <span>Original Grand Total</span>
                            <span id="originalTotal">
                                RM 0.00
                            </span>
                        </div>

                        <div class="summary-row">
                            <span>Additional Charges</span>
                            <span id="addonTotal">
                                RM 0.00
                            </span>
                        </div>

                        <div class="summary-row">
                            <span>Amended Subtotal</span>
                            <span id="subtotalDisplay">
                                RM 0.00
                            </span>
                        </div>

                        <div class="summary-row">
                            <span>SST</span>
                            <span id="sstDisplay">
                                RM 0.00
                            </span>
                        </div>

                        <div class="summary-row">
                            <span>Tourism Tax</span>
                            <span id="tourismDisplay">
                                RM 0.00
                            </span>
                        </div>

                        <div class="summary-row grand-total">
                            <span>Amended Grand Total</span>
                            <span id="amendedTotal">
                                RM 0.00
                            </span>
                        </div>

                    </div>

                    <div class="section">
                        <h3>Audit Information</h3>

                        <div class="preview-grid">

                            <div>
                                <label>Modified By</label>

                                <p>
                                    {{ session('user_id') }}
                                </p>
                            </div>

                            <div>
                                <label>User Role</label>

                                <p>
                                    {{ session('user_role') }}
                                </p>
                            </div>

                        </div>

                    </div>

                    <div class="action-buttons">
                        <button type="button" id="btnPreviewPdf" class="gold-btn">
                            📄 Preview Amended PDF
                        </button>

                        <button type="button" id="btnEmailPdf" class="btn-primary">
                            📧 Email To Guest
                        </button>
                    </div>

                </div>

            </div>

        </div>

    </div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{ asset('js/add.js') }}"></script>
</body>
<footer style="text-align: center; padding: 20px; font-size: 12px; color: #888; position: fixed; bottom: 0; width: 100%; background-color: #000000; border-top: 1px solid #c5a059;">
    &copy; 2026 The RuMa Hotel and Residences | Developed by Hani Wafiyyah | All rights reserved.
</footer>
</html>