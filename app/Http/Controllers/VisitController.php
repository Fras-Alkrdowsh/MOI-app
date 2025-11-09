<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\VisitRequest;
use Illuminate\Support\Facades\DB;

class VisitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $visits = Visit::where('branch_id',Auth::user()->branch_id)->orderBy('created_at', 'desc')->get();
        return response()->json([
            'status'=>'success',
            'visits'=>$visits
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(VisitRequest $request)
    {
        DB::beginTransaction();
        try {
            $visit = new Visit();
            
            $visit->description = $request->description;
            $visit->date = $request->date;
            $visit->branch_id = Auth::user()->branch_id;

            $visit->save();
            DB::commit();
            return response()->json([
                'status'=> 'success',
                'visit'=>$visit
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
    public function show(Visit $visit)
    {
        return response()->json([
            'status'=> 'success',
            'visit'=>$visit
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(VisitRequest $request, Visit $visit)
    {
        DB::beginTransaction();
        try {
            $visit = Visit::findorfail($visit->id);
            $visit->description = $request->description;
            $visit->date = $request->date;
            $visit->save();

            DB::commit();
            return response()->json([
                'status'=> 'success',
                'visit'=>$visit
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
    public function destroy(Visit $visit)
    {
        $visit->delete();
        return response()->json([
            'status'=> 'success',
        ]);
    }
}
