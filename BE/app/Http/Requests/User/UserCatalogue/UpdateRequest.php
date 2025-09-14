<?php

namespace App\Http\Requests\User\UserCatalogue;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class UpdateRequest extends BaseRequest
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
        $method = $this->getMethod();
        $pathRule = $method === 'PATCH' ? 'sometimes' : '';
        return [
            'name' => "required|string|{$pathRule}",
            'canonical' => [
                $pathRule,
                'required',
                'string',
                Rule::unique('user_catalogues')->ignore($this->route('user_catalogue'))
            ],
            // 'publish' => "required|gte:1|lte:2|{$pathRule}",
            'description' => 'string'
        ];
    }

    public function prepareForValidation()
    {
        if($this->name){
            $this->merge([
            'canonical' => ($this->canonical) ? $this->canonical : Str::slug($this->name)
            ]);
        }
    }
}
 