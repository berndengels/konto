<?php

namespace App\Http\Requests;

class StoreRecipientRequest extends RecipientRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = parent::rules();
        $rules['name'] = 'required|unique:recipients,name';

        return $rules;
    }
}
