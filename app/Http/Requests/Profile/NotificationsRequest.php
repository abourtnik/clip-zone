<?php

namespace App\Http\Requests\Profile;

class NotificationsRequest extends SectionRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'marketing_notifications' => ['boolean'],
        ];
    }

    public function userData(): array
    {
        return [
            'marketing_consented_at' => $this->boolean('marketing_notifications')
                ? ($this->user()->marketing_consented_at ?? now())
                : null,
        ];
    }
}
