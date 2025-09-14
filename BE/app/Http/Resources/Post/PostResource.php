<?php

namespace App\Http\Resources\Post;

use App\Models\PostCatalogue;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;


class PostResource extends JsonResource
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
            'canonical' => $this->canonical,
            'postCatalogueId' => $this->post_catalogue_id,
            'postCatalogue' => $this->whenLoaded('post_catalogues', function(){
                return new PostCatalogueResource($this->post_catalogues->where('id', $this->post_catalogue_id)->first());
            }),
            'publish' => $this->publish,
            'description' => $this->description,
            'metaTitle' => $this->meta_title,
            'metaKeyword' => $this->meta_keyword,
            'metaDescription' => $this->meta_description,
            'image' => asset("storage/{$this->image}"),
            'album' => (is_array($this->album) && count($this->album)) ? array_map(function($item){
                return [
                    'path' => $item['path'],
                    'fullPath' => asset("storage/{$item['path']}")
                ];
            }, $this->album) : [],
            'creator' => $this->whenLoaded('users', function(){
                return $this->users->name;
            }),
            'postCatalogues' => $this->whenLoaded('post_catalogues', function () {
                return $this->post_catalogues->pluck('id')->toArray();
            }),
            'createdAt' => Carbon::createFromFormat('Y-m-d H:i:s', $this->created_at)->format('d/m/Y H:i'),
        ];
    }
}
