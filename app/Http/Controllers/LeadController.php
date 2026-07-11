<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\Lead::latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $leads = $query->paginate(15);
        
        return view('admin.leads.index', compact('leads'));
    }

    public function show(\App\Models\Lead $lead)
    {
        return view('admin.leads.show', compact('lead'));
    }

    public function update(Request $request, \App\Models\Lead $lead)
    {
        $request->validate([
            'status' => 'required|in:new,contacted,closed',
        ]);

        $lead->update(['status' => $request->status]);

        return redirect()->route('leads.index')->with('success', 'Lead status updated.');
    }

    public function destroy(\App\Models\Lead $lead)
    {
        $lead->delete();
        return redirect()->route('leads.index')->with('success', 'Lead deleted.');
    }
}
