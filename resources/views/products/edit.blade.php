@extends('layouts.app')
@section('content')
<form method="POST" action="{{ route('products.update',$product) }}">
    @csrf
    @method('PUT')
    <div class="row g-3">
  <div class="col">
    <input type="text" name="name" class="form-control" placeholder="Name" aria-label="Name" value="{{ old('name',$product->name) }}">
  </div>
  <div class="col">
    <input type="number" name="price" class="form-control" placeholder="Price" aria-label="Price" value="{{ old('price',$product->price) }}">
  </div>
  <div class="col">
    <input type="string" name="category" class="form-control" placeholder="Category" aria-label="Category" value="{{ old('category',$product->category) }}">
  </div>
  <div class="col">
    <input type="text" name="description" class="form-control" placeholder="Description" aria-label="Description" value="{{ old('description',$product->description) }} ">
  </div>
</div>
    <button type="submit">submit</button>
</form>

@endsection

