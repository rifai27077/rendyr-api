<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductXProductVarianceResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'                  => $this->id,
            'outlet_id'           => $this->outlet_id,
            'product_id'          => $this->product_id,
            'product_variance_id' => $this->product_variance_id,
            'additional_price'    => $this->additional_price,
            // Gunakan 'new' karena ini satu objek, bukan collection
            'product_variance'    => new ProductVarianceResource($this->productVariance)
        ];
    }
}
