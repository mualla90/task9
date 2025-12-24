@extends('layouts.app')
@section('content')
<form method="POST" action="{{ route('products.store') }}">
    @csrf
    <div class="row g-3">
  <div class="col">
    <input type="text" name="name" class="form-control" placeholder="Name" aria-label="Name">
  </div>
  <div class="col">
    <input type="number" name="price" class="form-control" placeholder="Price" aria-label="Price">
  </div>
  <select name="category">
    <option value="Clothes">Clothes</option>
    <option value="Electronics">Electronics</option>
</select>

  <div class="col">
    <input type="text" name="description" class="form-control" placeholder="Description" aria-label="Description">
  </div>
</div>
    <button type="submit">submit</button>
</form>
<x-alert type="danger">
    hello from create
</x-alert>
@endsection

