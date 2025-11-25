<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    public function toArray($request) // convert order item to array format
    {
        return [
            'id'       => $this->id,
            'menu_id'  => $this->menu_id,
            'quantity' => $this->quantity,
            'price'    => $this->price,
            'menu'     => $this->whenLoaded('menu', function () { // load related menu details if loaded otherwise null or yay tab hi hog jab order item k sath menu load ho
                return [
                    'id'    => $this->menu->id,
                    'name'  => $this->menu->name ?? null, // null if menu not loaded ?? null agr menu delete ho gya to crash na ho jaye
                    'price' => $this->menu->price ?? null,
                ];
            }),
        ];
    }
}
