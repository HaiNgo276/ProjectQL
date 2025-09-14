<?php

namespace App\Http\Requests\User\User;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StoreRequest extends BaseRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $config = config('upload');
        $mimes = implode(',', $config['image']['allowed_mime_types']);
        $size = $config['image']['max_size'];
        
        return [
            'name' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|min:6',
            // 'publish' => 'required|gte:1|lte:2',
            // 'age' => 'required',
            // 'image' => "required|mimes:{$mimes}|max:{$size}"
        ];
    }

    public function prepareForValidation(){
        
    }
}
