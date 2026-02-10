<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use App\Models\Kelas;

class UniqueWaliKelas implements ValidationRule
{
    private $ignoreId;

    public function __construct($ignoreId = null)
    {
        $this->ignoreId = $ignoreId;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (empty($value)) {
            return;
        }

        $query = Kelas::where('guru_id', $value)
            ->where('status', 'aktif');

        if ($this->ignoreId) {
            $query->where('id', '!=', $this->ignoreId);
        }

        $existingKelas = $query->first();

        if ($existingKelas) {
            $fail('Guru sudah menjadi wali kelas ' . $existingKelas->nama_kelas . '. Satu guru hanya bisa menjadi wali kelas di satu kelas.');
        }
    }

    public function message(): string
    {
        return 'Guru sudah menjadi wali kelas lain.';
    }
}
