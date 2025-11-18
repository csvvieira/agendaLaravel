<?php

namespace App\Http\Controllers;

use App\Models\registroModel;
use Illuminate\Http\Request;

class registroController extends Controller
{
    public function paginaInicial(){
        return view('paginas.index');
    }//Fim da pagina inicial

    public function cad(){
        return view('paginas.cadastrar');
    }//Fim do método para direcionar á página cadastrar

    public function inserir(Request $request){
        $data = $request->input('dataEvento');//Coletando a data
        $descricao = $request->input('descricao');//Coletando a descrição
        //Chamar a model = Ela vai inserir os dados no banco= mandar o comando
        $model = new registroModel();
        $model->dataEvento = $data;
        $model->descricao = $descricao;
        //Efetivar a inserção no banco
        $model->save();
        //Depois de cadastrar permanece na pagina vazia ou vai para outra página
        return redirect('/cadastrar');
    }//Fim do método inserir

    public function consultar(){
        $ids = registroModel::all();
        return view('paginas.consultar', compact('ids'));
    }//Fim do Consultar
}//Fim da classe model


