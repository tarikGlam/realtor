@php
    $settings = is_string($block->settings) ? json_decode($block->settings, true) : ($block->settings ?? []);
    $title = $settings['title'] ?? 'Inquiries';
    $formId = $settings['form_id'] ?? null;
    $form = $formId ? \App\Models\Form::find($formId) : null;
@endphp

<section class="aura-section" style="background-color: var(--aura-bg);">
    <div class="aura-container">
        <div class="aura-grid">
            <div style="grid-column: 1 / 5;" class="gsap-mask">
                <h2>{{ $title }}</h2>
                <p style="color: var(--aura-text-muted); margin-top: 2rem;">
                    For all sales inquiries, media requests, and partnership opportunities, please complete the form.
                </p>
                <div style="margin-top: 4rem;">
                    <strong style="text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.05em; display: block; margin-bottom: 1rem;">Direct Contact</strong>
                    @if(setting('contact.email'))
                        <a href="mailto:{{ setting('contact.email') }}" style="display: block; font-size: 1.25rem; margin-bottom: 0.5rem;">{{ setting('contact.email') }}</a>
                    @endif
                    @if(setting('contact.phone'))
                        <a href="tel:{{ setting('contact.phone') }}" style="display: block; font-size: 1.25rem;">{{ setting('contact.phone') }}</a>
                    @endif
                </div>
            </div>
            
            <div style="grid-column: 7 / 13;" class="gsap-reveal">
                @if($form)
                    <form action="{{ route('forms.submit', $form->id) }}" method="POST" class="aura-form">
                        @csrf
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem 2rem;">
                            @foreach($form->fields as $field)
                                @php
                                    $fieldClass = ($field['type'] == 'textarea') ? 'grid-column: span 2;' : '';
                                    $required = isset($field['required']) && $field['required'] ? 'required' : '';
                                @endphp
                                <div style="{{ $fieldClass }} position: relative;">
                                    <label style="position: absolute; top: -1.5rem; left: 0; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--aura-text-muted);">{{ $field['label'] }} {!! $required ? '<span style="color:red">*</span>' : '' !!}</label>
                                    @if($field['type'] == 'textarea')
                                        <textarea name="{{ $field['name'] }}" {{ $required }} rows="4" style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--aura-text); padding: 0.5rem 0; font-family: inherit; font-size: 1rem; color: var(--aura-text); outline: none; resize: none;"></textarea>
                                    @elseif($field['type'] == 'select')
                                        <select name="{{ $field['name'] }}" {{ $required }} style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--aura-text); padding: 0.5rem 0; font-family: inherit; font-size: 1rem; color: var(--aura-text); outline: none; appearance: none; border-radius: 0;">
                                            <option value="" disabled selected>Select {{ $field['label'] }}</option>
                                            @foreach(explode(',', $field['options'] ?? '') as $option)
                                                <option value="{{ trim($option) }}">{{ trim($option) }}</option>
                                            @endforeach
                                        </select>
                                    @else
                                        <input type="{{ $field['type'] }}" name="{{ $field['name'] }}" {{ $required }} style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--aura-text); padding: 0.5rem 0; font-family: inherit; font-size: 1rem; color: var(--aura-text); outline: none; border-radius: 0;">
                                    @endif
                                </div>
                            @endforeach
                            <div style="grid-column: span 2; margin-top: 2rem;">
                                <button type="submit" class="aura-btn" style="width: 100%;">{{ $form->submit_button_text ?? 'Submit Inquiry' }}</button>
                            </div>
                        </div>
                    </form>
                @else
                    <p style="padding: 2rem; border: 1px solid var(--aura-border); text-align: center;">No form selected. Please configure this block in the admin.</p>
                @endif
            </div>
        </div>
    </div>
</section>
