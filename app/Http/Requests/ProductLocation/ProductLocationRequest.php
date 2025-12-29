<?php

namespace App\Http\Requests\ProductLocation;

use App\Enum\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductLocationRequest extends FormRequest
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
        $productIdRule = [
            'required',
            'integer',
            'min:1',
            Rule::unique('product_locations')->where(function ($query) {
                return $query
                    ->where('location_id', $this->location_id)
                    ->whereNull('deleted_at');
            }),
            Rule::exists('products', 'id')
                ->where('status', Status::ACTIVE->value)
                ->whereNull('deleted_at')
        ];

        $locationIdRule = [
            'required',
            'integer',
            'min:1',
            Rule::unique('product_locations')->where(function ($query) {
                return $query
                    ->where('product_id', $this->productId)
                    ->whereNull('deleted_at');
            }),
            Rule::exists('locations', 'id')
                ->where('status', Status::ACTIVE->value)
                ->whereNull('deleted_at'),
        ];

        return [
            'product_id' => $productIdRule,
            'location_id' => $locationIdRule,
            'stok' => ['required', 'integer', 'min:1'],
        ];
    }
}
