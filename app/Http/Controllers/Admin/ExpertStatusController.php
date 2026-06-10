<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class ExpertStatusController extends Controller
{
    public function toggle($id)
    {
        $user = User::findOrFail($id);

        if ($user->type !== 'expert') {
            abort(404);
        }

        $user->status = $user->status === 'active'
            ? 'pending'
            : 'active';

        $user->save();

        return redirect()->back();
    }
}