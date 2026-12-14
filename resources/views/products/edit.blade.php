@extends('layout')

@section('title', 'Edit product')

@section('content')
<h1>Edit product #{{ $product->Id }}</h1>

<form method="POST" action="{{ route('products.update', $product->Id) }}">
  @csrf
  @method('PUT')
  @include('products._form')
  <p>
    <button type="submit" class="btn">Save</button>
    <a class="btn gray" href="{{ route('products.index') }}">Cancel</a>
  </p>
</form>
@endsection
