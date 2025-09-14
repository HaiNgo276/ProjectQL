<?php

namespace App\Http\Requests\Attribute\AttributeCatalogue;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class BulkUpdateRequest extends BaseRequest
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
        $data = $this->input('data', []);

        $rules = [
            'data' => 'required|array',
            'data.*.name' => "required|string|{$pathRule}",
            'data.*.publish' => "required|gte:1|lte:2|{$pathRule}|"
        ];
        return $rules;
        
    }

    public function prepareForValidation()
    {
        $method = $this->getMethod();
        $data = $this->input('data', []);
        $updatedData = [];

        foreach ($data as $key => $item) {
            $item['created_at'] = now();
            $item['updated_at'] = now();
            $updatedData[$key] = $item;
        }

        $this->merge([
            'data' => $updatedData
        ]);
    }
}
