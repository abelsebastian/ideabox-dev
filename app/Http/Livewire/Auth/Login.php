<?php

namespace App\Http\Livewire\Auth;

use App\Helpers\OtpHelper;
use App\Models\LoginToken;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Login extends Component
{
  use LivewireAlert;

  public $is_otp = false;
  public $email = "";

  public $loading = false;

  protected $rules = [
    'email' => 'required|email',
  ];

  public function checkEmail(){

    $this->validate();

    $this->loading = true;

    $role = Role::firstOrCreate(['name' => 'user']);
    // $user = User::where('email', $this->email)->first();
    $user = User::firstOrCreate(['email' => $this->email], ['role_id' => $role->id]);

    if($user){
      $user->sendLoginToken();

      $this->is_otp = true;  
    }
    else{
      $this->alert('error', 'Invalid User');
    }

    $this->loading = false;
    
  }

  public function checkOtp($otp){
    
    if($token = OtpHelper::checkOtp($otp, $this->email)){
      Auth::login($token->user, $remember = true);
      return redirect()->intended('/dashboard');
    }
    
    $this->alert('error', 'Invalid OTP');
    
  }

  public function render(){
    return view('auth.login')->layout('layouts.blank');
  }
}