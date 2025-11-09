<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\IssueRequest;
use Illuminate\Support\Facades\DB;

class IssueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $issues = Issue::where('branch_id',Auth::user()->branch_id)->orderBy('created_at', 'desc')->get();
        return response()->json([
            'status'=>'success',
            'issues'=>$issues
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(IssueRequest $request)
    {
        DB::beginTransaction();
        try {
            $issue = new Issue();
            
            $issue->description = $request->description;
            $issue->date = $request->date;
            $issue->branch_id = Auth::user()->branch_id;

            $issue->save();
            DB::commit();
            return response()->json([
                'status'=> 'success',
                'issue'=>$issue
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
    public function show(Issue $issue)
    {
        return response()->json([
            'status'=> 'success',
            'issue'=>$issue
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(IssueRequest $request, Issue $issue)
    {
        DB::beginTransaction();
        try {
            $issue = Issue::findorfail($issue->id);
            $issue->description = $request->description;
            $issue->date = $request->date;
            $issue->save();

            DB::commit();
            return response()->json([
                'status'=> 'success',
                'issue'=>$issue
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
    public function destroy(Issue $issue)
    {
        $issue->delete();
        return response()->json([
            'status'=> 'success',
        ]);
    }
}
