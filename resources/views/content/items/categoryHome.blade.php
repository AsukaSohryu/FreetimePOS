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
                <th scope="col">Category Id</th>
                <th scope="col">Category Name</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $c)
            <tr class="fw-bold text-center border-2 border-bottom border-dark py-auto">
                <td>{{ $c->CategoryId }}</td>
                <td>{{ $c->CategoryName }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="d-flex justify-content-between mb-4">
        <button class="btn btn-success" id="addCategory">
            <i class="fas fa-plus me-2"></i>Add Category
        </button>
    </div>
</div>

<script>
$('#addCategory').click(function() {
    Swal.fire({
        title: 'Enter Category Name',
        input: 'text',
        inputPlaceholder: 'Type your Category...',
        showCancelButton: true,
        confirmButtonText: 'Send',
        cancelButtonText: 'Cancel',
        preConfirm: (value) => {
            if (!value) {
                Swal.showValidationMessage('Please enter a name!');
            }
            return value;
        }
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "{{ route('category.new.post') }}",
                type: "POST",
                data: {
                    categoryName: result.value,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Saved!',
                        text: response.message || 'Your Category has been saved!',
                        timer: 1000,              // Automatically closes after 2 seconds
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();        // Reload *after* the alert closes
                    });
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
</script>
@endsection