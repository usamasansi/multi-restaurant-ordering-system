<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource // extends JsonResource class
{
    public function toArray($request)
    {
        return [
            'id'      => $this->id,
            'user_id' => $this->user_id,
            'status'  => $this->status,
            'total'   => $this->total,
            'items'   => OrderItemResource::collection($this->whenLoaded('items')), // load related order items using OrderItemResource agr load nhi hian to null nhi blank array ayga
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
