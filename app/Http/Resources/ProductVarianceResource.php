<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductVarianceResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'                  => $this->id,
            'outlet_id'           => $this->outlet_id,
            'name'                => $this->name,
            'description'          => $this->description,
            'variant_category_id' => $this->variant_category_id,
            'variant_category_name' => optional($this->variantCategory)->name,
            'created_at'          => $this->created_at,
            'updated_at'          => $this->updated_at,
        ];
    }
}
