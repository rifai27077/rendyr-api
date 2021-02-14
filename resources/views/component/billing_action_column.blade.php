{{-- Show Only for Vendor --}}
@if ($role_id == 4)

    @if ($data->workstate_id == 13)
        <button class="btn btn-sm my-1 btn-teal btn-confirm-billing" data-id="{{ $data->id }}" data-package-id="{{ $data->subscription_package_id }}" data-outlet-id="{{ $data->outlet_id }}"><i class="fas fa-fw fa-check-double"></i></button>
    @endif

  {{-- Show for Outlet --}}
  @else

    @if ($data->workstate_id == 12)

      <button class="btn btn-cancel btn-sm btn-delete" data-id="{{ $data->id }}">Batal</button>
      <a href="post-payment-proof.php?id={{ $data->id }}" class="btn btn-sm my-1 btn-teal">Transfer</a>

    @endif

@endif

<a href="detail.php?id={{ $data->id }}"><button class="btn btn-sm my-1 btn-teal">Detail</button></a>
