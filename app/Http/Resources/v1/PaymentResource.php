<?php

namespace App\Http\Resources\v1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "receipt_number" => $this->reference,
            "pid" => $this->pid,
            "name" => $this->name,
            "amount" => $this->amount,
            "currency" => $this->currency->code,
            "method" => $this->method,
            "description" => $this->description,
            "paid_at" => $this->paid_at,
            "updated_at" => $this->updated_at,
            "created_at" => $this->created_at
         ];
    }
}
