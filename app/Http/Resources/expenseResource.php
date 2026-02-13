<?php

namespace App\Http\Resources;

use App\Models\expenseType;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class expenseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "user_id" => $this->user_id,
            "expense_id" => $this->id,
            "amount" => $this->amount,
            "description" => $this->description,
            "expense_type" => $this->expense_type_id
        ];
    }
}
