<?php

namespace App\Http\Requests\Attribute\AttributeCatalogue;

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
            'publish' => "required|gte:1|lte:2|{$pathRule}"
        ];
    }

    public function prepareForValidation()
    {
        
    }
}
 