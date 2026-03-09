<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\User;

class ProdutoController extends Controller
{
    public function index()
    {
        $produtos = Produto::all();
        foreach($produtos as $p){
            $p['imagem'] = asset($p['imagem']);
        }
        return response()->json($produtos);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'required|string',
            'quantidade' => 'required|integer',
            'preco_varejo' => 'required|numeric',
            'preco_atacado' => 'required|numeric',
            'custo' => 'required|numeric',
            'lucro' => 'required|numeric',
            'catalogo_id' => 'required|exists:catalogos,id'
        ]);
        
        $produto = new Produto();
        $produto->nome = $request->nome;
        $produto->descricao = $request->descricao;
        $produto->quantidade = $request->quantidade;
        $produto->preco_varejo = $request->preco_varejo;
        $produto->preco_atacado = $request->preco_atacado;
        $produto->custo = $request->custo;
        $produto->lucro = $request->lucro;
        $produto->catalogo_id = $request->catalogo_id;

        if ($request->hasFile('imagem')) {
            $request->validate([
                'imagem' => 'image|mimes:jpeg,png,jpg,gif|max:8048'
            ]);

            $nomeOriginal = $request->file('imagem')->getClientOriginalName();
            $nomeFinal = time() . '_' . preg_replace('/\s+/', '_', $nomeOriginal);

            $request->file('imagem')->move(public_path('imagens_itens'), $nomeFinal);

            $produto->imagem = 'imagens_itens/'.$nomeFinal;
        }

        $produto->nome = $request->nome;
        $produto->save();

        $data = [
            "id" => $produto->id,
            "success" =>'s',
            'ok'=>'ok',
            'data' => $produto
        ];

        return response()->json($data, Response::HTTP_CREATED);
    }

    public function show($id)
    {
        // Encontra o produto e carrega o catálogo relacionado
        $produto = Produto::with('catalogo')->findOrFail($id);

        // Adiciona o caminho completo da imagem usando a função asset()
        // Isso é crucial para que a imagem seja exibida no frontend
        $produto['imagem'] = asset($produto['imagem']); 

        return response()->json($produto);
    }

    public function update(Request $request, $id)
    {
        $produto = Produto::findOrFail($id);

        $request->validate([
            'nome' => 'sometimes|required|string|max:255',
            'descricao' => 'sometimes|required|string',
            'quantidade' => 'sometimes|required|integer',
            'preco_varejo' => 'sometimes|required|numeric',
            'preco_atacado' => 'sometimes|required|numeric',
            'custo' => 'sometimes|required|numeric',
            'lucro' => 'sometimes|required|numeric',
            'imagem' => 'nullable|string',
            'catalogo_id' => 'sometimes|required|exists:catalogos,id'
        ]);

        $produto->update($request->all());

        return response()->json($produto);
    }

    public function destroy($id)
    {
        $produto = Produto::findOrFail($id);
        $produto->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }

    public function porCatalogo($catalogoId)
    {
        $produtos = Produto::with('catalogo')
            ->where('catalogo_id', $catalogoId)
            ->get();

        return response()->json($produtos);
    }

    
    public function retorna_produtos( Request $request){
        $produtos = Produto::get()->all();
        $data = ["erro" => "n",
                 "data" => $produtos];
        return response()->json($data,200);
    }

    public function vem_pdf(Request $request){
      
        $data = [];
        $data['usuarios'] = User::get()->all();
        $pdf = Pdf::loadView('primeiropdf', $data);
        return $pdf->download('invoice.pdf');
    }
}