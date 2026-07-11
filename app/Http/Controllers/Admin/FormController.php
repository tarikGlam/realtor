<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Form;
use Illuminate\Http\Request;

class FormController extends Controller
{
    public function index()
    {
        $forms = Form::latest()->get();
        return view('admin.forms.index', compact('forms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'lead_type' => 'required|string',
            'fields' => 'nullable|json',
            'metadata_mapping' => 'nullable|json',
            'success_message' => 'nullable|string',
            'notification_email' => 'nullable|email'
        ]);

        Form::create([
            'title' => $request->title,
            'lead_type' => $request->lead_type,
            'fields' => json_decode($request->fields, true) ?? [],
            'metadata_mapping' => json_decode($request->metadata_mapping, true) ?? [],
            'success_message' => $request->success_message,
            'notification_email' => $request->notification_email,
            'is_active' => $request->has('is_active')
        ]);

        return redirect()->route('admin.forms.index')->with('success', 'Form created successfully.');
    }

    public function update(Request $request, Form $form)
    {
        $request->validate([
            'title' => 'required|string',
            'lead_type' => 'required|string',
            'fields' => 'nullable|json',
            'metadata_mapping' => 'nullable|json',
            'success_message' => 'nullable|string',
            'notification_email' => 'nullable|email'
        ]);

        $form->update([
            'title' => $request->title,
            'lead_type' => $request->lead_type,
            'fields' => json_decode($request->fields, true) ?? [],
            'metadata_mapping' => json_decode($request->metadata_mapping, true) ?? [],
            'success_message' => $request->success_message,
            'notification_email' => $request->notification_email,
            'is_active' => $request->has('is_active')
        ]);

        return redirect()->route('admin.forms.index')->with('success', 'Form updated successfully.');
    }

    public function destroy(Form $form)
    {
        $form->delete();
        return redirect()->route('admin.forms.index')->with('success', 'Form deleted successfully.');
    }
}
