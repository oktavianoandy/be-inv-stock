<?php

namespace App\Http\Requests\ProductMutation;

use App\Enum\JenisMutasi;
use App\Enum\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductMutationRequest extends FormRequest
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
            'tanggal' => ['required', 'date_format:Y-m-d H:i:s'],
            'jenis_mutasi' => [
                'required',
                Rule::in(array_column(JenisMutasi::cases(), 'value'))
            ],
            'jumlah' => ['required', 'integer', 'min:1'],
            'keterangan' => ['required', 'max:255'],
            'product_location_id' => [
                'required',
                Rule::exists('product_locations', 'id')
                    ->whereNull('deleted_at')
            ],
        ];
    }
}
