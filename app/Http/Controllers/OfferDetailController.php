<?php

namespace App\Http\Controllers;

use App\Models\OfferDetail;
use App\Models\Offer;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class OfferDetailController extends Controller
{
    /**
     * عرض قائمة تفاصيل العروض مع الفلاتر
     */

public function index(Request $req)
{
    $user = Auth::user();

    $filters = [
        'offer_id'             => $req->input('offer_id'),
        'hotel_id'             => $req->input('hotel_id'),
        'room_type'            => $req->input('room_type'),
        'duration_days_number' => $req->input('duration_days_number'),
        'per_page'             => (int)($req->input('per_page', 10)),
    ];

    $query = OfferDetail::with(['offer', 'hotel'])
        ->filter($filters) // ← هنا نستخدم السكوب
        ->when(in_array($user->user_level, [3, 4]), function ($q) use ($user) {
            $q->whereHas('offer', function ($sub) use ($user) {
                $sub->where('company_id', $user->company_id);
            });
        })
        ->orderByDesc('id');

    $details = $query->paginate($filters['per_page'])->withQueryString();
       $company_id = $user->company_id  ?? null  ;
    if ($user->user_level > 2) {
            $hotels =  Hotel::where('company_id' ,     $company_id  )->get()  ; 
            $offers =  Offer::where('company_id' ,     $company_id  )->get()  ; 
    }   else {
            $hotels =  Hotel::all()  ; 
            $offers =  Offer::all()  ; 
    }
     
    return Inertia::render('OffersDetails/Index', [
        'offers_details' => $details,
        'filters' => $filters,
        'offers' =>   $offers   ,
        'hotels' =>    $hotels ,
    ]);
}
    /**
     * صفحة إنشاء تفاصيل عرض جديد
     */
    public function create()
    {
            $user = Auth::user() ;
        //   return Offer::where("company_id" ,$user->id)->get() ;
        return Inertia::render('OffersDetails/Create', [
            'offers' => Offer::where("company_id" ,          $user->id)->get(),
            'hotels' => Hotel::where("company_id" ,          $user->id)->get(),
 
        ]);
    }
    /**
     * تخزين تفاصيل عرض جديد
     */
    public function store(Request $req)
    {
        $user = Auth::user() ;

        $data = $req->validate([
            'offer_id'              => ['required', 'exists:offers,id'],
            'hotel_id'              => ['required', 'exists:hotels,id'],
            'city'                  => ['required', 'integer', 'in:1,2'],
            'duration_days_number'  => ['required', 'integer', 'min:1'],
            'duration_days_details' => ['required', 'string', 'max:255'],
            'room_type'             => ['required', 'integer', 'in:1,2,3'],
            'price'                 => ['required', 'numeric', 'min:0'],
            'offer_details'         => ['required', 'string'],
        ]); 
        $data['price'] =  $data['city']   == 1 ?  $data['price']  :  null ;
        OfferDetail::create($data);

        return redirect()->back() ;
    }

    /**
     * تعديل تفاصيل عرض موجود
     */

    public function edit(OfferDetail $OffersDetail)
{
    $user = Auth::user();

    // تحميل العلاقات
    $OffersDetail->load(['offer', 'hotel']);

    // العروض
    $offers = Offer::select('id', 'name', 'offer_type')
        ->when(in_array($user->user_level, [3, 4]), function ($q) use ($user) {
            // المستخدم من شركة معينة يشاهد فقط عروض شركته
            $q->where('company_id', $user->company_id);
        })
        ->orderBy('id')
        ->get();

    // الفنادق
    $hotels = Hotel::select('id', 'name', 'stars', 'city')
        ->when(in_array($user->user_level, [3, 4]), function ($q) use ($user) {
            $q->where('company_id', $user->company_id);
        })
        ->orderBy('name')
        ->get();

    return Inertia::render('OffersDetails/Edit', [
        'offer_detail' => $OffersDetail,
        'offers' => $offers,
        'hotels' => $hotels,
    ]);
}
    // public function edit(OfferDetail $OffersDetail)
    // {
    //         // return  $OffersDetail ; 
    //     return Inertia::render('OffersDetails/Edit', [
    //         'offer_detail' => $OffersDetail->load(['offer', 'hotel']),
    //         'offers' => Offer::select('id', 'name')->orderBy('id')->get(),
    //         'hotels' => Hotel::select('id', 'name')->orderBy('name')->get(),
    //     ]) ;
    // }

    /**
     * تحديث بيانات تفاصيل العرض
     */
public function update(Request $req, OfferDetail $OffersDetail)
{
    $user = Auth::user();

    $data = $req->validate([
        'offer_id'              => ['required', 'exists:offers,id'],
        'hotel_id'              => ['required', 'exists:hotels,id'],
        'city'                  => ['required', 'integer', 'in:1,2'],
        'duration_days_number'  => ['required', 'integer', 'min:1'],
        'duration_days_details' => ['required', 'string', 'max:255'],
        'room_type'             => ['required', 'integer', 'in:1,2,3,4,5,6'], // توسيع لو أضفت لاحقًا
        'price'                 => ['required', 'numeric', 'min:0'],
        'offer_details'         => ['required', 'string'],
    ]);

        // توثيق المستخدم الذي قام بالتعديل (اختياري لكن مفيد)
        $data['user_id'] = $user->id;
            $data['price'] =  $data['city']   == 1 ?  $data['price']  :  null ;
        // التحقق من ملكية البيانات في حال كان المستخدم من مستوى 3 أو 4
        if (in_array($user->user_level, [3, 4])) {
            $belongsToUserCompany = \App\Models\Offer::where('id', $data['offer_id'])
                ->where('company_id', $user->company_id)
                ->exists();

            if (!$belongsToUserCompany) {
                abort(403, 'غير مصرح لك بتعديل هذا السجل.');
            }
        }

        $OffersDetail->update($data);

        return redirect()->back();
    }
    

    /**
     * حذف تفاصيل عرض
     */
    public function destroy(OfferDetail $OffersDetail)
    {
        $OffersDetail->delete();
        return redirect()->back() ;
    }
}
