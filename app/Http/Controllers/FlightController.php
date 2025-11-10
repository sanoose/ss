<?php
namespace App\Http\Controllers;

use App\Models\Flight;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class FlightController extends Controller
{
    public function index(Request $req)
    {
        $filters = [
            'search'    => $req->string('search')->toString(),
            'company_id'=> $req->input('company_id'),
            'is_active' => $req->input('is_active'),
            'per_page'  => (int)($req->input('per_page', 10)),
        ];
        $user = Auth::user();
         if (    $user ->user_level  > 2  ) {
             $filters['company_id']  =  $user->company_id ;
         }
         
        $flights = Flight::with(['company', 'user'])
            ->filter($filters)
            ->orderByDesc('id')
            ->paginate($filters['per_page'])
            ->withQueryString();

        return Inertia::render('Flights/Index', [
            'flights'  => $flights,
            'filters'  => $filters,
            'companies'=> Company::select('id', 'name')->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Flights/Create', [
            'companies'=> Company::select('id', 'name')->orderBy('name')->get(),
        ]);
    }

 public function store(Request $req)
{
    $data = $req->validate([
        // company_id لا يأتي من الفورم
        'depart_at'    => ['required', 'date'],
        'from_airport' => ['required', 'string', 'max:255'],
        'to_airport'   => ['required', 'string', 'max:255'],
        'phone'        => ['required', 'string', 'max:50'],
        'is_active'    => ['required', 'integer', 'in:1,2'],
    ]);
    $user  = Auth::user() ;
    $data['company_id'] = $user->company_id ?? null; // من شركة المستخدم
    $data['user_id']    = $user->id ;

    \App\Models\Flight::create($data);

        return redirect()->back() ; 
}


    public function show(Flight $flight)
    {
        $flight->load(['company', 'user']);
        return Inertia::render('Flights/Show', [
            'flight' => $flight,
        ]);
    }

    public function edit(Flight $Flight)
    {
        return Inertia::render('Flights/Edit', [
            'flight'    => $Flight,
            'companies' => Company::select('id', 'name')->orderBy('name')->get(),
        ]);
    }

public function update(Request $req, \App\Models\Flight $Flight)
{
    $data = $req->validate([
        'depart_at'    => ['required', 'date'],
        'from_airport' => ['required', 'string', 'max:255'],
        'to_airport'   => ['required', 'string', 'max:255'],
        'phone'        => ['required', 'string', 'max:50'],
        'is_active'    => ['required', 'integer', 'in:1,2'],
    ]);

       $user  = Auth::user() ;
        $data['company_id'] = $user->company_id ?? null; // من شركة المستخدم
        $data['user_id']    = $user->id ;


    $Flight->update($data);

    return redirect()->back() ;
} 

    public function destroy(Flight $Flight)
    {
        $Flight->delete();

        return redirect()->back();
    }

        public function ToggleActive(Request $req, $id)
        {
            $flight = \App\Models\Flight::findOrFail($id);
            $flight->is_active = $req->input('is_active', 1);
            $flight->save();
            return redirect()->back();
        }

}
