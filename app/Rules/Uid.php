<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class Uid implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        return preg_match('/^(?:(TEST|DIP|DIPP|DPIIT|DIPPTEST)(\d{3,6})\/(\d{4})\/KSUM(\d{2,}))$/', (string)$value);
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Enter a valid Unique ID';
    }
}
