<?php

namespace App\Http\Controllers;

use App\Models\RegModel;
use Dotenv\Util\Regex;
use Illuminate\Http\Request;
use Symfony\Contracts\Service\Attribute\Required;

class RegController extends Controller
{
    public function regform(){
        return view('reg');
    }
    public function regadd(Request $request){

        $request->validate([
            'name' => 'required|regex:/^[a-zA-Z0-9]+$/|min:3',
            'age' => 'required|integer|min:18',
            'place' => 'required|regex:/^[a-zA-Z]+$/|min:3',
            'img' => 'required'
        ]);

        $name=$request->input('name');
        $age=$request->input('age');
        $place=$request->input('place');
        $image=$request->file('img');
        $fname=time().'.'.$image->getClientOriginalExtension();
        $image->move('images',$fname);
        $data=array('name'=>$name,'age'=>$age,'place'=>$place,'image'=>$fname);
        RegModel::create($data);
        return view('reg');

    }
    public function reget(){
        $data=RegModel::all();
        return view('regview',['res'=>$data]);
    }
    public function regdel($id){
        RegModel::where ('id',$id)->delete();
        return redirect('regview');

    }
    public function regedits($id){
        $data=RegModel::find($id);
        return view('regedit',['res'=>$data]);
    }

    public function regupd($id,Request $request){
        $name=$request->input('name');
        $age=$request->input('age');
        $place=$request->input('place');
        $image=$request->file('img');

        if($image){
            $fname=time().'.'.$image->getClientOriginalExtension();
            $image->move('images',$fname);
            $data=array('name'=>$name,'age'=>$age,'place'=>$place,'image'=>$fname);

        }
        else{
            $data=array('name'=>$name,'age'=>$age,'place'=>$place);
        }
        RegModel::where('id',$id)->update($data);
        return redirect('regview');
    }

}
