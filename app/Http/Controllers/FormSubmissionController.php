<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class FormSubmissionController extends Controller
{
    public function store(Request $request, Form $form)
    {
        if (!$form->is_active) {
            return back()->with('error', 'This form is currently disabled.');
        }

        // Build dynamic validation rules based on form fields
        $rules = [];
        $fields = $form->fields ?? [];
        foreach ($fields as $field) {
            if (!empty($field['required'])) {
                $rules[$field['name']] = 'required';
            }
        }
        $request->validate($rules);

        // Map inputs to lead columns based on metadata_mapping
        $mapping = $form->metadata_mapping ?? [];
        
        $leadData = [
            'source' => url()->previous(),
            'lead_type' => $form->lead_type,
            'message' => 'Submitted via form: ' . $form->title
        ];

        // Store all raw data in a metadata array first
        $metadata = $request->except(['_token']);

        // Apply mapping to top-level columns if they exist
        foreach ($mapping as $inputKey => $columnKey) {
            if ($request->has($inputKey)) {
                if (in_array($columnKey, ['name', 'email', 'phone', 'subject', 'message', 'project_id'])) {
                    $leadData[$columnKey] = $request->input($inputKey);
                } else if (str_starts_with($columnKey, 'metadata.')) {
                    $metaKey = substr($columnKey, 9);
                    $metadata[$metaKey] = $request->input($inputKey);
                }
            }
        }
        
        // Save unmapped or explicitly mapped metadata in the JSON column
        $leadData['metadata'] = $metadata;

        $lead = Lead::create($leadData);

        // Optionally send notification email
        if (!empty($form->notification_email)) {
            // We can send a simple raw email for now, or build a Mailable
            try {
                $body = "New lead submitted from form: {$form->title}\n\n";
                foreach ($metadata as $key => $val) {
                    $body .= ucfirst($key) . ": " . (is_array($val) ? json_encode($val) : $val) . "\n";
                }
                Mail::raw($body, function($msg) use ($form) {
                    $msg->to($form->notification_email)
                        ->subject('New Lead: ' . $form->title);
                });
            } catch (\Exception $e) {
                \Log::error('Form submission email failed: ' . $e->getMessage());
            }
        }

        $successMsg = $form->success_message ?: 'Thank you! We will get back to you soon.';
        return back()->with('success', $successMsg);
    }
}
