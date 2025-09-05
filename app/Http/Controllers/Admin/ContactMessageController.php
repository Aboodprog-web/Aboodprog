<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactMessageController extends Controller
{
    public function index()
    {
    $messages = Contact::latest()->paginate(20);
        return view('admin.contact_messages.index', compact('messages'));
    }

    public function show(Contact $message)
    {
        return view('admin.contact_messages.show', compact('message'));
    }

    public function destroy(Contact $message)
    {
        $message->delete();
        return back()->with('success', 'تم حذف الرسالة بنجاح');
    }

    public function reply(Request $request, Contact $message)
    {
        $data = $request->validate([
            'reply' => 'required|string',
        ]);
        Mail::send([], [], function ($mail) use ($message, $data) {
            $mail->to($message->email)
                ->from('web.developer.abood@gmail.com', 'AboodProg')
                ->subject('رد من فريق AboodProg')
                ->html('
                    <div style="font-family:Tahoma,Arial,sans-serif;direction:rtl;text-align:right;">
                        <h2 style="color:#4f8cff;">مرحباً ' . e($message->name) . '،</h2>
                        <p>شكراً لتواصلك معنا عبر موقع <b>AboodProg</b>.</p>
                        <div style="margin:1.5rem 0;padding:1rem;background:#f7f8fa;border-radius:8px;border:1px solid #eee;">
                            ' . nl2br(e($data['reply'])) . '
                        </div>
                        <p>إذا كان لديك أي استفسار آخر لا تتردد في التواصل معنا مجدداً.<br>تحياتنا،<br><b>فريق AboodProg</b></p>
                    </div>
                ');
        });
        return back()->with('success', 'تم إرسال الرد بنجاح');
    }
}
