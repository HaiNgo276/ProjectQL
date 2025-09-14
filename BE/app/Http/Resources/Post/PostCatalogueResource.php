<?php

namespace App\Http\Resources\Post;

use App\Http\Resources\User\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;


class PostCatalogueResource extends JsonResource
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
            'canonical'=> $this->canonical,
            'description' => $this->description,
            'content' => $this->content,
            'metaTitle' => $this->metaTitle,
            'metaKeyword' => $this->metaKeyword,
            'schema' => $this->schema,
            'iframe' => $this->iframe,
            'parentId' => $this->parent_id,
            'lft' => $this->lft,
            'rgt' => $this->rgt,
            'level' => $this->level,
            'image' => $this->image,
            'icon' => $this->icon,
            'album' => (is_array($this->album) && count($this->album)) ? array_map(function ($item) {
                return [
                    'path' => $item['path'],
                    'fullPath' => asset("storage/{$item['path']}")
                ];
            }, $this->album) : [],
            'extraAlbum' => (is_array($this->album) && count($this->album)) ? array_map(function ($item) {
                return [
                    'path' => $item['path'],
                    'fullPath' => asset("storage/{$item['path']}")
                ];
            }, $this->album) : [],
            'publish' => $this->publish,
            'creator' => new UserResource($this->whenLoaded('users')),
            'order' => $this->order,
            'createdAt' => Carbon::createFromFormat('Y-m-d H:i:s', $this->created_at)->format('d/m/Y H:i'),
            'updatedAt' => Carbon::createFromFormat('Y-m-d H:i:s', $this->created_at)->format('d/m/Y H:i'),
        ];
    }
}
