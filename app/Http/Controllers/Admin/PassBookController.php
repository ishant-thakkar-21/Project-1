<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PassBookConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PassBookController extends Controller
{
    public function index()
    {
        $config = PassBookConfig::all();
        return view('admin.passbook.create', compact('config'));
    }

    public function configStore(Request $request)
    {
        $request_data = $request->all();
        $validator = Validator::make($request_data, [
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }

        PassBookConfig::create([
            'name' => $request->name,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'PassBook configuration saved successfully.'
        ]);
    }


    public function passbook()
    {
        $pasbookConfig = PassBookConfig::all();
        return view('admin.passbook.passbook', compact('pasbookConfig'));
    }
}
