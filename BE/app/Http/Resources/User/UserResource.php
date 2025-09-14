<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;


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
            'publish' => $this->publish,
            'email' => $this->email,
            'image' => asset("storage/{$this->image}"),
            'createdAt' => Carbon::createFromFormat('Y-m-d H:i:s', $this->created_at)->format('d/m/Y H:i'),
            'album' => (is_array($this->album) && count($this->album)) ? array_map(function($item){
                return [
                    'path' => $item['path'],
                    'fullPath' => asset("storage/{$item['path']}")
                ];
            }, $this->album) : [], 
            'permissions' => $this->whenLoaded('user_catalogues', function() {
                return $this->user_catalogues->flatMap(function ($userCatalogue) {
                    return $userCatalogue->permissions->pluck('name')->toArray();
                });
            }),
            'userCatalogues' => $this->whenLoaded('user_catalogues', function(){
                return $this->user_catalogues->pluck('id')->toArray();
            })
        ];
    }
}
