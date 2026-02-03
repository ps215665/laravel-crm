<?php

namespace Database\Factories;

use App\Models\Lead;
use App\Models\User;
use App\Models\Contact;
use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

class LeadFactory extends Factory
{
    protected $model = Lead::class;

    public function definition(): array
    {
        $status = fake()->randomElement(['new', 'contacted', 'qualified', 'proposal', 'won', 'lost']);

        return [
            'title' => fake()->catchPhrase(),
            'description' => fake()->paragraph(),
            'status' => $status,
            'value' => fake()->randomFloat(2, 1000, 150000),
            'source' => fake()->randomElement(['website', 'referral', 'cold_call', 'social_media', 'email', 'other']),
            'assigned_to' => User::inRandomOrder()->first()?->id,
            'contact_id' => Contact::inRandomOrder()->first()?->id,
            'company_id' => Company::inRandomOrder()->first()?->id,
            'ai_score' => fake()->numberBetween(10, 95),
            'expected_close_date' => fake()->dateTimeBetween('now', '+6 months'),
            'last_contacted_at' => fake()->optional(0.7)->dateTimeBetween('-30 days', 'now'),
        ];
    }
}
