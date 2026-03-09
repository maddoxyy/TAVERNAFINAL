<?php

namespace App\Http\Controllers;

use App\Models\Carrinho;
use App\Models\CarrinhoItem;
use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CarrinhoController extends Controller
{
    private function getCarrinhoAtual()
    {
        $sessionId = Session::getId();
        
        if (Auth::check()) {
            $carrinho = Carrinho::where('user_id', Auth::id())
                ->where('ativo', true)
                ->first();

            if (!$carrinho) {
                $carrinho = Carrinho::create([
                    'user_id' => Auth::id(),
                    'session_id' => $sessionId,
                    'total' => 0
                ]);
            }

            $this->migrarCarrinhoSessaoParaUsuario($carrinho, $sessionId);

        } else {
            $carrinho = Carrinho::where('session_id', $sessionId)
                ->where('ativo', true)
                ->first();

            if (!$carrinho) {
                $carrinho = Carrinho::create([
                    'session_id' => $sessionId,
                    'total' => 0
                ]);
            }
        }

        return $carrinho;
    }

    private function migrarCarrinhoSessaoParaUsuario(Carrinho $carrinhoUsuario, string $sessionId): void
    {
        $carrinhoSessao = Carrinho::where('session_id', $sessionId)
            ->where('ativo', true)
            ->whereNull('user_id')
            ->first();

        if ($carrinhoSessao && $carrinhoSessao->id !== $carrinhoUsuario->id) {
            foreach ($carrinhoSessao->itens as $item) {
                $itemExistente = $carrinhoUsuario->itens()
                    ->where('produto_id', $item->produto_id)
                    ->first();

                if ($itemExistente) {
                    $itemExistente->quantidade += $item->quantidade;
                    $itemExistente->calcularSubtotal();
                } else {
                    $carrinhoUsuario->itens()->create([
                        'produto_id' => $item->produto_id,
                        'quantidade' => $item->quantidade,
                        'preco_unitario' => $item->preco_unitario,
                        'subtotal' => $item->subtotal
                    ]);
                }
            }

            $carrinhoUsuario->calcularTotal();
            $carrinhoSessao->update(['ativo' => false]);
        }
    }

    public function index()
    {
        try {
            $carrinho = $this->getCarrinhoAtual();
            $carrinho->load(['itens.produto']);
            
            return response()->json([
                'success' => true,
                'data' => $carrinho
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao obter carrinho'
            ], 500);
        }
    }

    public function adicionar(Request $request)
    {
        $request->validate([
            'produto_id' => 'required|integer|exists:produtos,id',
            'quantidade' => 'sometimes|integer|min:1'
        ]);

        try {
            $carrinho = $this->getCarrinhoAtual();
            $produto = Produto::findOrFail($request->produto_id);

            $item = $carrinho->itens()->where('produto_id', $request->produto_id)->first();

            if ($item) {
                $item->quantidade += $request->quantidade ?? 1;
                $item->calcularSubtotal();
            } else {
                $item = $carrinho->itens()->create([
                    'produto_id' => $request->produto_id,
                    'quantidade' => $request->quantidade ?? 1,
                    'preco_unitario' => $produto->preco_varejo, // CORRIGIDO
                    'subtotal' => $produto->preco_varejo * ($request->quantidade ?? 1) // CORRIGIDO
                ]);
            }

            $carrinho->calcularTotal();
            $carrinho->load(['itens.produto']);

            return response()->json([
                'success' => true,
                'message' => 'Item adicionado ao carrinho',
                'data' => $carrinho
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao adicionar item: ' . $e->getMessage()
            ], 500);
        }
    }

    public function atualizarQuantidade(Request $request)
    {
        $request->validate([
            'produto_id' => 'required|integer|exists:produtos,id',
            'quantidade' => 'required|integer|min:1'
        ]);

        try {
            $carrinho = $this->getCarrinhoAtual();
            $item = $carrinho->itens()->where('produto_id', $request->produto_id)->firstOrFail();

            $item->quantidade = $request->quantidade;
            $item->calcularSubtotal();
            $carrinho->calcularTotal();
            $carrinho->load(['itens.produto']);

            return response()->json([
                'success' => true,
                'message' => 'Quantidade atualizada',
                'data' => $carrinho
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar quantidade: ' . $e->getMessage()
            ], 500);
        }
    }

    public function remover($produtoId)
    {
        try {
            $carrinho = $this->getCarrinhoAtual();
            $item = $carrinho->itens()->where('produto_id', $produtoId)->firstOrFail();

            $item->delete();
            $carrinho->calcularTotal();
            $carrinho->load(['itens.produto']);

            return response()->json([
                'success' => true,
                'message' => 'Item removido do carrinho',
                'data' => $carrinho
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao remover item: ' . $e->getMessage()
            ], 500);
        }
    }

    public function limpar()
    {
        try {
            $carrinho = $this->getCarrinhoAtual();
            $carrinho->itens()->delete();
            $carrinho->total = 0;
            $carrinho->save();

            return response()->json([
                'success' => true,
                'message' => 'Carrinho limpo',
                'data' => $carrinho
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao limpar carrinho: ' . $e->getMessage()
            ], 500);
        }
    }

    public function contagem()
    {
        try {
            $carrinho = $this->getCarrinhoAtual();
            $totalItens = $carrinho->itens->sum('quantidade');

            return response()->json([
                'success' => true,
                'data' => [
                    'total_itens' => $totalItens,
                    'total_produtos' => $carrinho->itens->count(),
                    'total_valor' => $carrinho->total
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao obter contagem'
            ], 500);
        }
    }
}