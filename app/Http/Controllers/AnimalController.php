<?php

namespace App\Http\Controllers;

use App\Http\Requests\AnimalRequest;
use App\Models\Animal;
use Illuminate\Http\Request;

class AnimalController extends Controller
{
    public function index(){
        $animais = Animal::all();

        return view('animais/index', compact('animais'));
    }

    public function create(){
        return view('animais/create');
    }

    public function store(AnimalRequest $request){
        Animal::create($request->except('_token'));

        return redirect()->route('animals.index')->with('success', 'Animal cadastrado com sucesso!');
    }

    public function delete(string $id){
        if(!$animal = Animal::find($id)){
            return redirect()->back()->with('message', 'Animal não encontrado para exclusão.');
        }

        $animal->delete();
        return redirect()->route('animals.index')->with('success', 'Animal removido com sucesso!');
    }

    public function edit(string $id){
        if(!$animal = Animal::find($id)){
            return redirect()->back()->with('message', 'Animal não encontrado.');
        }

        return view('animais/edit', compact('animal'));
    }

    public function update(Request $request, string $id){
        if(!$animal = Animal::find($id)){
            return redirect()->back()->with('message', 'Animal não encontrado.');
        }

        $animal->update($request->all());
        return redirect()->route('animals.index')->with('success', 'Animal atualizado com sucesso!');
    }
}
