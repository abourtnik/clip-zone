<?php

namespace App\Actions\User;

use App\Http\Requests\Profile\SectionRequest;

class UpdateProfileAction
{
    public function execute(SectionRequest $request): void
    {
        $validated = collect($request->safe()->except($request->excluded()))
            ->merge($request->userData())
            ->toArray();

        $request->user()->update($validated);

        $request->afterUpdate($request->user());
    }
}
