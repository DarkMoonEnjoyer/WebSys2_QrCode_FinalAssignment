@extends('layouts.app')
@section('content')
<form action="{{ route('products.update', $product->id) }}" method="post">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="studentId" class="form-label">Student ID</label>
        <input type="text" class="form-control disable" name="studentId" value="{{ $product->studentId }}" disabled>
    </div>
    <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" class="form-control" name="name" value="{{ $product->name }}">
    </div>
    <div class="mb-3">
        <label for="course" class="form-label">Course</label>
        <input type="text" class="form-control" name="course" value="{{ $product->course }}">
    </div>
    <div class="mb-3">
        <label for="yearLevel" class="form-label">Year Level</label>
        <input type="number" class="form-control" name="yearLevel" value="{{ $product->yearLevel }}">
    </div>
    <div class="mb-3">
        <button type="submit" class="btn btn-primary">Update Student Data</button>
    </div>
</form>

@endsection