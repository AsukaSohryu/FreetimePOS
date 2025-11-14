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
                <th scope="col">UserID</th>
                <th scope="col">UserName</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($user as $u)
            <tr class="fw-bold text-center border-2 border-bottom border-dark py-auto">
                <td>{{ $u->UserId }}</td>
                <td>{{ $u->UserName }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection