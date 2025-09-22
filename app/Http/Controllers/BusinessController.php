<?php

namespace App\Http\Controllers;

use App\Models\Business;
use Illuminate\Http\Request;

class BusinessController extends Controller
{
    public function index()
    {
        return response()->json(Business::all());
    }

    public function store(Request $request)
    {
        $business = Business::create($request->all());
        return response()->json($business, 201);
    }

    public function show(Business $business)
    {
        return response()->json($business);
    }

    public function update(Request $request, Business $business)
    {
        $business->update($request->all());
        return response()->json($business);
    }

    public function destroy(Business $business)
    {
        $business->delete();
        return response()->json(null, 204);
    }
}
