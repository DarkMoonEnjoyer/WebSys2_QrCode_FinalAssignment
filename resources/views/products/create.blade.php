@extends('layouts.app')
@section('content')
<form action="{{ route('products.store') }}" method="post">
    @csrf
    <div class="mb-3">
        <label for="studentId" class="form-label">Student ID</label>
        <input type="text" class="form-control" name="studentId">
    </div>
    <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" class="form-control" name="name">
    </div>
    <div class="mb-3">
        <label for="course" class="form-label">Course</label>
        <input type="text" class="form-control" name="course">
    </div>
    <div class="mb-3">
        <label for="yearLevel" class="form-label">Year Level</label>
        <input type="number" class="form-control" name="yearLevel">
    </div>
    <div class="mb-3">
        <button type="submit" class="btn btn-primary">Create Student Data</button>
    </div>
</form>

@endsection