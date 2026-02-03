<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\User;
use App\Models\Lead;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        return [
            'title' => fake()->randomElement([
                'Follow up call', 'Send proposal', 'Review contract',
                'Schedule meeting', 'Prepare presentation', 'Send invoice',
                'Client onboarding', 'Product demo', 'Negotiate terms',
                'Final review', 'Send follow-up email', 'Research competitor',
            ]),
            'description' => fake()->sentence(),
            'status' => fake()->randomElement(['pending', 'in_progress', 'completed', 'cancelled']),
            'priority' => fake()->randomElement(['low', 'medium', 'high', 'urgent']),
            'due_date' => fake()->dateTimeBetween('-7 days', '+30 days'),
            'reminder_at' => fake()->optional(0.3)->dateTimeBetween('now', '+7 days'),
            'assigned_to' => User::inRandomOrder()->first()?->id,
            'created_by' => User::inRandomOrder()->first()?->id ?? 1,
            'taskable_type' => Lead::class,
            'taskable_id' => Lead::inRandomOrder()->first()?->id,
        ];
    }
}
