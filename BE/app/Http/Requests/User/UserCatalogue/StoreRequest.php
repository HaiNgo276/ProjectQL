<?php

namespace App\Http\Requests\User\UserCatalogue;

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
        return [
            'name' => 'required|string',
            'canonical' => 'required|string|unique:user_catalogues',
            // 'publish' => 'required|gte:1|lte:2',
            'description' => 'string'
            
        ];
    }

    public function prepareForValidation(){
        $this->merge([
            'canonical' => ($this->canonical) ? $this->canonical : Str::slug($this->name)
        ]);
    }
}
