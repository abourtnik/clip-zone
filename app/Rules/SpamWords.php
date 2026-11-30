<?php

namespace App\Rules;

use App\Services\SpamService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class SpamWords implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $spamService = new SpamService;

        if ($spamService->checkIfSpam($value)) {
            $fail(__('Spam detected'));
        }
    }
}
