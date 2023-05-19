<?php

namespace App\Http\Controllers;

use App\Models\Style;
use Illuminate\Http\Request;

class StyleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $styles = Style::orderBy('created_at', 'desc')->get();
        return view('styles.index', compact('styles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('styles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $style = new Style();
        $style->name = $request->get("name");
        $style->description = $request->get("description");
        $style->origin_date = $request->get("origin_date");
        $style->musical_instruments = $request->get("musical_instruments");
        $style->origins = $request->get("origins");
        $style->save();
        return redirect()->route('styles.index')->with('success', 'Style created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $style = Style::findOrFail($id);
        return view('styles.show', compact('style'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Style $style)
    {
        return view('styles.edit', ['style'=>$style]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $styleid)
    {
        // Find the style by ID
        $style = Style::findOrFail($styleid);

        // Validate the request data
        $validatedData = $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
            'origin_date' => 'required|string',
            // Add more validation rules for other fields
        ]);

        // Update the style with the validated data
        $style->update($validatedData);

        // Optionally, you can redirect the user to a specific page after the update
        return redirect()->route('styles.index')->with('success', 'Style updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Style $style)
    {
        $style = Style::findOrFail($style->id);
        $style->delete();
        $styles = Style::orderBy('created_at', 'desc')->get();
        return redirect()->route('styles.index')
            ->with('success', 'Style deleted successfully.');
    }
}
