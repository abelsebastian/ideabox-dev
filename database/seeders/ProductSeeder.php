<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Role;
use App\Models\Startup;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $response = Http::get('https://api.startupmission.in/webhook/ideabox');

        if($response->successful()){

            $data = $response->json();

            $role = Role::where('name', 'user')->first();

            foreach($data as $item){

                $user = User::updateOrCreate(['email' => $item['email']], ['name' => $item['name'], 'role_id' => $role->id]);

            }

        }
    }
}
