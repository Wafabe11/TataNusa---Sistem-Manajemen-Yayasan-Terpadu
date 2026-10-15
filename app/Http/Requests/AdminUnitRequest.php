<?php

namespace App\Http\Requests;

use App\Models\User;
use App\Rules\UsernamePolicy;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminUnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isSuperAdmin() ?? false;
    }

    public function rules(): array
    {
        $admin = $this->route('admin');

        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required', 'string', 'max:100',
                new UsernamePolicy,
                Rule::unique('users', 'username')->ignore($admin),
            ],
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($admin),
            ],
            'unit_id' => [
                'required',
                // Hanya unit aktif (F2.4), kecuali unit yang sudah dipakai akun ini
                Rule::exists('unit_pendidikan', 'id')->where(
                    fn ($query) => $query->where(
                        fn ($q) => $q->where('is_active', true)->orWhere('id', $admin?->unit_id)
                    )
                ),
                // Satu Admin Unit aktif per unit
                function (string $attribute, mixed $value, Closure $fail) use ($admin) {
                    // Akun nonaktif dicek saat diaktifkan kembali, bukan saat diedit
                    if ($admin && ! $admin->is_active) {
                        return;
                    }

                    $sudahAda = User::where('role', User::ROLE_ADMIN_UNIT)
                        ->where('is_active', true)
                        ->where('unit_id', $value)
                        ->when($admin, fn ($q) => $q->where('id', '!=', $admin->id))
                        ->exists();

                    if ($sudahAda) {
                        $fail('Unit ini sudah memiliki Admin Unit aktif. Nonaktifkan admin tersebut dulu, atau pilih unit lain.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username ini sudah dipakai akun lain.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah dipakai akun lain.',
            'unit_id.required' => 'Unit wajib dipilih.',
            'unit_id.exists' => 'Unit tidak valid atau sudah nonaktif.',
        ];
    }
}