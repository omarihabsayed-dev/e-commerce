<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Division;
use App\Models\State;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function divisionsIndex()
    {
        $divisions = Division::latest()->get();

        return view('backend.shipping.view_divisions', compact('divisions'));
    }

    public function divisionsStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|unique:divisions,name',
        ]);

        Division::create([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.shipping.divisions.index')->with('success', 'Division added successfully.');
    }

    public function divisionsEdit(Division $division)
    {
        return view('backend.shipping.edit_divisions', compact('division'));
    }

    public function divisionsUpdate(Request $request, Division $division)
    {
        $validated = $request->validate([
            'name' => 'required|unique:divisions,name,'.$division->id,
        ]);

        $division->update([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.shipping.divisions.index')->with('success', 'Division updated successfully.');
    }

    public function divisionsDestroy(Division $division)
    {
        $division->delete();

        return redirect()->route('admin.shipping.divisions.index')->with('success', 'Division deleted successfully.');
    }

    public function districtsIndex()
    {
        $districts = District::with('division')->latest()->get();
        $divisions = Division::orderBy('name', 'asc')->get();

        return view('backend.shipping.view_districts', compact('districts', 'divisions'));
    }

    public function districtsStore(Request $request)
    {
        $validated = $request->validate([
            'division_id' => 'required|exists:divisions,id',
            'name' => 'required|unique:districts,name',
        ]);

        District::create([
            'division_id' => $request->division_id,
            'name' => $request->name,
        ]);

        return redirect()->route('admin.shipping.districts.index')->with('success', 'District added successfully.');
    }

    public function districtsEdit(District $district)
    {
        $divisions = Division::orderBy('name', 'asc')->get();

        return view('backend.shipping.edit_districts', compact('district', 'divisions'));
    }

    public function districtsUpdate(Request $request, District $district)
    {
        $validated = $request->validate([
            'division_id' => 'required|exists:divisions,id',
            'name' => 'required|unique:districts,name,'.$district->id,
        ]);

        $district->update([
            'division_id' => $request->division_id,
            'name' => $request->name,
        ]);

        return redirect()->route('admin.shipping.districts.index')->with('success', 'District updated successfully.');
    }

    public function districtsDestroy(District $district)
    {
        $district->delete();

        return redirect()->route('admin.shipping.districts.index')->with('success', 'District deleted successfully.');
    }

    public function statesIndex()
    {
        $states = State::with('district.division')->latest()->get();
        $divisions = Division::orderBy('name', 'asc')->get();
        $districts = District::orderBy('name', 'asc')->get();

        return view('backend.shipping.view_states', compact('states', 'divisions', 'districts'));
    }

    public function statesStore(Request $request)
    {
        $validated = $request->validate([
            'district_id' => 'required|exists:districts,id',
            'name' => 'required|unique:states,name',
        ]);

        State::create([
            'district_id' => $request->district_id,
            'name' => $request->name,
        ]);

        return redirect()->route('admin.shipping.states.index')->with('success', 'State added successfully.');
    }

    public function statesEdit(State $state)
    {
        $divisions = Division::orderBy('name', 'asc')->get();
        $districts = District::orderBy('name', 'asc')->get();

        return view('backend.shipping.edit_states', compact('state', 'divisions', 'districts'));
    }

    public function statesUpdate(Request $request, State $state)
    {
        $validated = $request->validate([
            'district_id' => 'required|exists:districts,id',
            'name' => 'required|unique:states,name,'.$state->id,
        ]);

        $state->update([
            'district_id' => $request->district_id,
            'name' => $request->name,
        ]);

        return redirect()->route('admin.shipping.states.index')->with('success', 'State updated successfully.');
    }

    public function statesDestroy(State $state)
    {
        $state->delete();

        return redirect()->route('admin.shipping.states.index')->with('success', 'State deleted successfully.');
    }
}
