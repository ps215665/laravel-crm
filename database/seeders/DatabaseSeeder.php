<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Company;
use App\Models\Contact;
use App\Models\Lead;
use App\Models\LeadNote;
use App\Models\Deal;
use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed roles and permissions
        $this->call(RolePermissionSeeder::class);

        // 2. Create users
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@crm.local',
            'password' => Hash::make('password'),
            'phone' => '+1-555-0100',
        ]);
        $admin->assignRole('admin');

        $manager = User::create([
            'name' => 'Sarah Manager',
            'email' => 'manager@crm.local',
            'password' => Hash::make('password'),
            'phone' => '+1-555-0101',
        ]);
        $manager->assignRole('manager');

        $sales1 = User::create([
            'name' => 'John Sales',
            'email' => 'john@crm.local',
            'password' => Hash::make('password'),
            'phone' => '+1-555-0102',
        ]);
        $sales1->assignRole('sales');

        $sales2 = User::create([
            'name' => 'Alice Rep',
            'email' => 'alice@crm.local',
            'password' => Hash::make('password'),
            'phone' => '+1-555-0103',
        ]);
        $sales2->assignRole('sales');

        $sales3 = User::create([
            'name' => 'Bob Closer',
            'email' => 'bob@crm.local',
            'password' => Hash::make('password'),
            'phone' => '+1-555-0104',
        ]);
        $sales3->assignRole('sales');

        // 3. Create companies
        Company::factory(20)->create();

        // 4. Create contacts linked to companies
        Contact::factory(50)->create();

        // 5. Create leads
        Lead::factory(60)->create();

        // 6. Create lead notes with sentiment
        $leads = Lead::all();
        $users = User::all();
        $sentencePool = [
            'Great conversation, client is very interested in our solution.',
            'Client seems hesitant about pricing. Need to follow up with discount options.',
            'Had a productive meeting, moving forward with a proposal.',
            'Client declined the offer, too expensive for their budget.',
            'Excellent progress, deal is likely to close this quarter.',
            'Client requested more time to evaluate competitors.',
            'Positive response to our demo, scheduling a follow-up.',
            'No response to last two emails. Consider cold outreach.',
        ];

        foreach ($leads->random(30) as $lead) {
            for ($i = 0; $i < rand(1, 4); $i++) {
                $content = $sentencePool[array_rand($sentencePool)];
                LeadNote::create([
                    'lead_id' => $lead->id,
                    'user_id' => $users->random()->id,
                    'content' => $content,
                    'sentiment' => app(\App\Services\AiService::class)->analyzeSentiment($content),
                ]);
            }
        }

        // 7. Create deals
        Deal::factory(40)->create();

        // 8. Create tasks
        Task::factory(50)->create();

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin login: admin@crm.local / password');
        $this->command->info('Manager login: manager@crm.local / password');
        $this->command->info('Sales login: john@crm.local / password');
    }
}
