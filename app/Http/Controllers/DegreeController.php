<?php

namespace App\Http\Controllers;

use App\Models\Degree;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class DegreeController extends Controller
{
    public function index()
    {
        $degree = Degree::paginate(2);

        return view('degree.index')->with('degree', $degree);
    }

    public function create()
    {
        return view('degree.add_degree');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'degree_title' => 'required|string|max:255|unique:degrees,degree_title',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        Degree::create([
            'degree_title' => $request->input('degree_title'),
        ]);

        $msg = "Degree added!";
        Log::info($msg);
        Log::notice($msg);
        Log::warning($msg);
        Log::error($msg);
        Log::emergency($msg);
        Log::alert($msg);
        Log::critical($msg);

        return response()->json([
            'success' => true,
            'message' => 'Degree added successfully!',
            'redirect' => route('degree.index'),
        ]);
    }

    public function show(string $id)
    {
        $degree = Degree::findOrFail($id);

        return view('degree.showDegreeDetails')->with('degree', $degree);
    }

    public function edit(string $id)
    {
        $degree = Degree::findOrFail($id);

        return view('degree.edit_degree')->with('degree', $degree);
    }

    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'degree_title' => 'required|string|max:255|unique:degrees,degree_title,' . $id,
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $degree = Degree::findOrFail($id);

        $degree->update([
            'degree_title' => $request->input('degree_title'),
        ]);

        $msg = "Degree updated!";
        Log::info($msg);
        Log::notice($msg);
        Log::warning($msg);
        Log::error($msg);
        Log::emergency($msg);
        Log::alert($msg);
        Log::critical($msg);

        return response()->json([
            'success' => true,
            'message' => 'Degree updated successfully!',
            'redirect' => route('degree.index'),
        ]);
    }

    public function destroy(Request $request, string $id)
    {
        Degree::destroy($id);

        $msg = "Degree deleted!";
        Log::info($msg);
        Log::notice($msg);
        Log::warning($msg);
        Log::error($msg);
        Log::emergency($msg);
        Log::alert($msg);
        Log::critical($msg);

        return response()->json([
            'success' => true,
            'message' => 'Degree deleted successfully!',
        ]);
    }
}
