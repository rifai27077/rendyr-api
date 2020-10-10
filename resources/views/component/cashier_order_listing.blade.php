<div>
  <div class="d-flex justify-content-between py-3">
    <div style="width: 40px;" id="quantity">1x</div>
    <div style="width: 190px;" id="name" class="mr-auto">{{ $data->name }}</div>
    <div id="salesPrice">Rp {{ number_format($data->sales_price) }}</div>
  </div>
</div>