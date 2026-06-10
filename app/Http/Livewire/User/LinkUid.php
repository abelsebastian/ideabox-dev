<?php

namespace App\Http\Livewire\User;

use App\Helpers\OtpHelper;
use App\Helpers\UidHelper;
use App\Rules\Uid;
use Illuminate\Support\Facades\Auth;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class LinkUid extends Component
{
  use LivewireAlert;

  public $enterUid = false;
  public $enterOtp = false;
  public $uid_status;
  public $uid_email;

  public $uid;

  public function mount(){
    $this->uid_status = Auth::user()->uid_status;
  }

  public function askUid(){
    $this->enterUid = true;
  }

  public function checkOtp($otp){
    if($token = OtpHelper::checkOtp($otp, $this->uid_email)){
      $user = Auth::user();
      if($uid_details = UidHelper::getUidDetails($this->uid)){
        $user->saveUidDetails($uid_details, $this->uid);
        
        return redirect()->route('profile');
      }
    }
    $this->alert('error', 'Invalid OTP/ Uid Linking Failed');
  }

  public function checkUid(){
    $this->validate([
      'uid' => ['required', new Uid(), 'unique:users,uid'],
    ], [
      'unique' => 'This Unique ID is already attached to a different account'
    ]);

    if($uid_details = UidHelper::getUidDetails($this->uid)){
      OtpHelper::createToken($uid_details['login_email']);

      $this->uid_email = $uid_details['login_email'];
      $this->enterOtp = true;

      return;
    }

    $this->alert('error', 'Uniqie ID Details not found');
    
  }
  
  public function confirmNoUid(){
    $user = Auth::user();
    $user->uid_status = "individual";
    $user->company_type = __('profile.not_registered');
    $user->save();
    return redirect()->route('profile');
  }

  public function render(){
    return view('livewire.user.uid');
  }
}