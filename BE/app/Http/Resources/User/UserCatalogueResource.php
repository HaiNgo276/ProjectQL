<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;


class UserCatalogueResource extends JsonResource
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
            'publish' => $this->publish,
            'description' => $this->description,
            'canonical' => $this->canonical,
            'usersCount' => $this->users_count,
            'createdAt' => Carbon::createFromFormat('Y-m-d H:i:s', $this->created_at)->format('d/m/Y H:i'),
            'users' => UserResource::collection($this->users),
            'permissions' => $this->whenLoaded('permissions', function(){
                return $this->permissions->pluck('id')->toArray();
            })
        ];
    }
}
