<?php

$abilities = ['view', 'create', 'update', 'delete'];

$roles = [
  'common' => [
    'home' => ['view'],
  ],
  'admin' => [
    'users' => $abilities,
    'roles' => $abilities,
    'applications' => $abilities,
    'cohorts' => $abilities,
    'experts' => $abilities,
    'cluster'=> $abilities,
  ],
  'user' => [
    'dashboard' => ['view'],
    'form' => ['view'],    
    'applications' => ['view'],
  ],
  'expert' => [
    'dashboard' => ['view'],
    'applications' => ['view'],
    'milestones' => $abilities,
    
  ],
  'clusterco' => [
    'dashboard' => ['view'],
    'applications' => ['view'],
    'expertadd'=> $abilities,
  ]
];

$permissions = [];

foreach($roles as $role => $types){
  foreach($types as $type => $ability){
    foreach($ability as $item){

        $perms = $role=='common'? $type.':'.$item : $role.':'.$type.':'.$item;

        array_push($permissions, $perms);

    }
  }
}

return $permissions;