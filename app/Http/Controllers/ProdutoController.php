<?php

namespace App\Http\Controllers;

use App\Models\Produto;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class ProdutoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        //
        return response()->json(Produto::all());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'preco' => 'required|numeric',
            'stock' => 'required|integer',
        ]);
        $produto = Produto::create($validated);
        return response()->json(['msg'=> 'Produto inserido com sucesso'], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Produto $produto)
    {

        //
        return response()->json($produto);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produto $produto)
    {
        
      $validator = Validator::make($request->all(), [
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'preco' => 'required|numeric',
            'stock' => 'required|numeric'
        ]);
        if ($validator->fails()) {
            return response()->json(['msg' => 'Erro de validação', 'errors' => $validator->errors()]);
        }
       $produto->update($request->all());
        return response()->json(['msg' => 'Produto actualizado com sucesso'], 200);
 
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $produto = Produto::find($id);
        if (empty($produto)){
           return response () -> json(['msg' => 'Produto não encontrado'], 404);
        }
        $produto->delete();
        return response () -> json(['msg' => 'Produto eliminado com sucesso'], 200);
    }
}
