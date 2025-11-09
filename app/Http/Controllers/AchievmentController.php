<?php

namespace App\Http\Controllers;

use App\Models\Achievment;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\AchievmentRequest;
use Illuminate\Support\Facades\DB;

class AchievmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $achievments = Achievment::where('branch_id',  Auth::user()->branch_id)
        ->orderBy('created_at', 'desc')
        ->get();
        return response()->json([
        'status' => 'success',
        'achievments' => $achievments
       ]);    
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AchievmentRequest $request)
    {
        DB::beginTransaction();
        try {
            $achievment = new Achievment();
            $achievment->description = $request->description;
            $achievment->date = $request->date;
            $achievment->branch_id = Auth::user()->branch_id;

            $achievment->save();
            DB::commit();
            return response()->json([
                'status'=> 'success',
                'achievment'=>$achievment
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
    public function show(Achievment $achievment)
    {
        return response()->json([
            'status'=> 'success',
            'achievment'=>$achievment
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AchievmentRequest $request, Achievment $achievment)
    {
        DB::beginTransaction();
        try {
            $achievment = Achievment::findorfail($achievment->id);
            $achievment->description = $request->description;
            $achievment->date = $request->date;
            $achievment->save();

            DB::commit();
            return response()->json([
                'status'=> 'success',
                'achievment'=>$achievment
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
    public function destroy(Achievment $achievment)
    {
        $achievment->delete();
        return response()->json([
            'status'=> 'success',
        ]);
    }
}
