<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormMail;

class EmailController extends Controller
{
    public function send(Request $request)
    {
        try {
            Mail::to('udaraw1997@gmail.com')->send(
                new ContactFormMail(
                    $request->email,
                    $request->message,
                    $request->name
                )
            );

            return response()->json(['message' => 'Email sent successfully']);
        } catch (\Exception $e) {
            throw $e;
            return response()->json(['error' => 'Failed to send email', 'details' => $e->getMessage()], 500);
        }
    }
}
