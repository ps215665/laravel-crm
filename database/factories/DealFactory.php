<?php

namespace Database\Factories;

use App\Models\Deal;
use App\Models\User;
use App\Models\Contact;
use App\Models\Company;
use App\Models\Lead;
use Illuminate\Database\Eloquent\Factories\Factory;

class DealFactory extends Factory
{
    protected $model = Deal::class;

    public function definition(): array
    {
        $stage = fake()->randomElement(['prospecting', 'qualification', 'proposal', 'negotiation', 'closed_won', 'closed_lost']);
        $probability = match ($stage) {
            'prospecting' => fake()->numberBetween(10, 25),
            'qualification' => fake()->numberBetween(25, 50),
            'proposal' => fake()->numberBetween(50, 75),
            'negotiation' => fake()->numberBetween(75, 90),
            'closed_won' => 100,
            'closed_lost' => 0,
        };

        return [
            'title' => fake()->catchPhrase() . ' Deal',
            'description' => fake()->paragraph(),
            'value' => fake()->randomFloat(2, 5000, 200000),
            'stage' => $stage,
            'probability' => $probability,
            'expected_close_date' => fake()->dateTimeBetween('now', '+6 months'),
            'actual_close_date' => in_array($stage, ['closed_won', 'closed_lost']) ? fake()->dateTimeBetween('-3 months', 'now') : null,
            'contact_id' => Contact::inRandomOrder()->first()?->id,
            'company_id' => Company::inRandomOrder()->first()?->id,
            'lead_id' => Lead::inRandomOrder()->first()?->id,
            'assigned_to' => User::inRandomOrder()->first()?->id,
        ];
    }
}
