<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class UserController extends Controller {
 public function index(){return view('users.index',['rows'=>User::latest()->paginate(15)]);}
 public function create(){return view('users.form',['row'=>new User]);}
 public function store(Request $request){User::create($this->validated($request));return redirect()->route('usuarios.index')->with('ok','Usuario creado.');}
 public function edit(User $user){return view('users.form',['row'=>$user]);}
 public function update(Request $request,User $user){$data=$this->validated($request,$user);if($user->is(auth()->user())&&($data['role']!=='master'||!$data['active']))return back()->withErrors(['role'=>'No podés quitarte tu propio acceso Master.']);$user->update($data);return redirect()->route('usuarios.index')->with('ok','Usuario actualizado.');}
 public function destroy(User $user){if($user->is(auth()->user()))return back()->withErrors(['delete'=>'No podés eliminar tu propia cuenta.']);$user->delete();return back()->with('ok','Usuario eliminado.');}
 private function validated(Request $r,?User $user=null){$rules=['name'=>'required|string|max:255','ci'=>['required','string','max:30',Rule::unique('users','ci')->ignore($user?->id)],'role'=>'required|in:master,usuario','active'=>'required|boolean','password'=>[$user?'nullable':'required','string','min:4','confirmed']];$data=$r->validate($rules);if(empty($data['password']))unset($data['password']);return $data;}
}
