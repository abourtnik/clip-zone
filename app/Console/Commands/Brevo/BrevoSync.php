<?php

namespace App\Console\Commands\Brevo;

use App\Models\User;
use Brevo\Brevo;
use Brevo\Contacts\Requests\DeleteContactRequest;
use Brevo\Contacts\Requests\GetContactsFromListRequest;
use Brevo\Contacts\Requests\ImportContactsRequest;
use Brevo\Contacts\Types\ImportContactsRequestJsonBodyItem;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\LazyCollection;

class BrevoSync extends Command
{
    private const int IMPORT_CHUNK = 5000;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'brevo:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Syncs users to Brevo';

    public function handle(Brevo $brevo): int
    {
        if (!Config::boolean('services.brevo.sync_enabled')) {
            return self::SUCCESS;
        }

        $users = User::query()
            ->where('is_admin', false)
            ->where('is_imported', false)
            ->whereNotNull('marketing_consented_at')
            ->whereNotNull('email_verified_at')
            ->whereNull('banned_at')
            ->whereNull('deleted_at');

        if ($users->count() === 0) {
            return self::SUCCESS;
        }

        $userIdsToDelete = array_values(
            array_diff(
                $this->listContactEmails(Config::integer('services.brevo.list_id'))->all(),
                $users->pluck('id')->toArray()
            )
        );

        foreach ($userIdsToDelete as $id) {
            if (is_null($id)) {
                continue;
            }
            $brevo->contacts->deleteContact($id, new DeleteContactRequest(['identifierType' => 'ext_id']));
        }

        $users
            ->withCount(['videos', 'subscribers'])
            ->chunkById(self::IMPORT_CHUNK, function (Collection $users) use ($brevo) {
                $body = $users->map(function (User $user) {
                    return new ImportContactsRequestJsonBodyItem([
                        'email' => $user->email,
                        'attributes' => [
                            '_COUNTRY' => $user->country_name,
                            'EXT_ID' => $user->getKey(),
                            '_DETECTED_LANGUAGE' => $user->preferredLocale(),
                            'SMS' => $user->phone,
                            'SIGNUP_DATE' => $user->email_verified_at->format('Y-m-d'),
                            'USERNAME' => $user->username,
                            'IS_PREMIUM' => $user->is_premium ? 'YES' : 'NO',
                            'LAST_LOGIN_AT' => $user->last_login_at?->format('Y-m-d'),
                            'LAST_LOGIN_IP' => $user->last_login_ip,
                            'STRIPE_ID' => $user->stripe_id,
                            'UPLOADED_VIDEOS' => $user->videos_count,
                            'SUBSCRIBERS_COUNT' => $user->subscribers_count,
                        ],
                    ]);
                })->toArray();

                $brevo->contacts->importContacts(
                    new ImportContactsRequest([
                        'jsonBody' => $body,
                        'listIds' => [Config::integer('services.brevo.list_id')],
                        'emptyContactsAttributes' => false,
                        'updateExistingContacts' => true,
                        'disableNotification' => true,
                    ]),
                );
            });

        return self::SUCCESS;
    }

    private function listContactEmails(int $listId): LazyCollection
    {
        return LazyCollection::make(function () use ($listId) {
            $limit = 500;
            $offset = 0;

            $brevo = app(Brevo::class);

            do {
                $result = $brevo->contacts->getContactsFromList($listId, new GetContactsFromListRequest([
                    'limit' => $limit,
                    'offset' => $offset,
                    'sort' => 'asc',
                ]));

                $contacts = $result?->contacts ?? [];
                $total = $result?->count ?? 0;

                foreach ($contacts as $contact) {
                    $extId = yield $contact->attributes->getAdditionalProperties()['EXT_ID'] ?? null;
                    if ($extId !== null) {
                        yield (int) $extId;
                    }
                }

                $offset += $limit;
            } while ($contacts !== [] && $offset < $total);
        });
    }
}
