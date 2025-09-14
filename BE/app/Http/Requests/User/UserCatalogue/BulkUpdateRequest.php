<?php

namespace App\Http\Requests\User\UserCatalogue;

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
            // 'data.*.id' => "required|{$pathRule}",
            'data.*.name' => "required|string|{$pathRule}",
            'data.*.publish' => "required|gte:1|lte:2|{$pathRule}|",
            'data.*.description' => 'string',
        ];

        foreach ($data as $key => $item) {
            $id = $item['id'] ?? null;
            $rules["data.$key.canonical"] = [
                $pathRule,
                'required',
                'string',
                Rule::unique('user_catalogues', 'canonical')->ignore($id),
            ];
        }
        return $rules;
        
    }

    public function prepareForValidation()
    {
        $method = $this->getMethod();
        $data = $this->input('data', []);
        $updatedData = [];

        foreach ($data as $key => $item) {
            if ($method === 'PATCH' && isset($item['name']) && (!isset($item['canonical']) || empty($item['canonical']))) {
                $item['canonical'] = Str::slug($item['name']);
            } elseif ($method === 'PUT' && isset($item['name'])) {
                $item['canonical'] = isset($item['canonical']) && !empty($item['canonical'])
                    ? $item['canonical']
                    : Str::slug($item['name']);
            }
            $updatedData[$key] = $item;
        }

        $this->merge([
            'data' => $updatedData
        ]);
    }
}
