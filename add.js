// ==========================================
// SERVICE MENU DATABASE
// ==========================================

const serviceMenus = {

    "Laundry": [

        {
            name: "Standard Laundry",
            price: 15.00
        },

        {
            name: "Dry Cleaning",
            price: 25.00
        },

        {
            name: "Express Laundry",
            price: 35.00
        },

        {
            name: "Ironing Service",
            price: 10.00
        }

    ],

    "Mini-Bar": [

        {
            name: "Coca Cola",
            price: 8.00
        },

        {
            name: "Orange Juice",
            price: 12.00
        },

        {
            name: "Potato Chips",
            price: 10.00
        },

        {
            name: "Chocolate Bar",
            price: 9.00
        },

        {
            name: "Burger Ayam",
            price: 15.00
        },

        {
            name: "Burger Wagyu",
            price: 39.80
        }

    ],

    "In-Room Dining": [

        {
            name: "Nasi Lemak",
            price: 28.00
        },

        {
            name: "Club Sandwich",
            price: 35.00
        },

        {
            name: "Chicken Chop",
            price: 45.00
        },

        {
            name: "Grilled Salmon",
            price: 65.00
        },

        {
            name: "Mushroom Soup",
            price: 18.00
        }

    ]

};

// ==========================================
// GLOBAL VARIABLES
// ==========================================

let amendmentCart = [];

let selectedInvoice = null;

let originalGrandTotal = 0;

// ==========================================
// CSRF
// ==========================================

$.ajaxSetup({

    headers: {
        'X-CSRF-TOKEN':
        $('meta[name="csrf-token"]').attr('content')
    }

});

// ==========================================
// INVOICE SEARCH
// ==========================================

$('#invoiceSearch').select2({

    placeholder:
    "Search Invoice ID / Guest Name / Room",

    ajax: {

        url: '/edit-invoice/search',

        dataType: 'json',

        delay: 250,

        data: function(params) {

            return {
                q: params.term
            };

        },

        processResults: function(data) {

            return {
                results: data.results
            };

        }

    }

});

$('#invoiceSearch').on('change', function() {

    const invoiceId = $(this).val();

    if (!invoiceId) return;

    $('#selectedInvoiceId').val(invoiceId);

    loadInvoice(invoiceId);

});

function loadInvoice(invoiceId)
{
    
    $.get(
        '/edit-invoice/details/' + invoiceId,

        function(response)
        {

            if (!response.success)
            {
                alert('Invoice not found');
                return;
            }

            selectedInvoice = response;

            originalGrandTotal =
            parseFloat(response.grand_total);

            $('#staffIdDisplay').text(response.staff_id || 'N/A');
            $('#staffRoleDisplay').text(response.staff_role || 'N/A');

            populateInvoicePreview(response);
            loadExistingServices(invoiceId);
        }
    );
}

function populateInvoicePreview(data)
{
    $('#previewInvoiceId').text(data.invoice_id);

    $('#previewInvoiceDate')
        .text(data.invoice_date);

    $('#previewStatus').html(

        data.payment_status === 'Paid'

        ?

        '<span class="status-paid">Paid</span>'

        :

        '<span class="status-pending">Pending</span>'
    );

    $('#previewRoomCategory')
        .text(data.room_category);

    $('#previewRoomNumber')
        .text(data.room_number);

    $('#previewNights')
        .text(data.nights);

    $('#previewPaymentMethod')
        .text(data.payment_method);

    $('#originalTotal')
        .text(
            'RM ' +
            parseFloat(data.grand_total)
            .toFixed(2)
        );
    
    $('#subtotalDisplay').text(
        'RM ' +
        parseFloat(data.subtotal).toFixed(2)
    );

    $('#sstDisplay').text(
        'RM ' +
        parseFloat(data.sst_amount).toFixed(2)
    );

    $('#tourismDisplay').text(
        'RM ' +
        parseFloat(data.tourism_tax).toFixed(2)
    );    

    $('#staffIdDisplay').text(data.staff_id || 'N/A');
    $('#staffRoleDisplay').text(data.staff_role || 'N/A');

    populateCustomerInfo(data);
}

