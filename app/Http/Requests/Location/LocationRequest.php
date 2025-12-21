<?php

namespace App\Http\Requests\Location;

use App\Enum\Status;
use App\Models\Location;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LocationRequest extends FormRequest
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
        $namaLokasiRule = [
            'required',
            'max:100',
            Rule::unique('locations')
                ->whereNull('deleted_at')
        ];

        $kodeLokasiRule = [
            'required',
            'max:15',
            Rule::unique('locations')
                ->whereNull('deleted_at')
        ];

        $locationId = $this->route('id');
        if ($locationId) {
            $locationExists = Location::select(['id', 'kode_lokasi'])->where('id', $locationId)->first();
            if (!$locationExists) {
                return [];
            }

            $namaLokasiRule = [
                'required',
                'max:100',
                Rule::unique('locations')
                    ->ignore($locationId)
                    ->whereNull('deleted_at')
            ];

            $kodeLokasiRule = [
                'required',
                'max:15',
                Rule::unique('locations')
                    ->ignore($locationId)
                    ->whereNull('deleted_at')
            ];
        }

        return [
            'nama_lokasi' => $namaLokasiRule,
            'kode_lokasi' => $kodeLokasiRule,
            'keterangan' => ['required', 'max:255'],
            'alamat' => ['required', 'max:255'],
            'status' => [
                'required',
                'max:10',
                Rule::in(array_column(Status::cases(), 'value'))
            ],
        ];
    }
}
