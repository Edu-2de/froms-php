<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationAdminController extends Controller
{
    public function __construct()
    {
        // Authentication is handled via AdminAuth middleware registered in routes.
    }

    public function index()
    {
        $regs = Registration::orderBy('created_at','desc')->paginate(20);
        return view('admin.registrations.index', compact('regs'));
    }

    public function edit(Registration $registration)
    {
        return view('admin.registrations.edit', compact('registration'));
    }

    public function update(Request $request, Registration $registration)
    {
        $data = $request->validate([
            'nome_completo'=>'required|string',
            'cpf'=>'required|string|unique:registrations,cpf,'.$registration->id,
            'telefone'=>'nullable|string',
            'numero_pis'=>'nullable|string',
            'nome_departamento'=>'nullable|string',
        ]);
        $registration->update($data);
        return redirect()->route('admin.registrations.index')->with('success','Atualizado');
    }

    public function destroy(Registration $registration)
    {
        $registration->delete();
        return redirect()->route('admin.registrations.index')->with('success','Excluído');
    }
}
