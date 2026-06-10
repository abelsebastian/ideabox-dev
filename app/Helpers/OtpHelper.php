<?php

namespace App\Helpers;

use App\Models\LoginToken;
use App\Notifications\LoginUrlNotification;
use Illuminate\Support\Facades\Notification;

class OtpHelper {

  public static function createToken($email){ 
    $plaintext = self::_generate();
    $token = LoginToken::create([
      'token' => hash('sha256', $plaintext),
      'expires_at' => now()->addMinutes(15),
      'email' => $email
    ]);
    Notification::route('mail', $email)->notify(new LoginUrlNotification($plaintext, $token->expiry));
    return $plaintext;
  }

  private static function _generate(){
    $digits = 6;
    $i = 0;
    $pin = "";

    while ($i < $digits) {
        $pin .= mt_rand(0, 9);
        $i++;
    }

    return $pin;
  }

  public static function checkOtp($otp, $email){

    $token = LoginToken::where('token', hash('sha256', $otp))->where('email', $email)->first();

    if($token){
      if($token->isValid()){
        $token->consume();

        return $token;
      }
    }

    return false;

  }
}