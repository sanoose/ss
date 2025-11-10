<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class CityController extends Controller
{
    /**
     * عرض قائمة المدن
     */
public function index(Request $request)
{
    $auth_user = Auth::user();

    $filters  = $request->only(['search']);
    $per_page = (int) $request->input('per_page', 5);

    $query = City::select('id','name')->filter($filters);

    $cities = $query
        ->orderByDesc('id')
        ->paginate($per_page)
        ->appends($request->all());

    return inertia('Cities/Index', [
        'cities'  => $cities,
        'filters' => $filters,
    ]);
}

    /**
     * نموذج إضافة مدينة
     */
    public function create()
    {
        return inertia('Cities/Create', []);
    }

    /**
     * حفظ مدينة جديدة
     */
    public function store(Request $req)
    {
 
        $validated = $req->validate([
            'name' => ['required','string','max:255','unique:cities,name'],
        ]);

        $city = new City();
        $city->name = $validated['name'];
        $city->save();

        return redirect()->back();
    }

    /**
     * عرض مدينة واحدة (غير مستخدم)
     */
    public function show(City $city)
    {
        abort(404);
    }

public function edit(\App\Models\City $City)
{
    return inertia('Cities/Edit', [
        'city_data' => $City,
    ]);
}

public function update(Request $req, \App\Models\City $City)
{
    $validated = $req->validate([
        'name' => ['required', 'string', 'max:255', 'unique:cities,name,' . $City->id],
    ]);

    $City->name = $validated['name'];
    $City->save();

    return redirect()->back();
}

public function destroy(\App\Models\City $City)
{
    $City->delete();
    return redirect()->back();
}
}
