<?php

namespace App\Http\Requests;

use App\Rules\ValidNik;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $patientId = $this->route('patient');

        return [
            'nik' => [
                'required',
                new ValidNik,
                Rule::unique('patients', 'nik')->ignore($patientId),
            ],
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'date_of_birth' => 'required|date|before_or_equal:today',
            'gender' => 'required|in:L,P',
            'phone_number' => 'required|string|max:20',
        ];
    }

    public function messages(): array
    {
        return [
            'nik.required' => 'NIK wajib diisi.',
            'nik.unique' => 'NIK sudah terdaftar.',
            'name.required' => 'Nama pasien wajib diisi.',
            'address.required' => 'Alamat wajib diisi.',
            'date_of_birth.required' => 'Tanggal lahir wajib diisi.',
            'date_of_birth.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'gender.required' => 'Jenis kelamin wajib dipilih.',
            'gender.in' => 'Jenis kelamin harus L atau P.',
            'phone_number.required' => 'Nomor telepon wajib diisi.',
        ];
    }
}