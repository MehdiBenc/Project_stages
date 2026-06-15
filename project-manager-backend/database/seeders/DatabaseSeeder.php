<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use App\Models\Profile;
use App\Models\Skill;
use App\Models\Project;
use App\Models\Proposal;
use App\Models\Contract;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Review;
use App\Models\Notification;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    
    public function run()
    {
        
        $this->call(RoleSeeder::class);
        $this->call(SkillSeeder::class);
        $this->call(AdminSeeder::class); 

        
        
        
        $clients = User::factory()->count(7)->create(['role_id' => 1]);
        $freelancers = User::factory()->count(7)->create(['role_id' => 2]);
        $users = User::all(); 

        
        
        foreach ($users as $user) {
            Profile::factory()->create([
                'user_id' => $user->id,
            ]);
        }

        
        
        $skills = Skill::all();
        foreach ($freelancers as $freelancer) {
            $randomSkills = $skills->random(rand(3, 5))->pluck('id');
            $freelancer->skills()->attach($randomSkills);
        }

        
        
        $projects = collect();
        for ($i = 0; $i < 15; $i++) {
            $projects->push(Project::factory()->create([
                'client_id' => $clients->random()->id,
            ]));
        }

        
        
        $proposalPairs = [];
        while (count($proposalPairs) < 15) {
            $proj = $projects->random();
            $free = $freelancers->random();
            $key = "{$proj->id}-{$free->id}";
            if (!isset($proposalPairs[$key])) {
                $proposalPairs[$key] = true;
                Proposal::factory()->create([
                    'project_id' => $proj->id,
                    'freelancer_id' => $free->id,
                    'price' => round($proj->budget * rand(80, 120) / 100, 2),
                ]);
            }
        }

        
        
        for ($i = 0; $i < 15; $i++) {
            $project = $projects[$i];
            
            $bidder = Proposal::where('project_id', $project->id)->first()?->freelancer_id 
                      ?? $freelancers->random()->id;

            Contract::factory()->create([
                'project_id' => $project->id,
                'client_id' => $project->client_id,
                'freelancer_id' => $bidder,
                'status' => fake()->randomElement(['active', 'completed', 'terminated']),
            ]);
        }

        
        
        for ($i = 0; $i < 15; $i++) {
            $project = $projects[$i];
            
            $contract = Contract::where('project_id', $project->id)->first();
            $freelancerId = $contract ? $contract->freelancer_id : $freelancers->random()->id;

            Conversation::factory()->create([
                'project_id' => $project->id,
                'client_id' => $project->client_id,
                'freelancer_id' => $freelancerId,
            ]);
        }

        
        
        $conversations = Conversation::all();
        foreach ($conversations as $conversation) {
            $senderId = fake()->boolean() ? $conversation->client_id : $conversation->freelancer_id;
            if (!$senderId) {
                $senderId = $users->random()->id;
            }

            Message::factory()->create([
                'conversation_id' => $conversation->id,
                'sender_id' => $senderId,
            ]);
        }

        
        
        $contracts = Contract::all();
        foreach ($contracts as $contract) {
            Review::factory()->create([
                'project_id' => $contract->project_id,
                'reviewer_id' => $contract->client_id,
                'reviewed_id' => $contract->freelancer_id,
            ]);
        }

        
        
        for ($i = 0; $i < 15; $i++) {
            Notification::factory()->create([
                'user_id' => $users->random()->id,
            ]);
        }
    }
}
