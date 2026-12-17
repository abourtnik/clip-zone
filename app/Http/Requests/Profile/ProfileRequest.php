<?php

namespace App\Http\Requests\Profile;

use App\Enums\ImageType;
use App\Events\Account\EmailUpdated;
use App\Helpers\File;
use App\Models\User;
use App\Rules\MimetypeEnum;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Propaganistas\LaravelPhone\Rules\Phone;
use Symfony\Component\Intl\Countries;

class ProfileRequest extends SectionRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation(): void
    {
        if ($this->string('phone')->isNotEmpty()) {
            $this->merge([
                'phone' => $this->string('prefix').$this->string('phone'),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'username' => [
                'required',
                'min:'.config('validation.user.username.min'),
                'max:'.config('validation.user.username.max'),
                Rule::unique('users', 'username')->ignore(Auth::user()),
            ],
            'slug' => [
                'required',
                'regex:/^[a-zA-Z0-9._-]+$/',
                'min:'.config('validation.user.slug.min'),
                'max:'.config('validation.user.slug.max'),
                Rule::unique('users', 'slug')->ignore(Auth::user()),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore(Auth::user()),
            ],
            'country' => [
                'sometimes',
                'nullable',
                Rule::in(Countries::getCountryCodes()),
            ],
            'avatar' => [
                'sometimes',
                'nullable',
                'file',
                new MimetypeEnum(ImageType::class),
                'max:2048', // 2mo
                Rule::dimensions()->minWidth(98)->minHeight(98),
            ],
            'phone' => [
                'sometimes',
                Rule::requiredIf(!is_null($this->user()->getPhone())),
                'nullable',
                'string',
                (new Phone)->countryField('code')->type('mobile'),
            ],
            'code' => [
                'sometimes',
                'nullable',
                'string',
                Rule::in(array_column(config('phone.countries'), 'code')),
            ],
            'prefix' => [
                'sometimes',
                'nullable',
                'string',
                Rule::in(array_column(config('phone.countries'), 'prefix')),
            ],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'avatar.max' => 'The avatar file is too large. Its size should not exceed 2 MB.',
            'avatar.dimensions' => 'The avatar image must be at least :min_width x :min_height pixels',
            'slug.regex' => ':attribute can only contain letters, numbers, periods (.), dashes (-), and underscores (_)',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'slug' => 'Handle',
        ];
    }

    public function userData(): array
    {
        return [
            'avatar' => File::storeAndDelete($this->file('avatar'), User::AVATAR_FOLDER, $this->user()->avatar),
        ];
    }

    public function excluded(): array
    {
        return [
            'email',
        ];
    }

    public function afterUpdate(User $user): void
    {
        $this->emailUpdated();
        $this->sendPhoneVerificationNotification();
    }

    private function emailUpdated(): void
    {
        if (
            $this->string('email')->is($this->user()->email) ||
            $this->user()->getTemporaryEmailForVerification()) {
            return;
        }

        EmailUpdated::dispatch($this->string('email'));
    }

    private function sendPhoneVerificationNotification(): void
    {
        if (!$this->user()->wasChanged('phone')) {
            return;
        }

        $this->user()->sendPhoneVerificationNotification();
    }
}
