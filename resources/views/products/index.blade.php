@extends('layout')

@section('title', 'Products')

@section('content')
<h1>Product list</h1>
<a class="btn" href="{{ route('products.create') }}">Add new product</a>
<a class="btn gray" href="{{ route('products.report') }}">View report</a>

<table>
  <thead>
    <tr>
      <th>Id</th>
      <th>Product type</th>
      <th>Product code</th>
      <th>Product name</th>
      <th class="num">Quantity</th>
      <th>Note</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
    @forelse ($products as $p)
      <tr>
        <td>{{ $p->Id }}</td>
        <td>{{ $p->ProductType }}</td>
        <td>{{ $p->ProductCode }}</td>
        <td>{{ $p->ProductName }}</td>
        <td class="num">{{ $p->Quantity + 0 }}</td>
        <td>{{ $p->Note }}</td>
        <td><a class="btn small gray" href="{{ route('products.edit', $p->Id) }}">Edit</a></td>
      </tr>
    @empty
      <tr><td colspan="7">No products found.</td></tr>
    @endforelse
  </tbody>
</table>
@endsection
