<?php

namespace App\Http\Controllers\Profiles;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Profile;

class ProfileController extends Controller
{
  function index(){
$profiles=\App\Models\Profile::all();
return view('profile.profile',compact('profiles'));

  }
  function edit($id){
$profile=Profile::query()->findOrFail($id);
return view('profile.edit',compact('profile'));

  }
  public function update(Request $request)
{
    

  $request->validation([
    'name'=>'required',
    'phone'=>'required',
    'address'=>'required',
    'email'=>'required',
  ]);
  add( $request->all());
  $profile = Profile::query()->findOrFail($request->id);

  $profile->update([
   'phone'=>$request->phone,
'address'=>$request->address,
  ]);
 $user=User::query()->findOrFail($profile->user_id);
 $user->update([
'name'=>$request->name,
'email'=>$request->email,
 ]);

 return redirect()->rout('project3.profiles.index')
}

}
