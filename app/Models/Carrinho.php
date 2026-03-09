<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Carrinho extends Model
{
    use HasFactory;

    protected $table = 'carrinhos';
    protected $fillable = ['user_id', 'session_id', 'total', 'ativo'];

    public function itens(): HasMany
    {
        return $this->hasMany(CarrinhoItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function calcularTotal(): void
    {
        $this->total = $this->itens->sum('subtotal');
        $this->save();
    }
}