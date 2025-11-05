<?php

namespace App\Http\Controllers;

use App\Mail\RegistrationCreated;
use App\Models\NotificationEmail;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class RegistrationController extends Controller
{
    public function create()
    {
        return view('public.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nome_completo' => 'required|string|max:255',
            'cpf' => 'required|string|max:20|unique:registrations,cpf',
            'telefone' => 'nullable|string|max:50',
            'numero_pis' => 'nullable|string|max:50',
            'nome_departamento' => 'nullable|string|max:255',
        ]);

        $registration = Registration::create($data);

        $emails = NotificationEmail::pluck('email')->toArray();
        foreach ($emails as $email) {
            Mail::to($email)->send(new RegistrationCreated($registration));
        }

        return redirect()->back()->with('success', 'Cadastro enviado com sucesso.');
    }
}
