// ==========================================
// 1. ROOM PRICE DATABASE
// ==========================================
const roomPrices = {
    "VIP Grand Suite": 3000,
    "Family Luxury": 1500,
    "Executive Suite": 1100,
    "Deluxe": 600
};

const roomPrefixes = {
    "VIP Grand Suite": "VIP",
    "Family Luxury": "FAM",
    "Executive Suite": "EXE",
    "Deluxe": "DEL"
};

function generateRoomNumbers() {

    const category =
        document.getElementById("inputRoomCategory").value;

    const dropdown =
        document.getElementById("inputRoomNoOnly");

    dropdown.innerHTML = "";

    const prefix = roomPrefixes[category];

    for (let i = 101; i <= 150; i++) {

        const room = `${prefix}-${i}`;

        const option = document.createElement("option");

        option.value = room;

        option.textContent = room;

        if (bookedRooms.includes(room)) {

            option.disabled = true;

            option.textContent += " (Booked)";
        }

        dropdown.appendChild(option);
    }

    updateInvoicePreview();
}
// ==========================================
// 2. TAB NAVIGATION
// ==========================================
//function showSection(sectionId, element) {
    //document.querySelectorAll('.tab-content')
        //.forEach(section => section.classList.remove('active'));

    //document.querySelectorAll('.menu-item')
        //.forEach(item => item.classList.remove('active'));

    //document.getElementById(sectionId)
        //?.classList.add('active');

    //element?.classList.add('active');
//}

// ==========================================
// 3. LOGOUT
// ==========================================
document.getElementById('menuLogout')
?.addEventListener('click', function (e) {

    e.preventDefault();

    const confirmLogout = confirm(
        "Are you sure you want to log out?"
    );

    if (confirmLogout) {
        window.location.href = "/logout";
    }
});

// ==========================================
// 4. FORM HANDLING & AUTO PREVIEW
// ==========================================
const form = document.getElementById('hotelBillingForm');

