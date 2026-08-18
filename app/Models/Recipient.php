<?php
namespace App\Models;

use App\Traits\Models\UseBooleanIcon;
use Kyslik\ColumnSortable\Sortable;
use Illuminate\Database\Eloquent\Model;

class Recipient extends Model
{
    use Sortable, UseBooleanIcon;

    protected $table = 'recipients';
    protected $guarded = ['id'];
    public $sortable = ['name'];
    public $casts = ['fixed' => 'bool'];
    public $timestamps = false;

    public function payments()
    {
        return $this->hasMany(Konto::class, 'recipient_id', 'id');
    }
}
