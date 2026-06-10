<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $roles = config('perms');

        foreach($roles as $perms){

            $split = explode(":", $perms);
            
            if(count($split) > 2){
                $role = $split[0];
            }
            else{
                $role = 'common';
            }

            $this->command->info($perms);

            $permission = Permission::firstOrCreate(
                ["name" => $perms], ["type" => $role]
            );

            $permissions[] = $permission->id;
            $permission_split[$role][] = $permission->id;
        }

        $super = Role::firstOrCreate(
            ["name" => "super"]
        );

        $super->permissions()->syncWithoutDetaching($permissions);

        foreach(array_keys($permission_split) as $item){
            if($item != "common"){

                $role = Role::firstOrCreate(
                    ["name" => $item], ["type"=> $item]
                );

                $role->permissions()->syncWithoutDetaching($permission_split[$item]);
                $role->permissions()->syncWithoutDetaching($permission_split['common']);

            }
        }
    }
}
