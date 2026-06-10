<?php

namespace App\Helpers;

use Hashids\Hashids;

class HashHelper {

  protected static $min_length = 5;

  public static function generateSalt($salt){
    return config('app.salt') . '-' . $salt;
  }

  public static function HashId($salt, $value){
    $hashid = new Hashids(self::generateSalt($salt), self::$min_length);
    return $hashid->encode(self::convert($value, 16, 10));
  }

  public static function DecodeId($salt, $value){
    $hashid = new Hashids(self::generateSalt($salt), 5);
    $decoded = $hashid->decode($value);
    return count($decoded) ? self::convert($decoded[0], 10, 16) : null;
  }

  public static function convert($str, $frombase=10, $tobase=36) {
    $str = trim($str);
    if (intval($frombase) != 10) {
        $len = strlen($str);
        $q = 0;
        for ($i=0; $i<$len; $i++) {
            $r = base_convert($str[$i], $frombase, 10);
            $q = bcadd(bcmul($q, $frombase), $r);
        }
    }
    else $q = $str;

    if (intval($tobase) != 10) {
        $s = '';
        while (bccomp($q, '0', 0) > 0) {
            $r = intval(bcmod($q, $tobase));
            $s = base_convert($r, 10, $tobase) . $s;
            $q = bcdiv($q, $tobase, 0);
        }
    }
    else $s = $q;

    return $s;
  }
  
}