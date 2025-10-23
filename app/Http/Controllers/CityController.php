<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CityController extends Controller
{
    public function index()
    {
        $city = City::with('city')->orderByDesc('created_at')->paginate(10);
        return view('city.index', compact('city'));
    }


    public function create()
    {
        return view('city.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:2|max:255',
        ]);

        City::create($request->all());
        return back()->with('success', 'City added successfully');

    }


    public function show(City $city)
    {
        return view('city.show', compact('city'));

    }

    public function edit(City $city)
    {
        return view('city.edit', compact('city'));
    }

    public function update(Request $request, City $city)
    {
        $request->validate([
            'name' => 'required|string|min:2|max:255',
 
        ]);

        $city->update($request->all());
        return redirect()->route('city.index')->with('success', 'City updated successfully');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(City $city)
    {
        $city->delete();

        return redirect()->route('city.index')->with('success', 'City deleted successfully');

    }
}
