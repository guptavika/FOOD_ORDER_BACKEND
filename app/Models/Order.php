namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['total_amount', 'payment_id', 'status'];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