function populateCustomerInfo(data)
{
    let html = '';

    if (data.billing_type?.toLowerCase() === 'company')
    {
        html = `
            <p><strong>Company:</strong> ${data.company_name || 'N/A'}</p>
            <p><strong>PIC:</strong> ${data.pic_name || 'N/A'}</p>
            <p><strong>Email:</strong> ${data.company_email || 'N/A'}</p>
        `;
    }
    else
    {
        html = `
            <p><strong>Guest Name:</strong> ${data.guest_name || 'N/A'}</p>
            <p><strong>Email:</strong> ${data.email || 'N/A'}</p>
        `;
    }

    $('#staffIdDisplay').text(data.staff_id || 'N/A');
    $('#staffRoleDisplay').text(data.staff_role || 'N/A');

    $('#customerInfo').html(html);
}

// ==========================================
// CATEGORY CHANGE
// ==========================================

$('#serviceCategory').on('change', function()
{
    const category = $(this).val();

    const serviceDropdown =
    $('#serviceItem');

    serviceDropdown.empty();

    serviceDropdown.append(
        `<option value="">
            Select Service
        </option>`
    );

    $('#unitPrice').val('');

    if(!category) return;

    serviceMenus[category].forEach(service => {

        serviceDropdown.append(

            `<option
                value="${service.name}"
                data-price="${service.price}"
            >
                ${service.name}
                (RM ${service.price.toFixed(2)})
            </option>`

        );

    });

});

// ==========================================
// SERVICE CHANGE
// ==========================================

$('#serviceItem').on('change', function()
{
    const selectedOption =
    $(this).find(':selected');

    const price =
    selectedOption.data('price');

    if(price)
    {
        $('#unitPrice').val(
            parseFloat(price).toFixed(2)
        );
    }
});

// ==========================================
// ADD TO CART
// ==========================================

$('#addServiceForm').on('submit', function(e)
{
    e.preventDefault();

    if(!selectedInvoice)
    {
        alert(
            'Please select an invoice first.'
        );
        return;
    }

    const category =
    $('#serviceCategory').val();

    const service =
    $('#serviceItem').val();

    const quantity =
    parseInt($('#quantity').val());

    const price =
    parseFloat($('#unitPrice').val());

    const paymentMethod =
    $('#servicePaymentMethod').val();

    const paymentStatus =
    $('#servicePaymentStatus').val();

    const remarks =
    $('#remarks').val();

    if(!category || !service)
    {
        alert(
            'Please select a service.'
        );
        return;
    }

    const total =
    quantity * price;

    amendmentCart.push({

        category_name: category,

        service_name: service,

        quantity: quantity,

        price_per_unit: price,

        total_price: total,

        item_description: remarks,

        payment_method: paymentMethod,

        payment_status: paymentStatus

    });

    renderCart();

    updatePreviewTotals();

    this.reset();

    $('#serviceItem').html(
        '<option value="">Select Service</option>'
    );

    $('#unitPrice').val('');
});

// ==========================================
// RENDER CART
// ==========================================

function renderCart()
{
    const tbody =
    $('#serviceTableBody');

    tbody.empty();

    if(amendmentCart.length === 0)
    {
        tbody.html(`
            <tr>
                <td colspan="6"
                    class="empty-row">
                    No services added yet
                </td>
            </tr>
        `);

        return;
    }

    amendmentCart.forEach(
        (item,index) =>
    {
        tbody.append(`

            <tr>

                <td>
                    ${item.category_name}
                </td>

                <td>
                    ${item.service_name}
                </td>

                <td>
                    ${item.quantity}
                </td>

                <td>
                    RM ${item.price_per_unit.toFixed(2)}
                </td>

                <td>
                    RM ${item.total_price.toFixed(2)}
                </td>

                <td>

                    <button
                        class="btn-remove"
                        onclick="removeCartItem(${index})"
                    >
                        Remove
                    </button>

                </td>

            </tr>

        `);
    });

}

// ==========================================
// REMOVE CART ITEM
// ==========================================

function removeCartItem(index)
{
    amendmentCart.splice(index,1);

    renderCart();

    updatePreviewTotals();
}

// ==========================================
// UPDATE TOTALS
// ==========================================

function updatePreviewTotals()
{
    let addonTotal = 0;

    amendmentCart.forEach(item => {

        addonTotal +=
        parseFloat(item.total_price);

    });

    $('#addonTotal').text(
        'RM ' +
        addonTotal.toFixed(2)
    );

    $('#amendedTotal').text(
        'RM ' +
        (
            originalGrandTotal +
            addonTotal
        ).toFixed(2)
    );

    renderServicePreview();
}

// ==========================================
// SERVICE PREVIEW
// ==========================================

