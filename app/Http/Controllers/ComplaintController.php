<?php
namespace App\Http\Controllers;

use App\Models\Survey;
use Illuminate\Http\Request;
use App\Mail\ComplaintReceived;
use Illuminate\Support\Facades\Mail;

class ComplaintController extends Controller
{
    // Menampilkan form aduan
    public function showForm()
    {
        $surveys = Survey::all();
        return view('user.dashboard ', compact('surveys')); // Pastikan menyesuaikan view dengan yang diinginkan
    }

    // Mengirim email aduan
    public function sendEmail(Request $request)
{
   
    
    $request->validate([
        'fullName' => 'required',
        'email' => 'required|email',
        'phone' => 'required',
        'message' => 'required',
    ]);

    $complaintData = $request->only(['fullName', 'email', 'phone', 'message']);
    
    // Kirim email
    Mail::to('gjm.fst@ar-raniry.ac.id')->send(new ComplaintReceived($complaintData));

    // Redirect dengan pesan sukses
    return redirect()->route('contact.form')->with('success', 'Your complaint has been sent successfully!');
}

}

