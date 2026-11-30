<?php

namespace App\Http\Resources;

use App\Http\Resources\User\UserListResource;
use App\Models\Interaction;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Interaction
 */
class InteractionsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'user' => UserListResource::make($this->user),
            'perform_at' => $this->perform_at,
        ];
    }
}
