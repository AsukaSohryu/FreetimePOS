@extends('layout.dashboard')

@section('content')
<div class="container">
    <button id="addItemBtn" class="btn btn-primary">Add Item</button>

    <table id="itemTable" class="table table-striped table-warning mt-3">
        <thead>
            <tr>
                <th class="text-start ps-3">Item Name</th>
                <th width="150" class="text-center">Price</th>
                <th width="120" class="text-center">Quantity</th>
                <th width="150" class="text-center">Subtotal</th>
                <th width="50" class="text-center">Action</th>
            </tr>
        </thead>
        <tbody></tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="text-end mt-3"><strong>Grand Total:</strong></td>
                <td id="grandTotal">Rp 0</td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <button id="submitTransaction" class="btn btn-success mt-3">Submit Purchase</button>
</div>


<script>
let itemsFromDB = []; 
let addedItems = [];  

const formatIDR = (value) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR'
    }).format(value);
};

// Handle Add Item
$('#addItemBtn').click(function() {
    if (itemsFromDB.length === 0) {
        $.get('{{ route("pos.item.list") }}', function(data) {
            itemsFromDB = data;
            showItemPopup();
        });
    } else {
        showItemPopup();
    }
});

function showItemPopup() {
    let itemHTML = `
        <input type="text" id="itemSearch" class="form-control mb-3" placeholder="Search items...">

        <div id="itemGrid" class="d-flex flex-wrap gap-3 justify-content-start" style="max-height:400px; overflow-y:auto;">
            ${itemsFromDB.map(item => `
                <div class="item-card"
                    data-id="${item.ItemId}"
                    data-name="${item.ItemName}"
                    data-price="${item.ItemPrice}"
                    style="
                        width: 150px;
                        padding: 15px;
                        border: 1px solid #ccc;
                        border-radius: 10px;
                        cursor: pointer;
                        text-align: center;
                        background: #fff;
                        transition: 0.2s;
                    "
                    onmouseover="this.style.transform='scale(1.05)'; this.style.background='#f7f7f7';"
                    onmouseout="this.style.transform='scale(1)'; this.style.background='#fff';"
                >
                    <strong>${item.ItemName}</strong><br>
                    <small>${formatIDR(item.ItemPrice)}</small><br>
                    <small>Stock: ${item.ItemQuantity}</small>
                </div>
            `).join('')}
        </div>
    `;

    Swal.fire({
        title: 'Select an Item',
        html: itemHTML,
        showConfirmButton: false,
        width: 600,
    });

    // 🔹 SELECT ITEM (Click card)
    $(document).off('click', '.item-card').on('click', '.item-card', function () {
        const id = $(this).data('id');
        const name = $(this).data('name');
        const price = parseFloat($(this).data('price'));

        if (addedItems.includes(id)) {
            Swal.fire('Oops', 'This item is already added.', 'warning');
            return;
        }

        addedItems.push(id);
        addItemRow(id, name, price);
        Swal.close();
    });

    // 🔍 SEARCH FILTER
    $(document).off('input', '#itemSearch').on('input', '#itemSearch', function () {
        const keyword = $(this).val().toLowerCase();

        $('#itemGrid .item-card').each(function () {
            const name = $(this).data('name').toLowerCase();
            $(this).toggle(name.includes(keyword));
        });
    });
}


function addItemRow(id, name, price) {
    $('#itemTable tbody').append(`
        <tr data-id="${id}" data-price="${price}">
            <td class="text-start ps-3">${name}</td>
            <td class="text-center" style="vertical-align: middle;">${formatIDR(price)}</td>
            <td><input type="number" class="form-control qty" min="1" value="1"></td>
            <td class="subtotal text-center" style="vertical-align: middle;" data-subtotal="${price}">
                ${formatIDR(price)}
            </td>
            <td><button class="btn btn-danger btn-sm remove-item">Remove</button></td>
        </tr>
    `);
    updateTotal();
}

// When quantity changes
$(document).on('input', '.qty', function() {
    const row = $(this).closest('tr');
    const price = parseFloat(row.data('price')); // ✅ use data attribute, not formatted text
    const qty = parseInt($(this).val()) || 0;
    const subtotal = price * qty;

    row.find('.subtotal')
        .data('subtotal', subtotal)
        .text(formatIDR(subtotal));

    updateTotal();
});

// Remove item
$(document).on('click', '.remove-item', function() {
    const row = $(this).closest('tr');
    const id = row.data('id');
    addedItems = addedItems.filter(itemId => itemId !== id);
    row.remove();
    updateTotal();
});

// Update total
function updateTotal() {
    let total = 0;
    $('#itemTable tbody tr').each(function() {
        total += parseFloat($(this).find('.subtotal').data('subtotal')) || 0;
    });
    $('#grandTotal').text(formatIDR(total));
}

// Submit transaction
$('#submitTransaction').click(function() {
    let items = [];

    $('#itemTable tbody tr').each(function() {
        items.push({
            id: $(this).data('id'),
            quantity: $(this).find('.qty').val(),
            price: $(this).data('price'),
            subtotal: $(this).find('.subtotal').data('subtotal'),
        });
    });

    $.ajax({
        url: '{{ route("pos.trans.store") }}',
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            grandTotal: $('#grandTotal').text(),
            items: items
        },
        success: function(response) {
            Swal.fire({
                icon: 'success',
                title: 'Transaction Done!',
                text: response.message || 'Your Transaction has been saved!',
                timer: 1000,              // Automatically closes after 2 seconds
                showConfirmButton: false
            }).then(() => {
                location.reload();        // Reload *after* the alert closes
            });
        },
        error: function(xhr) {
            Swal.fire('Error', xhr.responseJSON?.message || 'Something went wrong', 'error');
        }
    });
});
</script>

@endsection