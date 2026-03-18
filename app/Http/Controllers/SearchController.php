<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SearchService;

class SearchController extends Controller
{
    protected $searchService;

    public function __construct(SearchService $searchService)
    {
        $this->searchService = $searchService;
    }

   public function index()
    {
        return view('search', [
            'check_in' => now()->format('Y-m-d'),
            'check_out' => now()->addDay()->format('Y-m-d'),
            'guests' => 1,
            'meal_plan' => 'room_only'
        ]);
    }

    public function search(Request $request)
    {
        $request->validate([
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|max:3',
            'meal_plan' => 'required|in:room_only,breakfast'
        ]);

        $results = $this->searchService->search(
            $request->check_in,
            $request->check_out,
            $request->guests,
            $request->meal_plan
        );

        return view('search', [
            'results' => $results,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'guests' => $request->guests,
            'meal_plan' => $request->meal_plan
        ]);
    }
}