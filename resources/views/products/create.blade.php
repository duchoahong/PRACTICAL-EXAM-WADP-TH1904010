@extends('layout')

@section('title', 'Add product')

@section('content')
<h1>Add new product</h1>

<form method="POST" action="{{ route('products.store') }}">
  @csrf
  @include('products._form')
  <p>
    <button type="submit" class="btn">Add</button>
    <a class="btn gray" href="{{ route('products.index') }}">Cancel</a>
  </p>
</form>
@endsection
