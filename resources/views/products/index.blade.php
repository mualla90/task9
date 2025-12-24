@extends('layouts.app')
@section('content')
<table class="table table-striped">
  <thead>
    <tr>
      <th scope="col">name</th>
      <th scope="col">price</th>
      <th scope="col">category</th>
      <th scope="col">description</th>


    </tr>
  </thead>
  <tbody>
    @foreach ( $products  as $product)
        <tr>

      <td>{{$product->name}}</td>
      <td>{{$product->price}}</td>
      <td>{{$product->category}}</td>
      <td>{{$product->description}}</td>
      <td>
        <a href="{{ route('products.edit',$product->id) }}">edit</a>
        <form method="post" action="{{ route('products.destroy',$product) }}">
            @csrf
            @method('DELETE')
            <button>delete</button>
        </form>
      </td>
    </tr>
      @endforeach

  </tbody>
</table>
<a href="{{ route('products.create') }}">create</a>
<x-alert type="primary">
    hello form compnent
</x-alert>

</body>
@endsection
