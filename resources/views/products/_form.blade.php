@if ($errors->any())
  <div class="alert error">
    Please fix the errors below.
  </div>
@endif

<label for="ProductType">Product type (max 3, letters and digits)</label>
<input type="text" id="ProductType" name="ProductType" maxlength="3" value="{{ old('ProductType', $product->ProductType ?? '') }}">
@error('ProductType')
  <div class="field-error">{{ $message }}</div>
@enderror

<label for="ProductCode">Product code (max 6, letters and digits)</label>
<input type="text" id="ProductCode" name="ProductCode" maxlength="6" value="{{ old('ProductCode', $product->ProductCode ?? '') }}">
@error('ProductCode')
  <div class="field-error">{{ $message }}</div>
@enderror

<label for="ProductName">Product name</label>
<input type="text" id="ProductName" name="ProductName" maxlength="50" value="{{ old('ProductName', $product->ProductName ?? '') }}">
@error('ProductName')
  <div class="field-error">{{ $message }}</div>
@enderror

<label for="Quantity">Quantity</label>
<input type="text" id="Quantity" name="Quantity" value="{{ old('Quantity', isset($product) ? $product->Quantity + 0 : '') }}">
@error('Quantity')
  <div class="field-error">{{ $message }}</div>
@enderror

<label for="Note">Note</label>
<input type="text" id="Note" name="Note" maxlength="60" value="{{ old('Note', $product->Note ?? '') }}">
@error('Note')
  <div class="field-error">{{ $message }}</div>
@enderror