if (form) {

    // Auto update preview bila input berubah
    form.addEventListener('input', updateInvoicePreview);

    function updateInvoicePreview() {

        const isCompany =
            document.querySelector(
                'input[name="billingType"]:checked'
            )?.value === 'Company';

        const nights =
            parseInt(document.getElementById('inputNights')?.value) || 0;

        const price =
            parseFloat(document.getElementById('inputPrice')?.value) || 0;

        const nationality =
            document.getElementById('inputNationality')?.value;

        // ==================================
        // UPDATE LABELS
        // ==================================
        const labelName =
            document.getElementById('labelGuestOrCompany');

        const labelEmail =
            document.getElementById('labelEmail');

        const rowPIC =
            document.getElementById('rowPIC');

        if (isCompany) {

            labelName.textContent = "Company Name";
            labelEmail.textContent = "Company Email";
            rowPIC.style.display = 'flex';

            document.getElementById('previewName')
                .textContent =
                document.getElementById('inputCompanyName')
                ?.value || '-';

            document.getElementById('previewEmail')
                .textContent =
                document.getElementById('inputCompanyEmail')
                ?.value || '-';

            document.getElementById('previewPIC')
                .textContent =
                document.getElementById('inputPICName')
                ?.value || '-';

        } else {

            labelName.textContent = "Guest Name";
            labelEmail.textContent = "Guest Email";
            rowPIC.style.display = 'none';

            document.getElementById('previewName')
                .textContent =
                document.getElementById('inputGuestName')
                ?.value || '-';

            document.getElementById('previewEmail')
                .textContent =
                document.getElementById('inputGuestEmail')
                ?.value || '-';
        }

        // ==================================
        // CALCULATION
        // ==================================
        const subtotal = nights * price;
        const sst = subtotal * 0.06;

        const tourismTax =
            nationality === 'Foreigner'
                ? nights * 10
                : 0;

        const grandTotal =
            subtotal + sst + tourismTax;

        // ==================================
        // UPDATE PREVIEW UI
        // ==================================
        document.getElementById('previewNights')
            .textContent = nights;

        document.getElementById('previewRate')
            .textContent =
            `RM ${price.toFixed(2)} / night`;

        document.getElementById('previewPaymentMethod')
            .textContent =
            document.getElementById('inputPaymentMethod')
            ?.value || '-';

        document.getElementById('previewPaymentStatus')
            .textContent =
            document.getElementById('inputPaymentStatus')
            ?.value.toUpperCase() || '-';

        document.getElementById('previewSubtotal')
            .textContent =
            `RM ${subtotal.toFixed(2)}`;

        document.getElementById('previewTax')
            .textContent =
            `RM ${sst.toFixed(2)}`;

        document.getElementById('previewTourism')
            .textContent =
            `RM ${tourismTax.toFixed(2)}`;

        document.getElementById('previewGrandTotal')
            .textContent =
            `RM ${grandTotal.toFixed(2)}`;

        document.getElementById('previewRoom')
            .textContent =
            document.getElementById('inputRoomNoOnly')
            ?.value || '-';
    }

    // ======================================
    // BILLING TYPE TOGGLE
    // ======================================
    window.toggleBillingType = function(type) {

        const personalFields =
            document.getElementById('personalGuestFields');

        const companyFields =
            document.getElementById('companyBillingFields');

        const guestName =
            document.getElementById('inputGuestName');

        const guestEmail =
            document.getElementById('inputGuestEmail');

        const companyName =
            document.getElementById('inputCompanyName');

        const companyEmail =
            document.getElementById('inputCompanyEmail');

        const picName =
            document.getElementById('inputPICName');

        if (type === 'Company') {

            personalFields.style.display = 'none';
            companyFields.style.display = 'block';

            // REMOVE required personal
            guestName.required = false;
            guestEmail.required = false;

            // ADD required company
            companyName.required = true;
            companyEmail.required = true;
            picName.required = true;

        } else {

            personalFields.style.display = 'block';
            companyFields.style.display = 'none';

            // ADD required personal
            guestName.required = true;
            guestEmail.required = true;

            // REMOVE required company
            companyName.required = false;
            companyEmail.required = false;
            picName.required = false;
        }

        updateInvoicePreview();
    };

    // ======================================
    // AUTO FILL ROOM PRICE
    // ======================================
    document.getElementById('inputRoomCategory')
    ?.addEventListener('change', function () {

        document.getElementById('inputPrice').value =
            roomPrices[this.value] || 0;

        generateRoomNumbers();
    });

    // ======================================
    // DATABASE SUBMISSION (LARAVEL)
    // ======================================
    form.addEventListener(
        'submit',
        async function (e) {

        e.preventDefault();

        const isCompany =
            document.querySelector(
            'input[name="billingType"]:checked'
            )?.value === 'Company';

        console.log("=== DEBUG SUBMIT ===");
        console.log("Billing Type:", isCompany);

        console.log("Company Name:", document.getElementById('inputCompanyName')?.value);
        console.log("Company Email:", document.getElementById('inputCompanyEmail')?.value);

        console.log("Guest Name:", document.getElementById('inputGuestName')?.value);
        console.log("Guest Email:", document.getElementById('inputGuestEmail')?.value);

        const payload = {

            billing_type:
                isCompany
                    ? 'Company'
                    : 'Personal',

            name: 
                isCompany
                    ? document.getElementById('inputCompanyName').value
                    : document.getElementById('inputGuestName').value,

            email: 
                isCompany
                    ? document.getElementById('inputCompanyEmail').value
                    : document.getElementById('inputGuestEmail').value,

            company_name: 
                isCompany
                    ? document.getElementById('inputCompanyName').value || null
                    : null,

            company_email: 
                isCompany
                    ? document.getElementById('inputCompanyEmail').value || null
                    : null,

            room_category:
                document.getElementById('inputRoomCategory').value,

            room_number:
                document.getElementById('inputRoomNoOnly').value,

            nights:
                document.getElementById('inputNights').value,

            grand_total:
                document.getElementById('previewGrandTotal')
                .textContent
                .replace('RM ', ''),

            price_per_night:
            document.getElementById('inputPrice').value,

            payment_method:
                document.getElementById('inputPaymentMethod').value,

            payment_status:
                document.getElementById('inputPaymentStatus').value,

            nationality:
                document.getElementById('inputNationality').value,

            pic_name:
                isCompany
                    ? document.getElementById('inputPICName').value
                    : null,

            _token:
                document.querySelector(
                'meta[name="csrf-token"]'
                )?.getAttribute('content')
        };
        console.log("PAYLOAD SENT:", payload);

        try {

            const response =
                await fetch('/save-billing', {

                method: 'POST',

                headers: {
                    'Content-Type':
                        'application/json',

                    'X-CSRF-TOKEN':
                        payload._token
                },

                body:
                    JSON.stringify(payload)
            });

            const result =
                await response.json();

            if (response.ok) {

                alert(
                    result.message ||
                    'Invoice saved successfully!'
                );

                location.reload();

            } else {

                console.error(
                    'Ralat:',
                    result
                );

                alert(
                    'Failed: ' +
                    (result.error ||
                    'Please check console')
                );
            }

        } catch (error) {

            console.error(
                'Server Error:',
                error
            );

            alert(
                'Something went wrong. Please try again.'
            );
        }
    });


    // ======================================
    // INITIAL LOAD
    // ======================================
    document.getElementById('inputPrice').value =
        roomPrices[
            document.getElementById('inputRoomCategory').value
        ];

    generateRoomNumbers();
}