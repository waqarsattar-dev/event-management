<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Events;
use App\Models\Attendee;

class AttendeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $users = User::all();  
       $events = Events::all();

         foreach ($users as $user){
              $eventsToAttend = $events->random(rand(1, 3));

              foreach ($eventsToAttend as $event){
                   Attendee::create([
                      'user_id' => $user->id,
                      'events_id' => $event->id,
                   ]);
              }
         }
    }
}
