<?php

use App\Models\User;
use Rappasoft\LaravelPatches\Patch;

class AcceptMarketingConsented extends Patch
{
    /**
     * Run the patch.
     */
    public function up(): void
    {
        User::query()
            ->where('is_imported', false)
            ->whereNotNull('email_verified_at')
            ->whereNull('marketing_consented_at')
            ->whereNull('deleted_at')
            ->toBase()
            ->update(['marketing_consented_at' => DB::raw('email_verified_at')]);
    }

    /**
     * Reverse the patch.
     */
    public function down(): void {}
}
