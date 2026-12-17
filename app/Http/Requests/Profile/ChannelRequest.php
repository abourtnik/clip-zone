<?php

namespace App\Http\Requests\Profile;

use App\Enums\ImageType;
use App\Helpers\File;
use App\Models\User;
use App\Rules\MimetypeEnum;
use Illuminate\Validation\Rule;

class ChannelRequest extends SectionRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'banner' => [
                'sometimes',
                'nullable',
                'file',
                new MimetypeEnum(ImageType::class),
                'max:2048', // 2mo
                Rule::dimensions()->minWidth(1060)->minHeight(175),
            ],
            'description' => [
                'nullable',
                'string',
                'max:'.config('validation.user.description.max'),
            ],
            'website' => [
                'nullable',
                'regex:/^(https?:\/\/)?([\da-z\.-]+)\.([a-z\.]{2,6})([\/\w@ \.-]*)*\/?$/',
                'max:'.config('validation.user.website.max'),
            ],
            'show_subscribers' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'banner.max' => 'The banner file is too large. Its size should not exceed 2 MB.',
            'banner.dimensions' => 'The banner image must be at least :min_width x :min_height pixels',
        ];
    }

    public function userData(): array
    {
        return [
            'banner' => File::storeAndDelete($this->file('banner'), User::BANNER_FOLDER, $this->user()->banner),
        ];
    }
}
