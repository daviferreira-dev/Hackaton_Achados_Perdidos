<?php


namespace App\Http\Controllers;

use App\Models\cadastro;
use Illuminate\Http\Request;

class cadastroController extends Controller
{
    public function index()
    {
        $cadastros = cadastro::all();
        return view('cadastro', compact('cadastros'));
    }

    public function store(Request $request)
    {
        $cadastro = new Cadastro();
        $cadastro->nome = $request->nome;
        $cadastro->email = $request->email;
        $cadastro->save();

        return redirect()->back()->with('success', 'Cadastro salvo com sucesso!');
    }

    protected $baseUrl;
    
}
