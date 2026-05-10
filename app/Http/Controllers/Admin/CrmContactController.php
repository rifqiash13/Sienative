<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CrmContact;
use App\Models\CrmCompany;
use Illuminate\Http\Request;

class CrmContactController extends Controller
{
    public function index()
    {
        $contacts = CrmContact::with('company')->latest()->paginate(10);
        return view('admin.crm.contacts.index', compact('contacts'));
    }

    public function create()
    {
        $companies = CrmCompany::orderBy('name')->get();
        return view('admin.crm.contacts.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'crm_company_id' => 'nullable|exists:crm_companies,id',
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'job_title' => 'nullable|string|max:255',
        ]);

        CrmContact::create($validated);
        return redirect()->route('admin.crm.contacts.index')->with('success', 'Kontak berhasil ditambahkan.');
    }

    public function edit(CrmContact $contact)
    {
        $companies = CrmCompany::orderBy('name')->get();
        return view('admin.crm.contacts.edit', compact('contact', 'companies'));
    }

    public function update(Request $request, CrmContact $contact)
    {
        $validated = $request->validate([
            'crm_company_id' => 'nullable|exists:crm_companies,id',
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'job_title' => 'nullable|string|max:255',
        ]);

        $contact->update($validated);
        return redirect()->route('admin.crm.contacts.index')->with('success', 'Kontak berhasil diperbarui.');
    }

    public function destroy(CrmContact $contact)
    {
        $contact->delete();
        return redirect()->route('admin.crm.contacts.index')->with('success', 'Kontak berhasil dihapus.');
    }
}
