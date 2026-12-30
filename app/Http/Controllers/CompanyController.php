<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompanyRequest;
use App\Models\Company;

class CompanyController extends Controller
{
    public function company_list()
    {
        return view('admin.include.companies.companies_list', [
            'companies' => Company::orderBy('company_name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.include.companies.company_create');
    }

    public function store(CompanyRequest $request)
    {
        $company = Company::create($request->validated());

        return redirect()->route('company.details', $company)->with('success', 'Firma başarıyla eklendi.');
    }

    public function show(Company $company)
    {
        $company->load(['orders' => fn ($sorgu) => $sorgu->latest('id')]);

        return view('admin.include.companies.company_detail', compact('company'));
    }

    public function edit(Company $company)
    {
        return view('admin.include.companies.company_create', compact('company'));
    }

    public function update(CompanyRequest $request, Company $company)
    {
        $company->update($request->validated());

        return redirect()->route('company.details', $company)->with('success', 'Firma başarıyla güncellendi.');
    }
}
