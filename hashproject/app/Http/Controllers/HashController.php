<?php

namespace App\Http\Controllers;

use App\Models\hashmodel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class HashController extends Controller
{
    public function reghash(){
        return view('reg');
    }

    public function addhash(Request $request){
        $name=$request->input('name');
        $email=$request->input('email');
        $password=$request->input('password');
        $hash=Hash::make($password);
        $data=array('name'=>$name,'email'=>$email,'password'=>$hash);
        hashmodel::create($data);
        return redirect('reg');
    }
    public function logview(){
        return view('log');
    }

    public function logs(Request $request){
        $email=$request->input('email');
        $password=$request->input('password');
        
        $data=hashmodel::where('email',$email)->first();

        if($data){
           if(Hash::check($password,$data->password)){
          $request->session()->put("name",$data->name);
            return redirect('home');

           } else{
                return redirect('log');
           }

    }
}
public function home(){
    return view('home');
}
}
