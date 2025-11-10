<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class OfferController extends Controller
{
    public function index(Request $req)
    {
        $filters = [
            'search'     => $req->string('search')->toString(),
            'offer_type' => $req->input('offer_type'),
            'company_id' => $req->input('company_id'),
            'per_page'   => (int)($req->input('per_page', 10)),
        ];

        $query = Offer::with('company')
            ->filter($filters)
            ->orderByDesc('id');

             $user = Auth::user(); 

        // المستخدم العادي يرى فقط عروض شركته
        if ($user->user_level > 2 && $user->company_id) {
            $query->where('company_id', $user->company_id);
        }

        $offers = $query->paginate($filters['per_page'])->withQueryString();

        return Inertia::render('Offers/Index', [
            'offers'    => $offers,
            'filters'   => $filters,
            'companies' => ($user->user_level <= 2)
                ? Company::select('id', 'name')->orderBy('name')->get()
                : [],
        ]);
    }

    public function create()
    {
              $user = Auth::user(); 

        return Inertia::render('Offers/Create', [
            'companies' => ($user->user_level <= 2)
                ? Company::select('id', 'name')->orderBy('name')->get()
                : [],
        ]);
    }

    public function store(Request $req)
    {
          $user = Auth::user(); 

        $data = $req->validate([
            'name'        => ['required', 'string', 'max:255'],
            'offer_type'  => ['required', 'integer', 'in:1,2'],
            'is_active'   => ['required', 'integer', 'in:1,2'],
            'company_id'  => ['nullable', 'exists:companies,id'],
        ]);

        // إذا لم يكن المستخدم إداريًا، او ان السوبر ادمن لم يختر شركة  خذ الشركة من المستخدم
        if ($user->user_level > 2  ||  ! $data['company_id']   )  {
            $data['company_id'] = $user->company_id;
        }  

        $data['user_id'] = $user->id;

        Offer::create($data);
        return redirect()->back();
    }

    public function edit(Offer $Offer)
    {
             $user = Auth::user(); 

        // تأكيد الصلاحية
        if ($user->user_level > 2 && $Offer->company_id != $user->company_id) {
            abort(403, 'غير مصرح لك بتعديل هذا العرض.');
        }

        return Inertia::render('Offers/Edit', [
            'offer'     => $Offer,
            'companies' => ($user->user_level <= 2)
                ? Company::select('id', 'name')->orderBy('name')->get()
                : [],
        ]);
    }

    public function update(Request $req, Offer $Offer)
    {
        $user = Auth::user();

        $data = $req->validate([
            'name'        => ['required', 'string', 'max:255'],
            'offer_type'  => ['required', 'integer', 'in:1,2'],
            'is_active'   => ['required', 'integer', 'in:1,2'],
            'company_id'  => ['nullable', 'exists:companies,id'],
        ]);

        if ($user->user_level > 2 ||  ! $data['company_id']   ) {
            $data['company_id'] = $user->company_id;
        }

        $Offer->update($data);
        return redirect()->back();
    }

    public function destroy(Offer $Offer)
    {
                $user = Auth::user();
        if ($user->user_level > 2 && $Offer->company_id != $user->company_id) {
            abort(403, 'غير مصرح لك بحذف هذا العرض.');
        }

        $Offer->delete();
        return redirect()->back();
    }


        public function ToggleActive(Request $req, $id)
            {
                $offer = Offer::findOrFail($id);
                $offer->is_active = $req->input('is_active', 1);
                $offer->save();
                return redirect()->back();
            }

}
