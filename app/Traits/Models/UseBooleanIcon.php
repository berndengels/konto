<?php

namespace App\Traits\Models;

trait UseBooleanIcon
{
    public function icon($attribute, $selector = 'switch')
    {
        $css = 'fs-5 fas '.(((bool) $this->$attribute) ? 'text-success fa-circle-check on' : 'text-danger fa-circle-xmark off');

        return '<i class="'.$selector.' '.$css.'"></i>';
    }
}
