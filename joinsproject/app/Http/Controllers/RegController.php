<?php

namespace App\Http\Controllers;

use App\Models\stdmodel;
use App\Models\detmodel;
use Illuminate\Http\Request;

class RegController extends Controller
{
    public function reg(){
        return view('reg');
    }

    public function adds(Request $request){
        $name=$request->input('name');
        $age=$request->input('age');
        $place=$request->input('place');
        $english=$request->input('english');
        $maths=$request->input('maths');

        $data1=array('name'=>$name,'age'=>$age,'place'=>$place);
        $sid=stdmodel::insertGetId($data1);
        $data2=array('sid'=>$sid,'english'=>$english,'maths'=>$maths);
        detmodel::create($data2);
        return view('reg');
    }

    public function gets(){
        $data=stdmodel::join('details_tb','student_tb.id','=','details_tb.sid')->select(
            'student_tb.id as studid',
            'student_tb.name',
            'student_tb.age',
            'student_tb.place',
            'details_tb.english',
            'details_tb.maths'
        )->get();
        return view('views',['res'=>$data]);
    }

    public function dele($id){
        detmodel::where('sid',$id)->delete();
        stdmodel::where('id',$id)->delete();
        return redirect('views');
    }
    public function edits($id){
        $data1=stdmodel::find($id);
        $data2=detmodel::where('sid',$id)->first();
        return view('edit',['res'=>$data1,'res2'=>$data2]);
    }
    public function upd($id,Request $request){
        $name=$request->input('name');
        $age=$request->input('age');
        $place=$request->input('place');
        $english=$request->input('english');
        $maths=$request->input('maths');

        $data1=array('name'=>$name,'age'=>$age,'place'=>$place);
        $data2=array('english'=>$english,'maths'=>$maths);
        stdmodel::where('id',$id)->update($data1);
        detmodel::where('sid',$id)->update($data2);
        return redirect('views');
    }
}
