<?php

namespace App\Http\Controllers;

use App\Models\Office;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OfficeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $offices = Office::all();
        return response()->json([
            'status'=> 'success',
            'offices'=>$offices
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $office = new Office();
            $office->name = $request->name;
            $office->save();
            DB::commit();
            return response()->json([
                'status'=> 'success',
                'office'=>$office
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
    public function show(Office $office)
    {
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Office $office)
    {
        DB::beginTransaction();
        try {
            $office = Office::findorfail($office->id);
            $office->name = $request->name;
            $office->save();

            DB::commit();
            return response()->json([
                'status'=> 'success',
                'office'=>$office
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
    public function destroy(Office $office)
    {
        $office->delete();
        return response()->json([
            'status'=> 'success',
        ]);
    }
}
