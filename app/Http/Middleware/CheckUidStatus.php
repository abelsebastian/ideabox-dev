<?php

namespace App\Http\Middleware;

use App\Helpers\UidHelper;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class CheckUidStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if($user->uid) return $next($request);

        if($user->uid_status) return $next($request);

        //check if email id is in uid database
        if($uid = UidHelper::checkEmail($user->email)){

            //check if another user with same uid exists

            $other_uid_users = User::where('uid', $uid)->count();

            //if yes dont save 
            if($other_uid_users) return redirect()->route('linkuid');

            // else save data

            if($uid_details = UidHelper::getUidDetails($uid)){
                $user->saveUidDetails($uid_details, $uid);
                return $next($request);
            }
        }

        return redirect()->route('linkuid');

    }
}
