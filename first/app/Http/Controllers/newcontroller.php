<?php

namespace App\Http\Controllers;

use App\Models\newmodel;
use App\Models\regmodel;
use Illuminate\Http\Request;

class newcontroller extends Controller
{
    public function new(){
        return view('new');
    }
    public function addss(Request $request){
        $name=$request->input('name');
        $file=$request->file('img');
        $fname=time().'.'.$file->getClientOriginalExtension();
        $file->move('images',$fname);
        $data=array('name'=>$name,'image'=>$fname);
        newmodel::create($data);
        return view('new');
    }
    public function gett(){
        $data=newmodel::all();
        return view('views',['res'=>$data]);

    }
    public function edt($id){
        $data=newmodel::find($id);
        return view('editt',['res'=>$data]);
    }
    public function updt($id,Request $request){
        $name=$request->input('name');
        $file=$request->file('image');
            if($file){
                $fname=time().'.'.$file->getClientOriginalExtension();
                $file->move('images',$fname);
                $data=array('name'=>$name,'image'=>$fname);
            }
            else{
                 $data=array('name'=>$name);
            }
            newmodel::where('id',$id)->update($data);
            return redirect('views');
    }
    public function dele($id){
        newmodel::where('id',$id)->delete();
        return redirect('views');
    }
}


        