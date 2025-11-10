<?php

namespace App\Http\Controllers;
use App\Models\Company;
use App\Models\Flight;
use App\Models\Offer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;


use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\AdoltPerson;
use App\Models\Children;
use Error;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    public function Dashboard()
    { 
            return Inertia::render('Dashboard', ['stats' =>  [] ]);
    }
    public function Index()
    { 
            $companies = Company::with("city")->where('is_active' , 1 )->whereHas("offer")->get() ; 
            // return      $companies  ; 
            return Inertia::render('WebSite/Index'  , ["companies" => $companies ]) ;
    }

    public function CompanyOffers(  $company_id)
    { 
          $company = Company::findOrFail($company_id) ;
          $offers = Offer::with("offersDetails.hotel" )->where('company_id' , $company_id )->whereHas('offersDetails')->where('is_active' , 1 )->get() ;
            if (   $company  == null   ||   count( $offers )  == 0   ) {
                            return inertia('Errors/CustomError', [
                                'status'  => 404,
                                'message' =>  'لا توجد عروض متاحة حاليا في هذه الشركة' , 
                                ]);
            }

            return Inertia::render('WebSite/CompanyOffersDetails'  , ["offers" => $offers , "company" => $company ]) ; 
    }

    public function CompanyFlights(  $company_id)
    {  
          $flights  = Flight::with("company" )->where('company_id' , $company_id )->where('is_active' , 1 )->get() ;
            if (       count( $flights )  == 0   ) {
                 return inertia('Errors/CustomError', [
                'status'  => 404,
                'message' => 'لا توجد رحلات متاحة حاليا في هذه الشركة' , 
                ]);
            }
        //   return       $flights  ;  
            return Inertia::render('WebSite/CompanyFlights'  , ["flights" => $flights ,  ]) ; 
    }

    public function BookingCreate( $company_id)
    {
         $company = Company::findOrFail($company_id) ;
          $offers = Offer::with("offersDetails.hotel" )->where('company_id' , $company_id )->where('is_active' , 1 )->whereHas("offersDetails")->get() ;
          $flights  = Flight::where('company_id' , $company_id )->where('is_active' , 1 )->get() ;
            if (       count( $flights )  == 0 ||          $company == null   ||  count( $offers )  == 0    ) {
         return inertia('Errors/CustomError', [
                'status'  => 404,
                'message' => 'لا يمكن اتمام الحجز في هذه الشركة حاليا بسبب عدم توفر عروض او رحلات',
                ]);
            }
        //     return        $offers  ; 
            return Inertia::render('WebSite/BookingCreate'  , ["offers" => $offers , "company" => $company  , "flights" => $flights  ]) ; 
    }

    public function BookingStore(Request $request, $company_id)
    {
        // التحقق من صحة البيانات الأساسية
        $validated = $request->validate([
            'flight_id' => 'required|exists:flights,id',
            'contact_name' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:20',
            'total_price' => 'required|numeric|min:0',
            'booking_details' => 'required|array|min:1',
            'booking_details.*.offer_id' => 'required|exists:offers,id',
            'booking_details.*.booking_detail_price' => 'required|numeric|min:0',
            'booking_details.*.offer_detail_id_mekka' => 'required|exists:offer_details,id',
            'booking_details.*.offer_detail_id_medina' => 'required|exists:offer_details,id',
            'booking_details.*.children_number' => 'required|integer|min:0',
            'booking_details.*.adolt_number' => 'required|integer|min:1',
            'booking_details.*.adults' => 'required|array|min:1',
            'booking_details.*.adults.*.name' => 'required|string|max:255',
            'booking_details.*.adults.*.age' => 'required|string|max:50',
            // إزالة التحقق من الأطفال لأنهم غير إجباريين
        ]);
        DB::beginTransaction(); 
        try { 
            // 1. إنشاء الحجز الرئيسي
            $booking = Booking::create([
                'flight_id' => $validated['flight_id'],
                'contact_name' => $validated['contact_name'],
                'contact_phone' => $validated['contact_phone'],
                'total_price' => $validated['total_price'],
                'company_id' => $company_id,
                'status' => 1 // pending
            ]);

            // 2. معالجة تفاصيل الحجز
            foreach ($validated['booking_details'] as $index => $detail) {
                // إنشاء تفصيل الحجز
                $bookingDetail = BookingDetail::create([
                    'booking_id' => $booking->id,
                    'offer_id' => $detail['offer_id'],
                    'booking_detail_price' => $detail['booking_detail_price'],
                    'offer_detail_id_mekka' => $detail['offer_detail_id_mekka'],
                    'offer_detail_id_medina' => $detail['offer_detail_id_medina'],
                    'children_number' => $detail['children_number'],
                    'adolt_number' => $detail['adolt_number'],
                ]);

                // 3. إضافة البالغين مع معالجة الصور
                foreach ($detail['adults'] as $adultIndex => $adult) {
                    $passportPath = $this->storePassportImageFromRequest(
                        $request, 
                        "booking_details.{$index}.adults.{$adultIndex}.passport", 
                        'adults'
                    );

                    AdoltPerson::create([
                        'booking_detail_id' => $bookingDetail->id,
                        'adolt_name' => $adult['name'],
                        'adolt_age' => $adult['age'],
                        'adolt_passport_img' => $passportPath,
                    ]);
                }

                // 4. إضافة الأطفال إذا وجدوا (غير إجباريين)
                if (isset($detail['children']) && is_array($detail['children'])) {
                    foreach ($detail['children'] as $childIndex => $child) {
                        $passportPath = $this->storePassportImageFromRequest(
                            $request, 
                            "booking_details.{$index}.children.{$childIndex}.passport", 
                            'children'
                        );

                        Children::create([
                            'booking_detail_id' => $bookingDetail->id,
                            'child_name' => $child['name'],
                            'child_age' => $child['age'],
                            'child_passport_img' => $passportPath,
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()-> back()->with([ 
                'message' => $booking->id , 
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Booking failed: ' . $e->getMessage());
   
            return back()->withErrors(    [ 'error' =>  'فشل في عملية الحجز: ' . $e->getMessage() ]  ) ;
   
        }
    }

    /**
     * حفظ صورة جواز السفر من الطلب
     */
    private function storePassportImageFromRequest(Request $request, $fieldName, $type)
    {
        if ($request->hasFile($fieldName)) {
            $file = $request->file($fieldName);
            // التحقق من أن الملف صورة
            if ($file->isValid() && in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/jpg'])) {
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('passports/' . $type, $fileName, 'public');
                return $path;
            }
        }
        
        // إذا لم توجد صورة، نرجع صورة افتراضية أو نرمي خطأ
        throw new \Exception('صورة جواز السفر مطلوبة لجميع الأشخاص');
    }

}
