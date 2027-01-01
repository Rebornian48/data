<?php

namespace App\Http\Resources;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Application
 */
class ApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'type_label' => $this->type_label,
            'category' => $this->category,
            'name' => $this->name,
            'developer' => $this->developer,
            'url' => $this->url,
            'status' => $this->status,
            'status_label' => $this->status_label,
            'last_updated' => optional($this->last_updated)->format('Y-m-d'),
            'notes' => $this->notes,
            'position' => $this->position,
        ];
    }
}
