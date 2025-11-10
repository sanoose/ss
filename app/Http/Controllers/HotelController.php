<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class HotelController extends Controller
{
    public function index(Request $req)
    {
        $filters = [
            'search'  => $req->string('search')->toString(),
            'city'    => $req->input('city'),
            'stars'   => $req->input('stars'),
             'company_id'=> $req->input('company_id'),  // موجودة فالباك بس ضيفها فالفرونت لو طلبها بعدين جاهزة فالفلتر 
            'per_page'=> (int)($req->input('per_page', 10)),
        ];

        $user = Auth::user();
         if (    $user ->user_level  > 2  ) {
             $filters['company_id']  =  $user->company_id ;
         }

        $hotels = Hotel::with('user' , 'company')
            ->filter($filters)
            ->orderByDesc('id')
            ->paginate($filters['per_page'])
            ->withQueryString();
        // return  $hotels  ;
        return Inertia::render('Hotels/Index', [
            'hotels'  => $hotels,
            'filters' => $filters,
        ]);
    }

    public function create()
    {
        return Inertia::render('Hotels/Create');
    }

    public function store(Request $req)
    {
        $data = $req->validate([
            'name'             => ['required', 'string', 'max:255'],
            'city'             => ['required', 'integer', 'in:1,2'],
            'stars'            => ['required', 'integer', 'min:1', 'max:5'],
            'distance_meters'  => ['required', 'string', 'max:100'],
            'nearest_landmark' => ['required', 'string', 'max:255'],
            'map_url'          => ['nullable', 'url', 'max:500'],
        ]);
        $auth = Auth::user() ;
        $data['company_id'] =   $auth->company_id ?? null;
        $data['user_id']    =    $auth->id ; 

        Hotel::create($data);

                return redirect()->back();
    }

    public function show(Hotel $Hotel)
    {
        return Inertia::Hotel('Hotels/Show', [
            'hotel' => $Hotel,
        ]);
    }

    public function edit(Hotel $Hotel)
    {
        return Inertia::render('Hotels/Edit', [
            'hotel' => $Hotel,
        ]);
    }

    public function update(Request $req, Hotel $Hotel)
    {
        $data = $req->validate([
            'name'             => ['required', 'string', 'max:255'],
            'city'             => ['required', 'integer', 'in:1,2'],
            'stars'            => ['required', 'integer', 'min:1', 'max:5'],
            'distance_meters'  => ['required', 'string', 'max:100'],
            'nearest_landmark' => ['required', 'string', 'max:255'],
            'map_url'          => ['nullable', 'url', 'max:500'],
        ]);
        $auth = Auth::user() ; 
        $data['company_id'] =  $auth->company_id ?? $Hotel->company_id;
        $data['user_id']    = $hotel->user_id ??    $auth->id ;

        $Hotel->update($data);

              return redirect()->back();
    }

    public function destroy(Hotel $Hotel)
    {
        $Hotel->delete();

        return redirect()->back();
    }
}
