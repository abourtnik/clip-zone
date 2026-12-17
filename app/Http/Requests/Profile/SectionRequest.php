<?php

namespace App\Http\Requests\Profile;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

abstract class SectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function userData(): array
    {
        return [];
    }

    public function excluded(): array
    {
        return [];
    }

    public function afterUpdate(User $user): void {}
}
