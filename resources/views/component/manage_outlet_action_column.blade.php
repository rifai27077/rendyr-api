<!-- <button class="btn my-1 btn-sm btn-purple btn-remind-outlet" data-id="{{ $data->id }}"><i class="fas fa-fw fa-paper-plane"></i></button> -->
<!-- <button class="btn my-1 btn-sm btn-cancel btn-suspend-outlet" data-id="{{ $data->id }}"><i class="fas fa-fw fa-ban"></i></button> -->
<a href="detail.php?id={{ $data->id }}" class="btn my-1 btn-sm btn-purple"><i class="fas fa-fw fa-eye"></i></a>
<a href="../interaction/create.php?outlet_id={{ $data->id }}" class="btn my-1 btn-sm btn-purple shadow-sm btn-action"><i class="fas fa-fw fa-headset"></i></a>
<button class="btn my-1 btn-sm btn-purple btn-bonus-package" data-id="{{ $data->id }}" data-name="{{$data->name}}" data-company="{{$data->company_id}}" data-toggle="modal" data-target="#modalGiveBonus"><i class="fas fa-fw fa-gift"></i></button>
<button class="btn my-1 btn-sm btn-purple btn-interaction-status" data-id="{{ $data->id }}" data-interaction="{{ $data->interaction_status }}" data-toggle="modal" data-target="#modalInteractionStatus"><i class="fas fa-fw fa-hand-holding-heart"></i></button>
<button class="btn my-1 btn-sm btn-purple btn-send-wa" data-id="{{ $data->id }}"><i class="fas fa-fw fa-paper-plane"></i></button>
<button class="btn my-1 btn-sm btn-cancel shadow-sm btn-reset" data-id="{{ $data->id }}"><i class="fas fa-fw fa-recycle"></i></button>