<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $super = Role::firstOrCreate(
            ["name" => "super"]
        );

        $user = new User();
        $user->name = "Sidharth";
        $user->email = "sidharth@startupmission.in";
        $user->role_id = $super->id;
        $user->save();
    }
}
