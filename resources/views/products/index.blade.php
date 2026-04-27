@extends('layouts.app')
@section('content')
@if(session('success'))
{{ session('success') }}
<br>
@endif
<a href="{{ route('products.create') }}" class="btn btn-primary">Create</a><hr>
<form action="{{ route('products.index') }}" method="GET">
    <div class="input-group">
        <input class="form-control col-1" type="text" name="search" value="{{ request('search') }}">
        <button type="submit" class="btn btn-primary col-1">Search</button>
    </div>
    
</form>
<table class="table">
  <thead>
    <tr>
        <th scope="col">Student Id</th>
        <th scope="col">Name</th>
        <th scope="col">Course</th>
        <th scope="col">Year Level</th>
        <th scope="col">Link</th>
        <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($products as $product)
    <tr>
        <th scope="row"><a href="{{ route('products.show', $product->id) }}">{{ $product->studentId }}</a></th>
        <td>{{ $product->name }}</td>
        <td>{{ $product->course }}</td>
        <td>{{ $product->yearLevel }}</td>
        <td>{{ $product->qr }}</td>
        <td>
            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-secondary">Edit</a><br>
            <form action="{{ route('products.destroy', $product->id) }}" method="post">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </td>
    </tr> 
    @endforeach
  </tbody>
</table>
@endsection