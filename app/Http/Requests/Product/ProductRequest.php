<?php

namespace App\Http\Requests\Product;

use App\Enum\Status;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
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
        $namaProdukRule = [
            'required',
            'max:100',
            Rule::unique('products')->whereNull('deleted_at')
        ];

        $kodeProdukRule = [
            'required',
            'max:15',
            Rule::unique('products')->whereNull('deleted_at')
        ];

        $productId = $this->route('id');
        if ($productId) {
            $productExists = Product::select(['id', 'kode_produk'])->where('id', $productId)->first();
            if (!$productExists) {
                return [];
            }

            $namaProdukRule = [
                'required',
                'max:100',
                Rule::unique('products')
                    ->ignore($productId)
                    ->whereNull('deleted_at')
            ];

            $kodeProdukRule = [
                'required',
                'max:15',
                Rule::unique('products')
                    ->ignore($productId)
                    ->whereNull('deleted_at')
            ];
        }

        return [
            'nama_produk' => $namaProdukRule,
            'kode_produk' => $kodeProdukRule,
            'kategori' => [
                'required',
                Rule::exists('categories', 'kode_kategori')
            ],
            'deskripsi' => ['required', 'max:255'],
            'satuan' => ['required', 'max:30'],
            'status' => [
                'required',
                'max:10',
                Rule::in(array_column(Status::cases(), 'value'))
            ],
        ];
    }
}
