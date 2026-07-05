<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>The RuMa | Guest Billing Dashboard</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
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
        <section id="newBillingSection" class="tab-content active">
            <h1 class="content-title">Guest Billing Management</h1>
            <p class="content-subtitle">Enter guest check-out details to generate a luxury tax invoice.</p>

            <div class="billing-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-card">
                    <form id="hotelBillingForm">
                        @csrf
                        <div class="form-section-title" style="color: #c5a059;">Billing Type</div>
                            <div style="display: flex; gap: 30px; margin-bottom: 20px;">
                                
                                <label style="color: #fff; cursor: pointer; display: flex; align-items: center; gap: 10px;">
                                    <input type="radio" name="billingType" value="Personal" checked onclick="toggleBillingType('Personal')" style="width: 16px; height: 16px;"> 
                                    Personal Billing
                                </label>

                                <label style="color: #fff; cursor: pointer; display: flex; align-items: center; gap: 10px;">
                                    <input type="radio" name="billingType" value="Company" onclick="toggleBillingType('Company')" style="width: 16px; height: 16px;"> 
                                    Bill to Company
                                </label>
                            </div>

                        <div id="companyBillingFields" style="display: none; border: 1px solid #c5a059; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
                            <div class="form-group"><label>Company Name</label><input type="text" id="inputCompanyName" placeholder="e.g. Southwest Corp"></div>
                            <div class="form-group"><label>PIC Name</label><input type="text" id="inputPICName" placeholder="e.g. Mr. Adam"></div>
                            <div class="form-group"><label>Company Email</label><input type="email" id="inputCompanyEmail" placeholder="e.g. finance@corp.com"></div>
                        </div>

                        <div id="personalGuestFields">
                            <div class="form-group"><label>Guest Full Name</label><input type="text" id="inputGuestName" placeholder="e.g. Hani Wafiyyah" required></div>
                            <div class="form-group"><label>Guest Email</label><input type="email" id="inputGuestEmail" placeholder="e.g. hani@example.com" required></div>
                        </div>
                        
                        <div class="form-row" style="display: flex; gap: 10px;">
                            <div class="form-group" style="flex: 2;"><label>Room Category</label>
                                <select id="inputRoomCategory" required>
                                    <option value="VIP Grand Suite">🌟 VIP Grand Suite (RM 3,000)</option>
                                    <option value="Family Luxury">👨‍👩‍👧 Family Luxury Room (RM 1,500)</option>
                                    <option value="Executive Suite">✨ Executive Suite (RM 1,100)</option>
                                    <option value="Deluxe">🛏️ Deluxe Room (RM 600)</option>
                                </select>
                            </div>
                            <div class="form-group" style="flex: 1;">
                                <label>Room Number</label>
                                <select id="inputRoomNoOnly" required>
                                </select>
                            </div>
                        </div>

                        <div class="form-row" style="display: flex; gap: 10px;">
                            <div class="form-group" style="flex: 1;"><label>Nights Stayed</label><input type="number" id="inputNights" value="1" min="1" required></div>
                            <div class="form-group" style="flex: 1;"><label>Price Per Night (RM)</label><input type="number" id="inputPrice" placeholder="RM 0.00" min="0" required></div>
                        </div>

                        <div class="form-section-title" style="margin-top: 25px;">Payment Details</div>
                        <div class="form-row" style="display: flex; gap: 10px;">
                            <div class="form-group" style="flex: 1;"><label>Payment Method</label>
                                <select id="inputPaymentMethod" required>
                                    <option value="Cash">💵 Cash</option>
                                    <option value="Credit/Debit Card">💳 Credit/Debit Card</option>
                                    <option value="Online Banking">🌐 Online Banking (FPX)</option>
                                </select>
                            </div>
                            <div class="form-group" style="flex: 1;"><label>Billing Status</label>
                                <select id="inputPaymentStatus" required>
                                    <option value="Paid">✅ Paid</option>
                                    <option value="Pending">⏳ Pending</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Guest Nationality</label>
                            <select id="inputNationality" onchange="updateInvoicePreview()" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #c5a059; background: #222; color: #fff;">
                                <option value="Malaysian">🇲🇾 Malaysian</option>
                                <option value="Foreigner">🌍 Foreigner</option>
                            </select>
                        </div>
                        <button type="submit" class="btn-action">GENERATE & SAVE INVOICE</button>
                    </form>
                </div>

                <div class="invoice-preview-card" style="background: #161616; padding: 20px; border: 1px solid #c5a059; color: #fff;">
                    <div class="preview-header" style="text-align: center; border-bottom: 1px solid #333; margin-bottom: 15px;">
                        <h3 style="color: #c5a059; margin: 0; letter-spacing: 2px;">TAX INVOICE</h3>
                        <p style="font-size: 11px; margin: 5px 0; color: #aaa;">THE RUMA HOTEL & RESIDENCES</p>
                    </div>

                    <div id="previewDetails" style="font-size: 13px; margin-bottom: 15px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 3px;"><span id="labelGuestOrCompany">Guest Name</span><span>: <span id="previewName">-</span></span></div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 3px;"><span id="labelEmail">Email</span><span>: <span id="previewEmail">-</span></span></div>
                        <div id="rowPIC" style="display: none; justify-content: space-between; margin-bottom: 3px;"><span>PIC Name</span><span>: <span id="previewPIC">-</span></span></div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 3px;">
                            <span>Room No</span><span>: <span id="previewRoom">-</span></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 3px;"><span>Nights Stayed</span><span>: <span id="previewNights">1</span></span></div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 3px;"><span>Room Rate</span><span>: <span id="previewRate">RM 0.00 / night</span></span></div>
                    </div>

                    <hr style="border: 0; border-top: 1px dashed #333; margin: 10px 0;">

                    <div style="font-size: 13px; margin-bottom: 15px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 3px;"><span>Payment Method:</span><span id="previewPaymentMethod">Cash</span></div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3px;">
                            <span>Billing Status:</span>
                            <span id="previewPaymentStatus" style="background: #c5a059; color: #000; padding: 2px 8px; border-radius: 3px; font-weight: bold; font-size: 11px;">PAID</span>
                        </div>
                    </div>

                    <hr style="border: 0; border-top: 1px solid #333; margin: 10px 0;">

                    <div class="calculation-section" style="font-size: 13px; margin-bottom: 15px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 3px;"><span>Room Charges (Subtotal)</span><span id="previewSubtotal">RM 0.00</span></div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 3px;"><span>Service Tax (6% SST)</span><span id="previewTax">RM 0.00</span></div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 3px;"><span>Tourism Tax (Flat)</span><span id="previewTourism">RM 10.00</span></div>
                    </div>

                    <div style="background: #c5a059; color: #000; padding: 12px; display: flex; justify-content: space-between; font-weight: bold; font-size: 15px;">
                        <span>GRAND TOTAL</span><span id="previewGrandTotal">RM 0.00</span>
                    </div>
                </div>
            </div>
        </section>

        </div>
</div>

<script>
    const bookedRooms = @json($bookedRooms);
</script>

<script src="{{ asset('js/billing.js') }}"></script>
</body>
<footer style="text-align: center; padding: 20px; font-size: 12px; color: #888; position: fixed; bottom: 0; width: 100%; background-color: #000000; border-top: 1px solid #c5a059;">
    &copy; 2026 The RuMa Hotel and Residences | Developed by Hani Wafiyyah | All rights reserved.
</footer>
</html>