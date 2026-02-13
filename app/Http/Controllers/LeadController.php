<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'company' => ['nullable', 'string', 'max:160'],
            'phone' => ['required', 'string', 'max:25', 'regex:/^\+?[0-9\-\s\(\)]{10,25}$/'],
            'email' => ['nullable', 'email', 'max:160'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $data['status'] = 'new';

        Lead::create($data);

        return redirect('/')
            ->with('lead_success', 'Спасибо, заявка отправлена. Мы свяжемся с вами в ближайшее время.');
    }
}
