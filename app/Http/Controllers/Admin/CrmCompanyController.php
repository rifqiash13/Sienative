<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CrmCompany;
use Illuminate\Http\Request;

class CrmCompanyController extends Controller
{
    public function index()
    {
        $companies = CrmCompany::latest()->paginate(10);
        return view('admin.crm.companies.index', compact('companies'));
    }

    public function create()
    {
        return view('admin.crm.companies.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'industry' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'website' => 'nullable|string|max:255',
            'address' => 'nullable|string',
        ]);

        CrmCompany::create($validated);
        return redirect()->route('admin.crm.companies.index')->with('success', 'Perusahaan berhasil ditambahkan.');
    }

    public function edit(CrmCompany $company)
    {
        return view('admin.crm.companies.edit', compact('company'));
    }

    public function update(Request $request, CrmCompany $company)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'industry' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'website' => 'nullable|string|max:255',
            'address' => 'nullable|string',
        ]);

        $company->update($validated);
        return redirect()->route('admin.crm.companies.index')->with('success', 'Perusahaan berhasil diperbarui.');
    }

    public function destroy(CrmCompany $company)
    {
        $company->delete();
        return redirect()->route('admin.crm.companies.index')->with('success', 'Perusahaan berhasil dihapus.');
    }
}