function renderServicePreview()
{
    const container =
    $('#serviceList');

    container.empty();

    if(amendmentCart.length === 0)
    {
        container.html(
            '<p class="empty-text">No services added</p>'
        );

        return;
    }

    amendmentCart.forEach(item => {

        container.append(`

            <div class="service-item">

                <span>
                    ${item.service_name}
                    x${item.quantity}
                </span>

                <span>
                    RM ${item.total_price.toFixed(2)}
                </span>

            </div>
        `);
    });
}

// ==========================================
// SAVE AMENDMENTS
// ==========================================

$('#btnSaveAmendments').on('click',
    function()
    {
        if(!selectedInvoice)
        {
            alert(
                'Please select an invoice.'
            );
            return;
        }

        if(amendmentCart.length === 0)
        {
            alert(
                'No amendments to save.'
            );
            return;
        }

        $.ajax({

        url: '/edit-invoice/add-service',
        method: 'POST',

        data: {
            invoice_id: selectedInvoice.invoice_id,
            cart: amendmentCart
        },

        success: function(response)
        {
            console.log("SUCCESS:", response);

            if(response.success)
            {
                alert(response.message);

                amendmentCart = [];
                renderCart();
                updatePreviewTotals();

                loadExistingServices(selectedInvoice.invoice_id);
            }
            else
            {
                alert(response.message);
            }
        },

        error: function(xhr)
        {
            console.log("ERROR STATUS:", xhr.status);
            console.log("ERROR RESPONSE:", xhr.responseText);

            alert("Request failed. Check console (F12)");
        }
    });
});


// ==========================================
// LOAD EXISTING SERVICES
// ==========================================

function loadExistingServices(invoiceId)
{
    $.get(
        '/edit-invoice/services/' +
        invoiceId,

        function(response)
        {
            if(!response.success)
            {
                return;
            }

            let dbTotal = 0;
            let html = '';

            response.services.forEach(item => {

                html += `
                    <div class="service-item">

                        <span>
                            ${item.service_name}
                            x${item.quantity}
                        </span>

                        <span>
                            RM ${parseFloat(item.total_price).toFixed(2)}
                        </span>

                    </div>
                `;

                dbTotal +=
                parseFloat(item.total_price);

            });

            if(response.services.length === 0)
            {
                html =
                '<p class="empty-text">No services added</p>';
            }

            $('#serviceList').html(html);

            $('#addonTotal').text(
                'RM ' +
                dbTotal.toFixed(2)
            );

            $('#amendedTotal').text(
                'RM ' +
                (
                    originalGrandTotal +
                    dbTotal
                ).toFixed(2)
            );
        }
    );
}

$('#btnDownloadPdf').click(function () {

    const invoiceId =
        $('#invoiceSearch').val();

    if (!invoiceId) {

        alert(
            'Please select an invoice first.'
        );

        return;
    }

    window.open(
        '/edit-invoice/pdf/' +
        invoiceId,
        '_blank'
    );

});
$('#invoiceSearch').on('select2:select', function(e) {

    let invoiceId = e.params.data.id;

    $('#selectedInvoiceId').val(invoiceId);

});

$('#btnPreviewPdf').on('click', function()
{
    if(!selectedInvoice)
    {
        alert(
            'Please select an invoice first.'
        );
        return;
    }

    window.open(
        '/edit-invoice/pdf/' +
        selectedInvoice.invoice_id,
        '_blank'
    );
});

$('#btnEmailPdf').on('click', function()
{
    if(!selectedInvoice)
    {
        alert(
            'Please select an invoice first.'
        );
        return;
    }

    if(!confirm(
        'Send amended invoice to guest email?'
    ))
    {
        return;
    }

    $.ajax({

        url:
        '/edit-invoice/send-email/' +
        selectedInvoice.invoice_id,

        method:
        'POST',

        success:
        function(response)
        {
            alert(response.message);
        },

        error: function(xhr)
        {
            console.log("STATUS:", xhr.status);
            console.log("ERROR:", xhr.responseText);

            alert(
                'Failed to send email. Check Console.'
            );
        }

    });
});

$('#btnDownloadPdf').on('click', function()
{
    if(!selectedInvoice)
    {
        alert('Please select an invoice first.');
        return;
    }

    window.open(
        '/edit-invoice/download-pdf/' +
        selectedInvoice.invoice_id,
        '_blank'
    );
});