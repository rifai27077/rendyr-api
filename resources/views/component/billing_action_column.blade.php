<a href="detail.php?id={{ $data->id }}"><button class="btn btn-sm my-1 btn-secondary"><i class="fas fa-fw fa-eye"></i></button></a>

{{-- Show Only for Vendor --}}
@if ($role_id == 4)

  <button class="btn btn-sm my-1 btn-teal btn-confirm-billing" data-id="{{ $data->id }}" data-package-id="{{ $data->subscription_package_id }}" data-outlet-id="{{ $data->outlet_id }}"><i class="fas fa-fw fa-check-double"></i></button>

  {{-- Show for Outlet --}}
  @else

    @if ($data->workstate_id == 12)

      <a href="post-payment-proof.php?id={{ $data->id }}" class="btn btn-sm my-1 btn-teal"><i class="fas fa-fw fa-file-upload"></i></a>
      
    @endif

@endif