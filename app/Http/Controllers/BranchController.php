<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BranchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $branches=Branch::all();
        return response()->json([
            'status'=>'success',
            'branches'=>$branches
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $branch = new Branch();
            $branch->name = $request->name;
            $branch->boss = $request->boss;
            $branch->trName = $request->trName;
            $branch->save();
            DB::commit();
            return response()->json([
                'status'=> 'success',
                'branch'=>$branch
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
    public function show(Branch $branch)
    {
         
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Branch $branch)
    {
        DB::beginTransaction();
        try {
            $branch = Branch::findorfail($branch->id);
            $branch->name = $request->name;
            $branch->boss = $request->boss;
            $branch->trName = $request->trName;
            $branch->save();

            DB::commit();
            return response()->json([
                'status'=> 'success',
                'branch'=>$branch
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status'=> 'error',
            ]);  
        }
    }

   
    public function destroy(Branch $branch)
    {
        $branch->delete();
        return response()->json([
            'status'=> 'success',
        ]);
    }
}
