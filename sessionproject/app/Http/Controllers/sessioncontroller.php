<?php

namespace App\Http\Controllers;

use App\Models\sessionmodel;
use Illuminate\Http\Request;

class sessioncontroller extends Controller
{
    public function formreg(){
        return view('reg');
    }
    public function adds(Request $request){
        $request->validate([
            'name' => 'required',
            'gender' => 'required',
            'dob' => 'required',
            'attendance' => 'required',
            
        ]);


        $name=$request->input('name');
        $gender=$request->input('gender');
        $dob=$request->input('dob');
        $attendance=$request->input('attendance');
        $data=array('name'=>$name,'gender'=>$gender,'dob'=>$dob,'attendance'=>$attendance);
        sessionmodel::create($data);
        $request->session()->put("name",$name);
        return redirect('reg');
    }

    public function views(Request $request){
         $data=sessionmodel::all();
         $request->session()->get("name");
        return view('view',['res'=>$data]);
    }
    public function dele($id){
        sessionmodel::where('id',$id)->delete();
        return redirect('view');
    }
    public function edits($id){
        $data=sessionmodel::find($id);
        return view('edits',['res'=>$data]);
    }
     public function upd($id,Request $request){
        $name=$request->input('name');
        $gender=$request->input('gender');
        $dob=$request->input('dob');
        $attendance=$request->input('attendance');
        $data=array('name'=>$name,'gender'=>$gender,'dob'=>$dob,'attendance'=>$attendance);
        sessionmodel::where('id',$id)->update($data);
        return redirect('view');

    }
}
