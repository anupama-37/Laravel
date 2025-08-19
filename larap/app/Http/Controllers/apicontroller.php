<?php

namespace App\Http\Controllers;

use App\Models\apimodel;
use Illuminate\Http\Request;

class apicontroller extends Controller

{
    public function adds(Request $request){
        $name=$request->input('name');
        $age=$request->input('age');
        $data=array('name'=>$name,'age'=>$age);
        apimodel::create($data);
        return response()->json("successfull!!");
    }
    public function gets(){
        $data=apimodel::all();
        return response()->json($data);
    }

    public function getdata($id){
        $data=apimodel::find($id);
        return response()->json($data);
    }
    public function edits(Request $request, $id){
        $name=$request->input('name');
        $age=$request->input('age');
        $data=array('name'=>$name,'age'=>$age);
        apimodel::where('id',$id)->update($data);
        return response()->json($data);
    }
    public function dele($id){
        apimodel::where('id',$id)->delete();
        return response()->json("Deleted");
    }
    
}
