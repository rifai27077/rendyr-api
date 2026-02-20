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
            'variant_name' => $this->productVariance->name ?? '',
            'additional_price'    => $this->additional_price,
            'variant_category_id' => $this->productVariance->variant_category_id ?? null,
            'variant_category_name' => $this->productVariance->variantCategory->name ?? '',
            'product_variance'    => new ProductVarianceResource($this->productVariance)
        ];
    }
}
