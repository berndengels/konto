<?php

namespace App\Traits\Models;

use Illuminate\Support\Str;
trait UseBooleanIcon
{
    public function icon($attribute, $selector = null)
    {
        if (! $selector) {
            $selector = 'switch' . ucfirst(Str::camel($attribute));
        }
        $css = 'fs-5 fas '.(((bool) $this->$attribute) ? 'text-success fa-circle-check on' : 'text-danger fa-circle-xmark off');

        return '<i class="'.$selector.' '.$css.'"></i>';
    }
}
