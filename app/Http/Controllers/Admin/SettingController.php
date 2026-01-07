<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Setting;
use Auth;
use Hash;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $setting = Setting::first();
        return view('admin.content.setting', compact('setting'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = User::where('id', Auth::user()->id)->first();
        $user->name = $request->username;
        $user->email = $request->email;
        $user->save();

        return response()->json('Updated');
    }

    public function passwordUpdate(Request $request)
    {
        $user = User::find(Auth::id());

        // Check current password
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'status' => 0,
                'msg' => 'Your current password is incorrect.'
            ]);
        }

        // Check confirm password
        if ($request->new_password !== $request->confirm_password) {
            return response()->json([
                'status' => 0,
                'msg' => 'New password and confirm password do not match.'
            ]);
        }

        // Update password
        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json([
            'status' => 1,
            'msg' => 'Password updated successfully!'
        ]);
    }
}
