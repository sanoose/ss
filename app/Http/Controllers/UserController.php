<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function Profile () {
        $user = User::findOrFail(Auth::id());
        // return         $user  ;
        // $countries = Country::all ();
        // return     $user  ;
        return inertia('Profile/Profile', [
            'user' => $user,
         ]);
    }


    public function ProfileUpdate(Request $request)
{
        $user = User::findOrFail(Auth::id());
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255|unique:users,email,' . $user->id,
            'current_password' => 'nullable|required_with:password|current_password',
            'password' => 'nullable|min:1|confirmed',
            'profile_photo' => 'nullable|image|max:2048',
        ]);

        // Update basic info
        $user->name = $request->name;
        $user->email = $request->email;
    
        // Update password if provided
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
    
        // Update profile photo if provided
        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profile-photos', 'public');
            $user->profile_photo_path = $path;
        }
    
        $user->save();
    
        return back()->with('success', 'تم تحديث الملف الشخصي بنجاح');
}


public function Index(Request $request)
{
    $user = Auth::user();
    $filters = $request->only(['search',   'user_level' , 'company_id' ]);
    $per_page = $request->input('per_page', 5);

    $query = User::with("company" , "user")->filter($filters) ; 

    $users = $query->orderByDesc('id')->paginate($per_page)->appends($request->all()); 

    $companies = [];
    if ($user->user_level <= 2) {
        $companies = \App\Models\Company::select('id', 'name')->get();
    }
 

    return inertia('Users/Index', [
        'users' => $users,
        'filters' => $filters, 
         'companies' => $companies,
    ]);
}


    public function Create()
    { 
           $auth = Auth::user();

        // الشركات تُرسل فقط للسوبر/الأدمن
        $companies = in_array($auth->user_level, [1, 2])
            ? Company::select('id','name')->orderBy('name')->get()
            : collect() ; // مجموعة فارغة للمستخدمين العاديين
        // return   $companies ;
            return inertia('Users/Create', [
                'companies' => $companies,
            ]); 
    }

  public function Store(Request $req)
    {
        $auth = Auth::user(); 
        // فاليديشن أساسي
            $auth_user =   Auth::user() ;  
        $validated = $req->validate([
            'name' => ['required','string','max:255'],
            // 'email' => ['required','email','max:255','unique:users,email'],
            'email' => ['required'  , 'max:255','unique:users,email'],
            'password' => ['required','string','confirmed'],
            'phone' => ['required','string','max:20'],
            'location' => ['nullable','string','max:500'],
            'user_level' => ['required'  ],
             'company_id' => [
            Rule::requiredIf(in_array((int)$req->user_level, [3, 4]) && $auth_user->user_level < 3),
            'nullable', 'exists:companies,id'
        ],
        ]); 
        // إنشاء المستخدم
        $user = new User();
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = Hash::make($validated['password']);
        $user->phone = $validated['phone'];
        $user->location = $validated['location'] ?? null;
        $user->user_level =   (int)$validated['user_level']; 

        if (in_array($validated['user_level'], [3, 4])) {
                    $user->company_id = $auth_user->user_level >= 3 ? $auth_user->company_id : $validated['company_id'];
        } else {
            $user->company_id = 1;
        }
 
        $user->added_by = $auth->id;
        // لا حاجة لحقول التوكِن هنا
        $user->save();

        return redirect()->back();
    }
 
   public function Edit(Request $req)
    {
        $auth_user = Auth::user();
        $user = User::findOrFail($req->id);

        // إرسال الشركات فقط للسوبر/الأدمن
        $companies = in_array($auth_user->user_level, [1, 2])
            ? Company::select('id','name')->orderBy('name')->get()
            : collect();

        return inertia('Users/Edit', [
            'user_data' => $user,
            'companies' => $companies,
        ]);
    }

    public function Update(Request $req)
    {
        $auth_user = Auth::user();
        $user = User::findOrFail($req->id);
 
        $validated = $req->validate([
            'name' => ['required','string','max:255'],
            // نفس أسلوبك: ايميل بدون شرط email، مع unique وتجاهل المستخدم الحالي
            'email' => ['required','max:255', Rule::unique('users','email')->ignore($user->id)],
            'password' => ['nullable','string','confirmed'],
            'phone' => ['required','string','max:20'],
            'location' => ['nullable','string','max:500'],
            'user_level' => ['required'],
            'company_id' => [
                // مطابقة منطق Store: مطلوب إذا كان المستوى 3 أو 4 والمنشئ سوبر/أدمن
                Rule::requiredIf(in_array((int)$req->user_level, [3, 4]) && $auth_user->user_level < 3 === false && in_array($auth_user->user_level, [1,2])),
                'nullable','exists:companies,id',
            ],
        ]);

        // تحديث الحقول الأساسية
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'];
        $user->location = $validated['location'] ?? null;
        $user->user_level = (int)$validated['user_level'];

        // نفس منطق Store لربط الشركة
        if (in_array($validated['user_level'], [3, 4])) {
            // لو المعدِّل سوبر/أدمن: يستخدم company_id القادم من الفورم
            // لو المعدِّل أدمن شركة: يثبت على شركته
            $user->company_id = $auth_user->user_level >= 3
                ? $auth_user->company_id
                : ($validated['company_id'] ?? null);
        } else {
            // سوبر/أدمن الهدف ⇒ بدون شركة
            $user->company_id = 1 ;
        }

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->back();
    }


public function Delete (  $id )
{

   $user =  User::find($id)->delete();
    if (   $user ) 
        return redirect() -> back() ;
    else 
    return redirect() -> back()->withErrors([]) ;  
 
}



}
