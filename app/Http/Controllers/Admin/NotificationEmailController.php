<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NotificationEmail;
use Illuminate\Http\Request;

class NotificationEmailController extends Controller
{
    public function index()
    {
        $emails = NotificationEmail::orderBy('created_at','desc')->paginate(20);
        return view('admin.notification_emails.index', compact('emails'));
    }

    public function create()
    {
        return view('admin.notification_emails.form', ['email' => new NotificationEmail]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|unique:notification_emails,email',
            'name' => 'nullable|string|max:255',
        ]);
        NotificationEmail::create($data);
        return redirect()->route('admin.notification_emails.index')->with('success','E-mail adicionado');
    }

    public function edit(NotificationEmail $notification_email)
    {
        return view('admin.notification_emails.form', ['email' => $notification_email]);
    }

    public function update(Request $request, NotificationEmail $notification_email)
    {
        $data = $request->validate([
            'email' => 'required|email|unique:notification_emails,email,'.$notification_email->id,
            'name' => 'nullable|string|max:255',
        ]);
        $notification_email->update($data);
        return redirect()->route('admin.notification_emails.index')->with('success','E-mail atualizado');
    }

    public function destroy(NotificationEmail $notification_email)
    {
        $notification_email->delete();
        return redirect()->route('admin.notification_emails.index')->with('success','E-mail excluído');
    }
}
