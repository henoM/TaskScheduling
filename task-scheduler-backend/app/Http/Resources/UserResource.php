<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'is_available' => $this->is_available,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'assigned_tasks_count' => $this->when($this->assignedTasks, function () {
                return $this->assignedTasks->count();
            }),
            'created_tasks_count' => $this->when($this->createdTasks, function () {
                return $this->createdTasks->count();
            }),
        ];
    }
}
