@extends('layouts.master')

@section('title', 'Add Item')

@section('content')
<div class="container my-5">
    <h1>Add Item</h1>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="p-3" method="POST" action="/items/create">
        @csrf
        <div class="mb-3">
            <label for="input-name" class="form-label">Name</label>
            <input type="text" class="form-control" id="input-name" name="name" value="{{ old('name') }}">
    </div>
        <div class="mb-3">
            <label for="input-description" class="form-label">Description</label>
            <textarea class="form-control" id="input-description" name="description">{{ old('description') }}</textarea>
    </div>
        <div class="mb-3">
            <label for="input-stock" class="form-label">Stock</label>
            <input type="number" class="form-control" id="input-stock" name="stock" value="{{ old('stock') }}">
    </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
@endsection