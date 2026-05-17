<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Animal;

class animal_controller extends Controller
{
    public function insert(Request $request){
        $animal = new Animal();
        $animal->name = $request->name;
        $animal->type = $request->type;
        $animal->age = $request->age;
        $animal->save();
        return redirect('/');
        
    }
    public function select(){
        $animals = Animal::all();
        return view('select',compact('animals'));
    }
    public function remove($id){
        $animal = Animal::find($id);
        if (!$animal) {
            return redirect("/")->with('no','animal not exist');
        }
        $animal->delete();
        return redirect("/")->with('ok','animal deleted');
    }
    public function update($id){
        $animal = Animal::find($id);
        return view('update',compact('animal'));
    }
    public function edit(Request $request,$id){
        $animal = Animal::find($id);
        $animal->name = $request->name;
        $animal->type = $request->type;
        $animal->age = $request->age;
        $animal->save();
        return redirect("/")->with('update','Animal Updated');

    }
}
