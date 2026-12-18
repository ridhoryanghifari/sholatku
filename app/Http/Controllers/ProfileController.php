<?php


namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\ProfileSetting;
use Illuminate\Support\Facades\Auth;


class ProfileController extends Controller
{
public function index()
{
$user = Auth::user();
$settings = null;
if ($user) {
$settings = ProfileSetting::firstOrCreate(
['user_id' => $user->id],
[
'language' => 'id'
]
);
}
return view('profile.index', compact('settings','user'));
}


public function update(Request $request)
{
$user = Auth::user();
$data = $request->validate([
'location_label' => 'nullable|string|max:255',
'location_lat' => 'nullable|numeric',
'location_lon' => 'nullable|numeric',
'adzan_audio' => 'nullable|string|max:255',
'adzan_volume' => 'nullable|integer|min:0|max:100',
'adzan_auto' => 'sometimes|boolean',
'notifications' => 'nullable|array',
'theme' => 'required|string|in:auto,dark,light',
'calculation_method' => 'required|string',
'madhab' => 'required|string|in:syafii,hanafi',
'language' => 'required|string|in:id,en,ar',
]);


if ($user) {
$settings = ProfileSetting::firstOrNew(['user_id' => $user->id]);
$settings->fill($data);
// ensure notifications saved as array
if ($request->has('notifications')) $settings->notifications = $request->input('notifications');
$settings->save();


return response()->json(['success' => true, 'data' => $settings]);
}


// if guest -> tell client to save in localStorage
return response()->json(['success' => false, 'guest' => true]);
}
}