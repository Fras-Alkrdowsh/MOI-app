<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users=User::with('branch', 'office')->get();
        return response()->json([
            'status'=>'success',
            'users'=>$users
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->branch_id = $request->branch_id;
            $user->office_id = $request->office_id;
            $user->save();
            DB::commit();
            return response()->json([
                'status'=> 'success',
                'user'=>$user
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status'=> 'error',
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        DB::beginTransaction();
        try {
            $user = User::findorfail($user->id);
            $user->name = $request->name;
            $user->email = $request->email;
            $user->branch_id = $request->branch_id;
            $user->office_id = $request->office_id;

            $user->save();

            DB::commit();
            return response()->json([
                'status'=> 'success',
                'user'=>$user
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status'=> 'error',
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return response()->json([
            'status'=> 'success',
        ]);
    }

    public function update_password(Request $request, User $user)
    {
        $request->validate([
            'password' => 'required|string|min:6',
        ]);

        try {
            $user->update([
                'password' => Hash::make($request->password),
            ]);

            return response()->json([
                'status' => 'success',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
            ], 500);
        }
    }
}
