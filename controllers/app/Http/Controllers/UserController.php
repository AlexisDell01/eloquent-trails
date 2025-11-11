<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        //Eloquent
      $users = User::all(); //Podemos escribir las condiciones para traernos los datos
    //  $user = DB::table('users')->select('name','age')->get();  Opcion Mixta mezcla ORM y Sentencias SQL
      /*$age=30;
        $users=DB::select(DB::raw("SELECT * FROM users WHERE age= '$age' ")); */
        return view('user.index',compact('users'));  //compact('users') = ['users'=>$users]
    }
    
    public function create()
    {

    //  DB::insert(DB::raw("INSERT INTO users VALUES('')")); Sentencia Sql
    //  DB::table('users')->insert('email' => 'john.doe@example.com'); Opcion Mixta 
 
    // ]);

    //Eloquent
    
        $user = new User;
        $user->name = 'John Doe';
        $user->email = 'john.doe@example.com';
        $user->password = Hash::make('123456');
        $user->age = 18;
        $user->address = '123 Main St';
        $user->zip_code = 12345;
        $user->save();

        User::create([
            'name' => 'Juan Doe',
            'email' => 'juan.doe@example.com',
            'password' => Hash::make('44545'),
            'age' => 22,
            'address' => '123 123 Stasdasd',
            'zip_code' => 7851,
        ]);

        User::create([
            'name' => 'Alexis Deell',
            'email' => 'alex.doe@example.com',
            'password' => Hash::make('32443'),
            'age' => 24,
            'address' => '18 de mayo St',
            'zip_code' => 12345,
        ]);

        return redirect()->route('user.index');
    }
}
