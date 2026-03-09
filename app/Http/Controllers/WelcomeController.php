<?php

namespace App\Http\Controllers;

use App\Models\EcomAppEnquiry;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Http;

class WelcomeController extends Controller
{
    //
    public function privacyPolicy(Request $request)
    {
        return view('privacy-policy');
    }
    public function ecomPrivacyPolicy(Request $request)
    {
        return view('ecom.privacy-policy');
    }
    public function appEnquiryForm(Request $request)
    {
        return view('app-enquiry-form');
    }


 public function RetailEngagement(Request $request)
    {
        return view('Retail-engagement');
    }


    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'shop_name' => 'required|string|max:255',
            'email' => 'required|email|unique:ecom_app_enquiries,email',
            'phone' => 'nullable|string|max:20',
            'gst_number' => 'nullable|string|max:20',
            'require_logo' => 'boolean',          
            'require_app' => 'boolean',
            'require_payment_gateway' => 'boolean',
            'require_support' => 'boolean',
            'pro_feature' => 'nullable|array',
            'paid_amount' => 'numeric|min:0',
            'transaction_id' => 'nullable|string',
           
        ]);

        
        //dd($request->pro_feature);

        $enquiry = EcomAppEnquiry::create($validatedData);

       

         // Retrieve the file
         $file = $request->file('logo');

         // Check if file is valid
         if (!$file || !$file->isValid()) {
           //  return response()->json(['status' => false, 'message' => 'Invalid file upload.'], 400);
         }else{

            $imageName = uniqid(time(), true) . '.webp';
            $img = Image::read($file);
            $img->resize(400, 400, function ($constraint) {
                $constraint->aspectRatio();
            });
    
            // Create a date-wise folder structure for storing images
    
            $imgPath = "enquiry/{$imageName}";
            // Store the file on S3
            $img->toWebp(quality: 100);
            Storage::disk('s3')->put($imgPath, (string) $img->encode(), 'public');
       
            $enquiry->logo=$imgPath;  
            $enquiry->save(); 

         }
         

        return redirect()->route('app.enquiry.form')->with('success', 'Enquiry submitted successfully!');
    }

     public function imageCapture(Request $request)
    {
        $url = env("AWS_URL")."/".$request->url;
//dd($url);
        // Validate the URL)
            try {
                $response = Http::get($url);

                if (!$response->successful()) {
                    return response()->json(['error' => 'Image not found or cannot be fetched'], 404);
                }

                $fileName = 'flirttime_image_' . now()->timestamp . '.webp';

                return Response::make($response->body(), 200, [
                    'Content-Type' => 'image/webp',
                  //  'Content-Disposition' => "attachment; filename=\"$fileName\"",
                ]);
            } catch (\Exception $e) {
              // Log::error('Image capture failed', ['exception' => $e]);
return response()->json(['error' => 'Exception occurred', 'message' => $e->getMessage()], 500);

            }
     
       // return view('images_capture');

    }
}
