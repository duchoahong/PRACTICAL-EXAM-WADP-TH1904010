@extends('layout')

@section('title', 'Report')

@section('content')
<h1>Total quantity by product type</h1>

<table>
  <thead>
    <tr>
      <th>Product Type</th>
      <th class="num">Quantity</th>
      <th>Note</th>
    </tr>
  </thead>
  <tbody>
    @forelse ($rows as $r)
      <tr>
        <td>{{ $r->ProductType }}</td>
        <td class="num">{{ $r->TotalQuantity + 0 }}</td>
        <td></td>
      </tr>
    @empty
      <tr><td colspan="3">No data.</td></tr>
    @endforelse
  </tbody>
</table>
@endsection
