<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ActivateRequest extends FormRequest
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
            'member_code' => ['required', 'string', 'max:50'],
            'activation_code' => ['required', 'string', 'size:8'],
            'pin' => ['required', 'digits:6', 'confirmed'],
            'pin_confirmation' => ['required', 'digits:6'],
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'member_code.required' => 'Kode member wajib diisi.',
            'activation_code.required' => 'Kode aktivasi wajib diisi.',
            'activation_code.size' => 'Kode aktivasi harus berupa 8 karakter.',
            'pin.required' => 'PIN baru wajib diisi.',
            'pin.digits' => 'PIN harus berupa 6 digit angka.',
            'pin.confirmed' => 'Konfirmasi PIN tidak cocok.',
            'pin_confirmation.required' => 'Konfirmasi PIN wajib diisi.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $pin = $this->input('pin');

            if (!$pin || strlen($pin) !== 6) {
                return;
            }

            // Tolak jika semua digit berulang (contoh: 000000, 111111)
            if (preg_match('/^(\d)\1{5}$/', $pin)) {
                $validator->errors()->add('pin', 'PIN terlalu lemah. Jangan gunakan angka berulang.');
                return;
            }

            // Tolak urutan angka naik atau turun (contoh: 012345, 123456, 654321)
            $sequentialAsc = '0123456789';
            $sequentialDesc = '9876543210';
            if (str_contains($sequentialAsc, $pin) || str_contains($sequentialDesc, $pin)) {
                $validator->errors()->add('pin', 'PIN terlalu lemah. Jangan gunakan angka berurutan.');
            }
        });
    }
}
