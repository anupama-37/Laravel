<?php

namespace App\Http\Controllers;

use App\Models\stdmodel;
use App\Models\detmodel;
use Illuminate\Http\Request;

class regcontroller extends Controller
{
    public function regform(){
        return view('reg');
    }

    public function regadd(Request $request){
        $name=$request->input('name');
        $attendance=$request->input('att');
        $data1=array('name'=>$name);
        $sid=stdmodel::insertGetId($data1);
        $data2=array('sid'=>$sid,'attendance'=>$attendance);
        detmodel::create($data2);
        return view('reg');

    }
    public function gets(){
        $data=stdmodel::join('details_tb','student_tb.id','=','details_tb.sid')->select(
            'student_tb.id as studid',
            'student_tb.name',
            'details_tb.attendance'
        )->get();
        return view('views',['res'=>$data]);
    }


    public function dele($id){
        detmodel::where('sid',$id)->delete();
        stdmodel::where('id',$id)->delete();
        return redirect('views');
    }

    public function edits($id){
        $data=stdmodel::find($id);
        $data2=detmodel::where('sid',$id)->first();
        return view('edit',['res'=>$data,'res2'=>$data2]);
    }

    public function upd($id,Request $request){
        $name=$request->input('name');
        $attendance=$request->input('att');
        $data1=array('name'=>$name);
        $data2=array('attendance'=>$attendance);
        stdmodel::where('id',$id)->update($data1);
        detmodel::where('sid',$id)->update($data2);
        return redirect('views');
    }
}



