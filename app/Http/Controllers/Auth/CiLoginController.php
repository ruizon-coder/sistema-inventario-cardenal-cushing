<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
class CiLoginController extends Controller {
 public function show(){return view('auth.ci-login');}
 public function login(Request $request){$data=$request->validate(['ci'=>'required|string','password'=>'required|string']);
  if(!Auth::attempt(['ci'=>$data['ci'],'password'=>$data['password'],'active'=>true]))throw ValidationException::withMessages(['ci'=>'Credenciales incorrectas o cuenta inactiva.']);
  $request->session()->regenerate();return redirect()->intended(route('dashboard'));}
 public function logout(Request $request){Auth::logout();$request->session()->invalidate();$request->session()->regenerateToken();return redirect()->route('login');}
}
