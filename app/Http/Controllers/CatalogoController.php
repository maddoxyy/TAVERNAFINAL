<?php

namespace App\Http\Controllers;

use App\Models\Catalogo;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CatalogoController extends Controller
{
    public function index()
    {
        $catalogos = Catalogo::all();
        foreach($catalogos as $p){
            $p['imagem'] = asset($p['imagem']);
        }
        return response()->json($catalogos);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
        ]);

        $catalogo = new Catalogo();

         

      
            if ($request->hasFile('imagem')) {

                $request->validate([
                    'imagem' => 'image|mimes:jpeg,png,jpg,gif|max:8048'
                ]);

                $nomeOriginal = $request->file('imagem')->getClientOriginalName();

                $nomeFinal = time() . '_' . preg_replace('/\s+/', '_', $nomeOriginal);

                $request->file('imagem')->move(public_path('imagens_itens'), $nomeFinal);


                $catalogo->imagem = 'imagens_itens/'.$nomeFinal;
            }

            $catalogo->nome = $request->nome;

            $catalogo->save();

            $data = [
                "id" => $catalogo->id,
                "success" =>'s',
                'data' => $catalogo
            ];

        return response()->json($data, 200);
    }

    public function show($id)
    {
        $catalogo = Catalogo::with('produtos')->findOrFail($id);
        return response()->json($catalogo);
    }

    public function update(Request $request, $id)
    {
        $catalogo = Catalogo::findOrFail($id);

        $request->validate([
            'nome' => 'sometimes|required|string|max:255',
            'imagem' => 'nullable|string'
        ]);

        $catalogo->update($request->all());

        return response()->json($catalogo);
    }

    public function destroy($id)
    {
        $catalogo = Catalogo::findOrFail($id);
        $catalogo->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }

}