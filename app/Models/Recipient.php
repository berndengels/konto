<?php
namespace App\Models;

use App\Traits\Models\UseBooleanIcon;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Kyslik\ColumnSortable\Sortable;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Recipient
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $kontonummer
 * @property bool|null $fixed_expense
 * @property bool|null $fixed_income
 * @property-read Collection<int, Konto> $payments
 * @property-read int|null $payments_count
 * @method static Builder|Recipient newModelQuery()
 * @method static Builder|Recipient newQuery()
 * @method static Builder|Recipient query()
 * @method static Builder|Recipient sortable($defaultParameters = null)
 * @method static Builder|Recipient whereFixedExpense($value)
 * @method static Builder|Recipient whereFixedIncome($value)
 * @method static Builder|Recipient whereId($value)
 * @method static Builder|Recipient whereKontonummer($value)
 * @method static Builder|Recipient whereName($value)
 * @mixin Eloquent
 */
class Recipient extends Model
{
    use Sortable, UseBooleanIcon;

    protected $table = 'recipients';
    protected $guarded = ['id'];
    public $sortable = ['name'];
    public $casts = [
        'fixed_expense' => 'bool',
        'fixed_income'  => 'bool',
    ];
    public $timestamps = false;

    public function payments()
    {
        return $this->hasMany(Konto::class, 'recipient_id', 'id');
    }
}
