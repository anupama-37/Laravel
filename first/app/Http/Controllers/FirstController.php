<?php

namespace App\Http\Controllers;

use App\Models\regmodel;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class FirstController extends Controller
{
    public function sample(){
        return view('first');
    }

    public function sample1(){
        return view('second');
    }
    public function adds(Request $request){

        $request->validate([
            'name'=>'required|regex:/^[a-z0-9]+$/|min:5'
        ],
        [
        'name.required'=>'the name is really required',
        'name.min'=>'minimum 5 is needed'
    ]
    );


        $name=$request->input('name');
        $data=array('name'=>$name);
        regmodel::create($data);
        return redirect('second');
    }
 
    public function gets(){
        $data=regmodel::all();
        return view('view',['res'=>$data]);
    }
    public function del($id){
        regmodel::where('id',$id)->delete();
        return redirect('view');
    }

    public function edits($id){
        $data=regmodel::find($id);
        return view('edit', ['res' => $data]);
    }
    public function upd($id,Request $request){
        $name=$request->input('name');
        $data=array('name'=>$name);
        regmodel::where('id',$id)->update($data);
        return redirect('view');

    }

  
    
}

