<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Section;
use App\Models\ProductSubCategory;
use App\Models\ProductCategory;
use App\Models\BannerImages;
use Illuminate\Support\Facades\Response;
use Dompdf\Dompdf;
use Mail;
use PDF;

class AdminController extends Controller
{
    
    public function index(Request $request)
    { 
        // print_r(Auth::user()->user_type); exit();
        if (Auth::user() != null && (Auth::user()->user_type == 'admin')) {
            return view("admin.dashboard");
        } else {
           return redirect()->route('admin');
        }
    }
    
    
    public function admin_login(Request $request)
    { 
        $email    = $request->email;
        $password = $request->password;
        
        $admin          = User::where('email',$email)->where('user_type','admin')->first();

        if($admin)
        {
            $hashedPassword = $admin->password;
            if (Hash::check($password, $hashedPassword)) {
                Auth::login($admin);
                return redirect()->route('admin.dashboard');
            } else {
                return redirect()->route('admin')->with('error', 'Invalid password.');
            }
        }
        else
        {
           return redirect()->route('admin')->with('error', 'User not Found');
        }
  
    }
    
    
    
    

    public function admin_logout(Request $request)
    {
        Auth::logout(); 

        return redirect()->route('admin')->with('success', 'You have been logged out.');
    }
    
    
    
        public function bannerImage(Request $request)
    {
        $banner_images = BannerImages::latest()->get();

        return view('admin.banner.index',compact('banner_images'));
    }
    
    
    public function bannerImageDelete($id)
    {
        $banner = BannerImages::findOrFail($id);
        
        $banner->delete();
    
        return redirect()->back()->with('danger', 'Banner image deleted successfully.');
    }
    
    
    public function bannerImageAdd(Request $request)
    {
        $banner_images = new BannerImages();
        
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $fileName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('banner_images'), $fileName);
            $banner_images->image = $fileName;
        } else {
            return response()->json(['message' => 'Please upload an image.']);
        }
    
        $banner_images->banner_link = $request->banner_link;
        $banner_images->save();
    
        if ($banner_images) {
            return response()->json(['message' => 'Banner image has been added successfully']);
        } else {
            return response()->json(['message' => 'Failed to add banner image.']);
        }
    }

    
    public function bannerImageUpdate(Request $request)
    {
        $banner_images = BannerImages::where('id','1')->first();
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $fileName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('banner_images'), $fileName);
            $banner_images->image = $fileName;
        }
    
        $banner_images->save();
        if($banner_images)
        {
            return redirect()->route('admin.banner.show')->with('success', 'Banner image has been updated successfully')->with('refresh', true);
        }
    }
    
    


}
