<?php

namespace App\Http\Resources;

use App\Models\Konto;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KontoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     * @var $this Konto
     * @param  Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id'                => $this->id,
            'buchungstag'       => $this->buchungstag,
            'buchungstext'      => $this->buchungstext,
            'verwendungszweck'  => $this->verwendungszweck,
            'wer'               => $this->recipient->name,
            'kontonummer'       => $this->recipient->kontonummer,
            'blz'               => $this->blz,
            'betrag'            => $this->betrag,
            'waehrung'          => $this->waehrung,
            'info'              => $this->info,
            'recipient'         => $this->recipient,
        ];
    }
}
