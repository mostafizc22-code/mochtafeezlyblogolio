<?php
namespace App\Http\Controllers\Frontpage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\User;    

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        return view('frontpages.profile.dashboard', compact('user'));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('frontpages.profile.edit', compact('user'));
    }

    public function update(Request $request)
{
    $user = Auth::user();

    $request->validate([
        'name' => 'required|string|max:255',
        'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
        'email' => ['required','string','email','max:255', Rule::unique('users')->ignore($user->id)],
        'phone' => 'nullable|string|max:20',
        'address' => 'nullable|string|max:255',
        'facebook' => 'nullable|url|max:255',
        'twitter' => 'nullable|url|max:255',
        'linkedin' => 'nullable|url|max:255',
        'instagram' => 'nullable|url|max:255',
        'country' => 'nullable|string|max:100',
        'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    if ($request->hasFile('profile_image')) {
        $imageName = time().'.'.$request->profile_image->extension();  
        $request->profile_image->move(public_path('images/profiles'), $imageName);
        $user->profile_image = $imageName;
    }

    $user->name = $request->name;
    $user->username = $request->username;
    $user->email = $request->email;
    $user->phone = $request->phone;
    $user->address = $request->address;
    $user->facebook = $request->facebook;
    $user->twitter = $request->twitter;
    $user->linkedin = $request->linkedin;
    $user->instagram = $request->instagram;
    $user->country = $request->country;

    $user->save(); 

    return redirect()->route('profile.show')->with('success', 'Profile updated successfully.');
}


    public function changePasswordForm()
    {
        return view('frontpages.profile.changepassword');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|confirmed',
        ]);
        $user = Auth::user();
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password does not match.']);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->route('profile.change_password')->with('success', 'Password changed successfully.');
    }
}