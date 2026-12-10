@extends('layouts.master')

@section('title', 'Inventory List')

@section('content')
<div class="container my-5">
    <h1>Inventory List</h1> 
    <a href="/items/create">
        <button class="btn btn-primary">
            Add Item
        </button>
    </a>

    <div class="mt-3">
        @foreach ($itemsList as $item)
            <div class="card mt-3" style="width: 18rem;">
                <div class="card-body">
                    <h5 class="card-title">{{ $item->name }}</h5>
                    <p class="card-text">{{ $item->description }}</p>
                    <p class="card-text">Stock: {{ $item->stock }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
