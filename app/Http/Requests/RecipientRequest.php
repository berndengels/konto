<?php

namespace App\Http\Requests;

class RecipientRequest extends AdminRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name'  => 'required',
            'kontonummer'  => '',
            'fixed_expense'  => '',
            'fixed_income'  => ','
        ];
    }
}
