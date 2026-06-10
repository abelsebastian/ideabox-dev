<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class LoginController extends Controller
{

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        // flash("Logged out successfully", "success");

        session()->flash('livewire-alert', ['type' => 'success', 'message' => "Logged out successfully"]);

        return redirect()->route('login');
        
    }
}
