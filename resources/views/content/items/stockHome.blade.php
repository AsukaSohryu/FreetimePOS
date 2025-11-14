@extends('layout.dashboard')

@section('content')
<div class="container">
    <!-- <div class="row mb-4">
        <div class="col-md-10">
            <div class="input-group">
                <input type="text" class="form-control rounded-1" id="searchAnimal" placeholder="Pencarian" onkeyup="searchAnimals()">
            </div>
        </div>
    </div> -->
    <table class="table table-striped table-bordered" id="animalTable">
        <thead class="thead">
            <tr class="fw-bold text-center border-2 border-bottom border-dark">
                <th scope="col">Item Id</th>
                <th scope="col">Item Name</th>
                <th scope="col">Price/Item</th>
                <th scope="col">Stocks Left</th>
                <th scope="col">User</th>
                <th scope="col"></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $i)
            <tr class="fw-bold text-center border-2 border-bottom border-dark py-auto">
                <td>{{ $i->ItemId }}</td>
                <td>{{ $i->ItemName }}</td>
                <td>{{ $i->ItemPrice }}</td>
                <td>{{ $i->ItemQuantity }}</td>
                <td>
                    @switch($i->UserId)
                        @case(1) Freetime @break
                        @case(2) Miru @break
                        @case(3) Thania @break
                        @case(4) Eggy @break
                        @default Unknown
                    @endswitch
                </td>
                <td>
                    <button class="btn btn-warning btn-sm editItem"
                        data-id="{{ $i->ItemId }}"
                        data-name="{{ $i->ItemName }}"
                        data-price="{{ $i->ItemPrice }}"
                        data-qty="{{ $i->ItemQuantity }}">
                        Edit
                    </button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="d-flex justify-content-between mb-4">
        <button class="btn btn-success" id="addItem">
            <i class="fas fa-plus me-2"></i>Add Item
        </button>
    </div>
</div>

<script>
$('#addItem').click(function() {

    // Load categories & users together
    $.when(
        $.get("{{ route('stocks.category.list') }}"),
        $.get("{{ route('stocks.user.list') }}")
    ).done(function(categoriesRes, usersRes) {

        let categories = categoriesRes[0];
        let users = usersRes[0];

        let catOptions = '<option value="" disabled selected>Select Item Category</option>';
        categories.forEach(cat => {
            catOptions += `<option value="${cat.CategoryId}">${cat.CategoryName}</option>`;
        });

        let userOptions = '<option value="" disabled selected>Select User</option>';
        users.forEach(u => {
            userOptions += `<option value="${u.UserId}">${u.UserName}</option>`;
        });

        Swal.fire({
            title: 'Enter Item Detail',
            html: `
                <input type="text" id="itemName" class="swal2-input" placeholder="Item Name">
                <select id="itemCategory" class="swal2-input">${catOptions}</select>
                <input type="number" id="itemPrice" min="0" class="swal2-input" placeholder="Item Price">
                <input type="number" id="itemQuantity" min="0" class="swal2-input" placeholder="Item Quantity">

                <label class="mt-2">Select User</label>
                <select id="itemUser" class="swal2-input">${userOptions}</select>
            `,
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Save',
            cancelButtonText: 'Cancel',
            preConfirm: () => {
                const itemName = $('#itemName').val();
                const itemCategory = $('#itemCategory').val();
                const itemPrice = $('#itemPrice').val();
                const itemQuantity = $('#itemQuantity').val();
                const itemUser = $('#itemUser').val();

                if (!itemName) return Swal.showValidationMessage('Please enter item name!');
                if (!itemCategory) return Swal.showValidationMessage('Please select category!');
                if (!itemPrice) return Swal.showValidationMessage('Please enter price!');
                if (!itemQuantity) return Swal.showValidationMessage('Please enter quantity!');
                if (!itemUser) return Swal.showValidationMessage('Please choose a user!');

                return { itemName, itemPrice, itemQuantity, itemCategory, itemUser };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('stock.new.post') }}",
                    type: "POST",
                    data: {
                        itemName: result.value.itemName,
                        itemPrice: result.value.itemPrice,
                        itemQuantity: result.value.itemQuantity,
                        itemCategory: result.value.itemCategory,
                        userId: result.value.itemUser,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Saved!',
                            text: response.message || 'Item has been saved!',
                            timer: 1000,
                            showConfirmButton: false
                        }).then(() => location.reload());
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: xhr.responseJSON?.message || 'Something went wrong!'
                        });
                    }
                });
            }
        });

    });
});

// EDIT ITEM
$(document).on('click', '.editItem', function() {

    const id = $(this).data('id');
    const name = $(this).data('name');
    const price = $(this).data('price');
    const qty = $(this).data('qty');

    Swal.fire({
        title: 'Edit Item',
        html: `
            <input type="text" id="editName" class="swal2-input" value="${name}">
            <input type="number" id="editPrice" min="0" class="swal2-input" value="${price}">
            <input type="number" id="editQty" min="0" class="swal2-input" value="${qty}">
        `,
        showCancelButton: true,
        confirmButtonText: 'Update',
        cancelButtonText: 'Cancel',
        preConfirm: () => {
            const newName = $('#editName').val();
            const newPrice = $('#editPrice').val();
            const newQty = $('#editQty').val();

            if (!newName) return Swal.showValidationMessage("Name is required");
            if (!newPrice) return Swal.showValidationMessage("Price is required");
            if (!newQty) return Swal.showValidationMessage("Quantity is required");

            return { id, newName, newPrice, newQty };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "{{ route('stock.update') }}",
                type: "POST",
                data: {
                    id: result.value.id,
                    name: result.value.newName,
                    price: result.value.newPrice,
                    quantity: result.value.newQty,
                    _token: "{{ csrf_token() }}"
                },
                success: function(res) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated!',
                        text: res.message,
                        timer: 1000,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                },
                error: function(xhr) {
                    Swal.fire('Error', xhr.responseJSON?.message || "Failed to update item", "error");
                }
            });
        }
    });
});

</script>
@endsection