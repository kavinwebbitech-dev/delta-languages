<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Redirect;
use App\Models\User;
use App\Services\SmsService;
use App\Mail\ContactFormMail;
use App\Mail\ApplicationFormMail;
use Illuminate\Support\Facades\Mail;
use App;

class HomeController extends Controller
{

    // public function send(Request $request)
    // {
    //     $details = [
    //         'name' => $request->name,
    //         'email' => $request->email,
    //         'phone' => $request->phone,
    //         'mail_subject' => $request->subject,
    //         'message' => $request->message
    //     ];

    //     Mail::to('info@deltacncglobal.com')->send(new ContactFormMail($details));

    //     return back()->with('success', 'Your message has been sent successfully!');
    // }

    public function contact()
    {
        return view('frontend.contact');
    }



    public function submit(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required',
        ]);

        Mail::send('emails.contact', ['data' => $request->all()], function ($message) use ($request) {
            $message->to('kavinwebbitech@gmail.com')
                ->from('deepthi@deltacnglobal.com', 'Delta CNC Global')
                ->subject($request->subject);
        });

        return response()->json([
            'success' => true,
            'message' => 'Message sent successfully!'
        ]);
    }
    public function submit2(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required',
        ]);

        Mail::send('emails.contact', ['data' => $request->all()], function ($message) use ($request) {
            $message->to('kavinwebbitech@gmail.com')
                ->from('deepthi@deltacnglobal.com', 'Delta CNC Global')
                ->subject('Quick Contact Form Message');
        });

        return response()->json([
            'success' => true,
            'message' => 'Message sent successfully!'
        ]);
    }

    // public function sendApplication(Request $request)
    // {
    //     $details = [
    //         'name' => $request->name,
    //         'email' => $request->email,
    //         'phone' => $request->phone,
    //         'mail_subject' => $request->subject,
    //         'city' => $request->city,
    //     ];

    //     if ($request->hasFile('file')) {
    //         $filePath = $request->file('file')->store('resumes', 'public');
    //         $details['file'] = $filePath;
    //     }

    //     Mail::to('info@deltacncglobal.com')->send(new ApplicationFormMail($details));

    //     return back()->with('success', 'Your message has been sent successfully!');
    // }


}
