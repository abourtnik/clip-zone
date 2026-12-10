<?php

namespace Database\Factories;

use App\Enums\VideoStatus;
use App\Helpers\Number;
use App\Models\Category;
use App\Models\Subtitle;
use App\Models\Thumbnail;
use App\Models\User;
use App\Models\Video;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Video>
 *
 * @method static forUser(?User $user = null)
 */
class VideoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $date = fake()->dateTimeBetween('-1 year');

        $title = fake()->text(rand(5, config('validation.video.title.max')));

        return [
            'uuid' => Number::unique(),
            'title' => $title,
            'slug' => Str::slug($title),
            'description' => fake()->paragraph(),
            'file' => 'default.webm',
            'original_file_name' => fake()->word().'.avi',
            'duration' => fake()->numberBetween(5, 4000),
            'original_mimetype' => Video::MIMETYPE,
            'status' => fake()->randomElement([VideoStatus::PUBLIC->value, VideoStatus::PRIVATE->value, VideoStatus::UNLISTED->value]),
            'category_id' => Category::inRandomOrder()->first()?->id,
            'language' => fake()->randomElement(Video::AVAILABLE_LANGUAGES),
            'allow_comments' => fake()->boolean(90),
            'default_comments_sort' => fake()->randomElement(['top', 'newest']),
            'show_likes' => fake()->boolean(90),
            'show_ad' => fake()->boolean(90),
            'is_ai' => fake()->boolean(10),
            'created_at' => $date,
            'updated_at' => $date,
            'uploaded_at' => $date,
        ];
    }

    public function public(?CarbonInterface $at = null): Factory
    {
        return $this->state(fn () => [
            'status' => VideoStatus::PUBLIC,
            'published_at' => $at ?? now(),
        ]);
    }

    public function scheduled(?CarbonInterface $at = null): Factory
    {
        return $this->state(fn () => [
            'status' => VideoStatus::SCHEDULED,
            'scheduled_at' => $at ?? now()->subMinute(),
        ]);
    }

    public function draft(?CarbonInterface $at = null): Factory
    {
        return $this->state(fn () => [
            'status' => VideoStatus::DRAFT,
            'file' => null,
        ]);
    }

    public function private(): Factory
    {
        return $this->state(fn () => [
            'status' => VideoStatus::PRIVATE,
        ]);
    }

    public function unlisted(): Factory
    {
        return $this->state(fn () => [
            'status' => VideoStatus::UNLISTED,
        ]);
    }

    public function banned(?CarbonInterface $at = null): Factory
    {
        return $this->state(fn () => [
            'status' => VideoStatus::BANNED,
            'banned_at' => $at ?? now(),
        ]);
    }

    public function deleted(?CarbonInterface $at = null): Factory
    {
        return $this->state(fn () => [
            'deleted_at' => $at ?? now(),
        ]);
    }

    public function withStatus(VideoStatus $status): Factory
    {
        return $this->state(function (array $attributes) use ($status) {
            return [
                'status' => $status->value,
            ];
        });
    }

    public function forUser(?User $user = null): static
    {
        return $this->for($user ?? User::factory(), 'user');
    }

    public function withDefaultThumbnails(int $count = Video::GENERATED_THUMBNAILS): static
    {
        return $this->has(
            Thumbnail::factory()->generated()->count($count),
            'thumbnails',
        );
    }

    public function withDefaultSubtitle(): static
    {
        return $this->has(
            Subtitle::factory()->pending(),
            'subtitles',
        );
    }
}
