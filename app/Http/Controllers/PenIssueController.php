<?php

namespace App\Http\Controllers;

use App\Models\penIssue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class PenIssueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penIssues = penIssue::where('branch_id',Auth::user()->branch_id)->orderBy('created_at', 'desc')->get();
        return response()->json([
            'status'=>'success',
            'penIssues'=>$penIssues
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $penIssue = new penIssue();
            
            $penIssue->description = $request->description;
            $penIssue->date = $request->date;
            $penIssue->branch_id = Auth::user()->branch_id;

            $penIssue->save();
            DB::commit();
            return response()->json([
                'status'=> 'success',
                'penIssue'=>$penIssue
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
    public function show(penIssue $penIssue)
    {
        return response()->json([
            'status'=> 'success',
            'penIssue'=>$penIssue
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, penIssue $penIssue)
    {
        DB::beginTransaction();
        try {
            $penIssue = penIssue::findorfail($penIssue->id);
            $penIssue->description = $request->description;
            $penIssue->date = $request->date;
            $penIssue->save();

            DB::commit();
            return response()->json([
                'status'=> 'success',
                'penIssue'=>$penIssue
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
    public function destroy(penIssue $penIssue)
    {
        $penIssue->delete();
        return response()->json([
            'status'=> 'success',
        ]);
    }
}
