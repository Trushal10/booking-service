<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CityRequest;
use App\Models\City;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CityController extends Controller
{
    public function index(Request $request)
    {
        $query = City::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->whereLike('name', "%$search%")
                ->orWhereLike('status', $search == 'active' ? 1 : ($search === 'inactive' ? 0 : null));
        }

        $cities = $query->paginate(5)->withQueryString();

        return Inertia::render('Admin/City/Index', [
            'cities' => $cities,
            'filters' => $request->only(['search']),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/City/Create');
    }

    public function save(CityRequest $request)
    {
        $inputs = $request->validated();
        City::query()->create($inputs);

        return redirect()->route('admin.cities')->with('success', 'City Created Successfully');
    }

    public function edit(City $city)
    {
        return Inertia::render('Admin/City/Create', [
            'city' => $city,
        ]);
    }

    public function update(CityRequest $request, City $city)
    {
        $inputs = $request->validated();

        $city->update($inputs);

        return redirect()->route('admin.cities')->with('success', 'City Updated Successfully');
    }

    public function delete(City $city)
    {
        $city->delete();

        return redirect()->back()->with('success', 'City Deleted Succefully');
    }
}
