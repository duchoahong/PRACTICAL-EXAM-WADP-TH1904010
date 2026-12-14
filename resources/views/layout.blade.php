<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Products') - Product Management</title>
<style>
  body { font-family: Arial, sans-serif; background: #f4f5f7; margin: 0; }
  nav { background: #212529; padding: 12px 24px; }
  nav a { color: #fff; text-decoration: none; margin-right: 20px; }
  .wrap { max-width: 860px; margin: 24px auto; background: #fff; padding: 24px; border: 1px solid #ddd; border-radius: 6px; }
  h1 { margin-top: 0; font-size: 24px; }
  table { width: 100%; border-collapse: collapse; margin-top: 16px; }
  th, td { border: 1px solid #ddd; padding: 8px 10px; text-align: left; }
  th { background: #eee; }
  td.num, th.num { text-align: right; }
  label { display: block; margin: 12px 0 4px; font-weight: bold; }
  input[type=text] { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #bbb; border-radius: 4px; }
  .btn { display: inline-block; padding: 7px 14px; border: 0; border-radius: 4px; background: #0d6efd; color: #fff; text-decoration: none; cursor: pointer; font-size: 14px; }
  .btn.gray { background: #6c757d; }
  .btn.small { padding: 4px 10px; font-size: 13px; }
  .alert { padding: 10px 14px; border-radius: 4px; margin: 12px 0; }
  .alert.ok { background: #d1e7dd; color: #0f5132; }
  .alert.error { background: #f8d7da; color: #842029; }
  .field-error { color: #b02a37; font-size: 13px; margin-top: 4px; }
</style>
</head>
<body>
<nav>
  <a href="{{ route('products.index') }}">Products</a>
  <a href="{{ route('products.create') }}">Add new</a>
  <a href="{{ route('products.report') }}">Report</a>
</nav>
<div class="wrap">
  @if (session('success'))
    <div class="alert ok">{{ session('success') }}</div>
  @endif
  @yield('content')
</div>
</body>
</html>
