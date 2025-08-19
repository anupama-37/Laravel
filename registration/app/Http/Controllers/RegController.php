<?php

namespace App\Http\Controllers;

use App\Models\regmodel;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class RegController extends Controller
{
    public function reg(){
        return view('reg');
    }
    public function adds(Request $request){
        $name=$request->input('name');
        $age=$request->input('age');
        $gender=$request->input('gender');
        $place=$request->input('place');
        $salary=$request->input('salary');
        $data=array('name'=>$name,'age'=>$age,'gender'=>$gender,'place'=>$place,'salary'=>$salary);
        regmodel::create($data);
        return redirect('reg');
        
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
        return view('edit',['res'=>$data]);
    }
    public function upd($id,Request $request){
        $name=$request->input('name');
        $age=$request->input('age');
        $gender=$request->input('gender');
        $place=$request->input('place');
        $salary=$request->input('salary');
        $data=array('name'=>$name,'age'=>$age,'gender'=>$gender,'place'=>$place,'salary'=>$salary);
        regmodel::where('id',$id)->update($data);
        return redirect('view');

    }
}
