<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class CompanyController extends Controller
{
    public function index(Request $req)
    {
        $filters = [
            'search'    => $req->string('search')->toString(),
            'city_id'   => $req->input('city_id'),
            'is_active' => $req->input('is_active'),
            'per_page'  => (int)($req->input('per_page', 10)),
        ];

        $companies = Company::with('city')
            ->filter($filters)
            ->orderByDesc('id')
            ->paginate($filters['per_page'])
            ->withQueryString();

        // نُمرّر list المدن للاختيار
        $cities = City::select('id', 'name')->orderBy('name')->get();

        return Inertia::render('Companies/Index', [
            'companies' => $companies,
            'filters'   => $filters,
            'cities'    => $cities,
        ]);
    }

    public function create()
    {
        return Inertia::render('Companies/Create', [
            'cities' => City::select('id','name')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $req)
    {
        $data = $req->validate([
            'name'         => ['required','string','max:255', Rule::unique('companies','name')],
            'manager_name'  => ['nullable','string','max:255'],
            'phone'        => ['required','string','max:50'],
            'email'        => ['nullable','email','max:255'],
            'city_id'      => ['nullable','integer','exists:cities,id'],
            'location'     => ['nullable','string','max:255'],
            'is_active'    => ['required','integer','in:1,2'],
            'company_logo' => ['nullable','image','mimes:png,jpg,jpeg,webp','max:2048'],
        ]);

            if ($req->hasFile('company_logo')) {
            // رفع الملف
            $data['company_logo'] = $req->file('company_logo')->store('logo', 'public');
                    } else {
                        // تأكد أن الملف الافتراضي موجود في مجلد resources أو public
                        $defaultPath = 'logo/logo.png';

                        // إذا لم يوجد داخل storage، انسخه تلقائيًا
                        if (!Storage::disk('public')->exists($defaultPath)) {
                            $source = public_path('logo/logo.png'); // أو ضع مساره داخل resources إذا أردت
                            if (file_exists($source)) {
                                Storage::disk('public')->put($defaultPath, file_get_contents($source));
                            }
                        }

                        $data['company_logo'] = $defaultPath;
                    }

                Company::create($data);
                return  redirect()->back() ;
 
    }

    public function show(Company $company)
    {
        $company->load('city') ;
        return Inertia::render('Companies/Show', [
            'company' => $company,
        ]);
    }

    public function edit(Company $Company)
    {
        return Inertia::render('Companies/Edit', [
            'company' => $Company,
            'cities'  => City::select('id','name')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $req,  $id)
    {
 
            $company = Company::findOrFail(  $id) ; 

            $data = $req->validate([
                'name'         => ['required','string','max:255', Rule::unique('companies','name')->ignore($company->id)],
                'manager_name'  => ['required','string','max:255'],
                'phone'        => ['required','string','max:50'],
                'email'        => ['required','email','max:255'],
                'city_id'      => ['required','integer','exists:cities,id'],
                'location'     => ['required','string','max:255'],
                'is_active'    => ['required','integer','in:1,2'],
                'company_logo' => ['nullable','image','mimes:png,jpg,jpeg,webp','max:2048'],
            ]);
    //    return    $data['company_logo'] ;
    //    return 22 ; 
        if ($req->hasFile('company_logo')) {

            $data['company_logo'] = $req->file('company_logo')->store('logo', 'public');
        }   else {
            $data['company_logo']   =   $company["company_logo"]  ; 
        }

        $company->update($data);

        return redirect()->back ()   ;
    }
 

    public function destroy(\App\Models\Company $Company)
    {
 
        if ($Company->company_logo && Storage::disk('public')->exists($Company->company_logo)) {
            Storage::disk('public')->delete($Company->company_logo);
        }

        $Company->delete();
 
        return redirect()->route('Companies.index')
            ->with('success', 'تم حذف الشركة.');
    }


    public function ToggleActive(Request $req, $id)
{
    $company = \App\Models\Company::findOrFail($id);
    $company->is_active = $req->input('is_active', 1);
    $company->save();
    return redirect()->back();
}
// NotActive
    // public function Active( $id)
    // {
    //         Company::where('id', $id)->update(['is_active' => 1]);
    //         return redirect()->back ()   ;
    // }
    // public function NotActive( $id)
    // {
    //         Company::where('id', $id)->update(['is_active' => 2 ]);
    //         return redirect()->back ()   ;
    // }



}
