<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Achievment;
use App\Models\Issue;
use App\Models\Tour;
use App\Models\Visit;


class DocumentController extends Controller
{

    private function generateEightDigitId(): string
    {
        return (string) random_int(10000000, 99999999);
    }
    /**
     * Display a listing of the resource.
     */

    public function index()
    {

        $achievments = Achievment::whereMonth('created_at', Carbon::now()->month)
                                ->whereYear('created_at', Carbon::now()->year)
                                ->where('branch_id',Auth::user()->branch_id)->get();

        $issues = Issue::whereMonth('created_at', Carbon::now()->month)
                                 ->whereYear('created_at', Carbon::now()->year)
                                 ->where('branch_id',Auth::user()->branch_id)->get();


        $tours = Tour::whereMonth('created_at', Carbon::now()->month)
                                 ->whereYear('created_at', Carbon::now()->year)
                                 ->where('branch_id',Auth::user()->branch_id)->get();


         $visits = Visit::whereMonth('created_at', Carbon::now()->month)
                                 ->whereYear('created_at', Carbon::now()->year)
                                 ->where('branch_id',Auth::user()->branch_id)->get();

        $pen_issues = penIssue::whereMonth('created_at', Carbon::now()->month)
                                 ->whereYear('created_at', Carbon::now()->year)
                                 ->where('branch_id',Auth::user()->branch_id)->get();



        return response()->json([
            'achievments' => $achievments,
            'issues' => $issues,
            'tours' => $tours,
            'visits' => $visits,
            'pen_issues' => $pen_issues,

        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {


      

    }

    /**
     * Display the specified resource.
     */
    public function show(Document $document)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Document $document)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Document $document)
    {
        //
    }
}
