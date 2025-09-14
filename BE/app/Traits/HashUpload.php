<?php
namespace App\Traits;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

trait HashUpload {

    protected $existingImage = [];

    protected function removeImages(Request $request, ?int $id = null) : self{
        if($id) {
            $record = $this->show($id);
            $this->existingImage = $record->album;
            if($request->has('remove_images')){
                $removeImages = $request->input('remove_images', []);
                if(count($removeImages)){
                    if(!is_null($record) && isset($record->album) && count($record->album)){
                        $images = array_filter($record->album, function($item) use ($removeImages){
                            return !in_array($item['path'], $removeImages);
                        });
                        $this->existingImage = $images;
                    }
                }
            }
            Log::info('Existing Image: ', $this->existingImage);
        }
        return $this;
    }

    protected function moveImages(Request $request, string $folder = '', string $name = 'album') : self{
        if(!$request->has($name) || !is_array($request->{$name})){
            return $this;
        };
        $albumData = $request->input($name, []);
        $moveAlbum = [];
        foreach($albumData as $key => $val){
            if(isset($val['path']) && strpos($val['path'], 'temp/') !== false){
                $oldPath =  str_replace('storage/', '', $val['path']);
                $filename = basename($oldPath);
                $newPath = config('upload.image.base_path').'/'. Str::before($this->auth->user()->email, '@').'/'.$folder.'/'.$filename;
                if(Storage::disk('public')->exists($oldPath)){
                    if(Storage::disk('public')->move($oldPath, $newPath)){
                        $moveAlbum[] = [
                            'path' => $newPath
                        ];
                    }else if(Storage::disk('public')->copy($oldPath, $newPath)){
                        $moveAlbum[] = [
                            'path' => $newPath
                        ];
                    }
                } else {
                    $moveAlbum[] = $val;
                }
            }   
            $this->model->update([$name => $moveAlbum]);
        }
        return $this;
    }

    protected function uploadImage(Request $request, string $folder = '', string $name = 'image', string $pipeLine = 'default'): self
    {
        if ($request->has('image')) {
            $config = [
                'files' => $request->file('image'),
                'folder' => Str::before($this->auth->user()->email, '@').'/'.$folder,
                'pipeLine' => $pipeLine,
                'overrideOptions' => []
            ];
            $process = $this->imageSerive->upload(...$config);
            $this->modelData['image'] = $process['files']['path'];
        }

        return $this;
    }
}