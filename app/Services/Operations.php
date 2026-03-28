<?php

namespace App\Services;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;

class Operations {

    public static function decryptValue($value) {
        try {
            $value = Crypt::decrypt($value);
        } catch (DecryptException $Exception) {
            return redirect()->route('Menu');
        }
        return $value;
    } 
}