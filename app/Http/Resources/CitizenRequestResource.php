<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CitizenRequestResource extends JsonResource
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
            'title' => $this->title,
            'description' => $this->description,
            'visibility' => $this->visibility,
            'status' => $this->status,
            'status_label' => $this->status_label,
            'status_class' => $this->status_badge_class,
            'submitter_name' => $this->submitter_name,
            'submitter_email' => $this->submitter_email,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'images' => RequestImageResource::collection($this->whenLoaded('images')),
            'created_at' => $this->created_at,
            'created_at_human' => $this->created_at->diffForHumans(),
            'updated_at' => $this->updated_at,
        ];
    }
}
