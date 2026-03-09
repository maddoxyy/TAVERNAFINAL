<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarrinhoItem extends Model
{
    use HasFactory;

    protected $table = 'carrinho_itens';
    protected $fillable = ['carrinho_id', 'produto_id', 'quantidade', 'preco_unitario', 'subtotal'];

    public function carrinho(): BelongsTo
    {
        return $this->belongsTo(Carrinho::class);
    }

    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class);
    }

    public function calcularSubtotal(): void
    {
        $this->subtotal = $this->preco_unitario * $this->quantidade;
        $this->save();
    }
}