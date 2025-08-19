<?php

namespace App\Http\Controllers;

use App\Models\AppModel;
use Illuminate\Http\Request;

class AppController extends Controller
{
    public function regpage(){
        return view('reg');
    }
    public function regadd(Request $request){
        $name=$request->input('name');
        $age=$request->input('age');
        $place=$request->input('place');
        $phone=$request->input('phone');
        $email=$request->input('email');
        $password=$request->input('password');
        $data=array('name'=>$name,'age'=>$age,'place'=>$place,'phone'=>$phone,'email'=>$email,'password'=>$password);
        AppModel::create($data);
        return redirect('reg');
    }
    public function logpage(){
        return view('userlog');
    }
    public function logadd(Request $request){
        $email=$request->input('email');
        $password=$request->input('password');

        $user= AppModel::where('email',$email)->where('password',$password)->first();
        if($user){
            return view('users');
        }
        else{
             return back()->with('error', 'Invalid email or password');
        }
    }
    public function userspage(){
        return view('users');
    }
    public function usersview(){
        $data=AppModel::all();
        return view('users',['res'=>$data]);
    }
    public function userdele($id){
        AppModel::where('id',$id)->delete();
        return redirect('users');
    }
    public function editpage($id){
        $data=AppModel::find($id);
        return view('useredit',['res'=>$data]);
    }
    public function useredit($id,Request $request){
        $name=$request->input('name');
        $age=$request->input('age');
        $place=$request->input('place');
        $phone=$request->input('phone');
        $email=$request->input('email');
        $password=$request->input('password');
        $data=array('name'=>$name,'age'=>$age,'place'=>$place,'phone'=>$phone,'email'=>$email,'password'=>$password);
        AppModel::where('id',$id)->update($data);
        return redirect('users');
    }
}
