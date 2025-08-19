<?php

namespace App\Http\Controllers;

use App\Models\ajmodel;
use Illuminate\Http\Request;

class ajcontroller extends Controller
{
    public function reg(){
        return view('ajreg');
    }
    
    public function adds(Request $request){
        $name=$request->input('name');
        $age=$request->input('age');
        $place=$request->input('place');

        $data=array('name'=>$name,'age'=>$age,'place'=>$place);
        ajmodel::create($data);
        return view('ajreg');
    }

    public function views(){
        return view('ajview');
    }

    public function ajj(){
        $data=ajmodel::all();
        return response()->json($data);
    }

    public function dele($id){
        ajmodel::where('id',$id)->delete();
        return redirect('ajview');
    }

    public function edits($id){
        $data=ajmodel::find($id);
        return view('ajedit',['res'=>$data]);
    }
    public function update($id,Request $request){
        $name=$request->input('name');
        $age=$request->input('age');
        $place=$request->input('place');
        $data=array('name'=>$name,'age'=>$age,'place'=>$place);
        ajmodel::where('id',$id)->update($data);
        return redirect('ajview');
    }
}
