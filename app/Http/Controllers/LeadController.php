<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Note;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index()
    {
        $leads = Lead::latest()->paginate(10);
        return view('leads.index', compact('leads'));
    }

    public function create()
    {
        return view('leads.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string',
            'email' => 'required|email|unique:leads,email',
            'phone' => 'required|numeric|digits:10',
        ]);

        Lead::create($request->only(['name', 'email', 'phone']));

        return redirect()->route('leads.index')
            ->with('success', 'Lead created successfully');
    }

    public function show(Lead $lead)
    {
        $lead->load('notes');
        return view('leads.show', compact('lead'));
    }

    public function storeNote(Request $request, Lead $lead)
    {
        $request->validate([
            'note' => 'required|string',
        ]);

        $lead->notes()->create([
            'note' => $request->note,
        ]);

        return redirect()->route('leads.show', $lead->id)
            ->with('success', 'Note added successfully');
    }
}
