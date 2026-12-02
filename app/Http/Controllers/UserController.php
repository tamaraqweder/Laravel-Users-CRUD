<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index(){
        $users=User::all();
        //dd($users);

        return view('user.index',compact('users'));


    }


    //بناء فنكشن ال create
    //////////////////////////////////////////
    public function create(){

        return view('user.creatUser');

    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed'

        ]);

        $user=new User();

        $user->name=$request->name;
        $user->email=$request->email;
        $user->password=Hash::make($request->password);

        $user->save();
        return redirect('/');



         
    }


    //update 
    public function edit($id)
    {
        $user=User::find($id);
        return view('user.editUser',compact('user'));
        
    }

    public function update(Request $request,$id){
        $request->validate([
             'name' => 'required',
            'email' => 'required|email|unique:users,email,' .$id ,
            'password' => 'nullable|min:8|confirmed'
        ]);

        $user = User::findOrFail($id);
        $user->name=$request->name;
        $user->email=$request->email;
        if($request->filled('password')){
            $user->password=Hash::make($request->password);
        }

        $user->save();
        return redirect('/');



    }


   public function destroy($id){
    $user=User::findOrFail($id);
    $user->delete();
        return redirect('/');




   }
}