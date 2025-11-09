<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\TourRequest;
use Illuminate\Support\Facades\DB;

class TourController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tours = Tour::where('branch_id',Auth::user()->branch_id)->orderBy('created_at', 'desc')->get();
        return response()->json([
            'status'=>'success',
            'tours'=>$tours
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TourRequest $request)
    {
        DB::beginTransaction();
        try {
            $tour = new Tour();
            $tour->description = $request->description;
            $tour->date = $request->date;
            $tour->branch_id = Auth::user()->branch_id;

            $tour->save();
            DB::commit();
            return response()->json([
                'status'=> 'success',
                'tour'=>$tour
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
    public function show(Tour $tour)
    {
        return response()->json([
            'status'=> 'success',
            'tour'=>$tour
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TourRequest $request, Tour $tour)
    {
        DB::beginTransaction();
        try {
            $tour = Tour::findorfail($tour->id);
            $tour->description = $request->description;
            $tour->date = $request->date;
            $tour->save();

            DB::commit();
            return response()->json([
                'status'=> 'success',
                'tour'=>$tour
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
    public function destroy(Tour $tour)
    {
        $tour->delete();
        return response()->json([
            'status'=> 'success',
        ]);
    }
}
