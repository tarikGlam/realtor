<section class="contact-form-block py-5" style="background-color: {{ $settings['bg_color'] ?? '#ffffff' }};">
    <div class="container">
        @if(!empty($content['heading']))
        <div class="row mb-5 text-center">
            <div class="col-12">
                <h2 style="color: {{ $settings['text_color'] ?? '#333' }}">{{ $content['heading'] }}</h2>
                @if(!empty($content['subheading']))
                    <p class="lead text-muted">{{ $content['subheading'] }}</p>
                @endif
            </div>
        </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-md-8">
                @php
                    $formId = $content['form_id'] ?? null;
                    $form = $formId ? \App\Models\Form::find($formId) : null;
                @endphp

                @if($form && $form->is_active)
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif
                            @if(session('error'))
                                <div class="alert alert-danger">{{ session('error') }}</div>
                            @endif

                            <form action="{{ route('forms.submit', $form->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                
                                <div class="row">
                                    @php $fields = $form->fields ?? []; @endphp
                                    @foreach($fields as $field)
                                        <div class="col-md-{{ $field['width'] ?? '12' }} mb-3">
                                            <label class="form-label font-weight-bold">{{ $field['label'] }} {!! !empty($field['required']) ? '<span class="text-danger">*</span>' : '' !!}</label>
                                            
                                            @if($field['type'] === 'textarea')
                                                <textarea name="{{ $field['name'] }}" class="form-control" placeholder="{{ $field['placeholder'] ?? '' }}" {{ !empty($field['required']) ? 'required' : '' }} rows="4"></textarea>
                                            
                                            @elseif($field['type'] === 'select')
                                                <select name="{{ $field['name'] }}" class="form-control" {{ !empty($field['required']) ? 'required' : '' }}>
                                                    <option value="">{{ $field['placeholder'] ?? 'Select Option' }}</option>
                                                    @foreach(explode(',', $field['options'] ?? '') as $option)
                                                        <option value="{{ trim($option) }}">{{ trim($option) }}</option>
                                                    @endforeach
                                                </select>
                                                
                                            @elseif($field['type'] === 'checkbox')
                                                <div class="form-check">
                                                    <input type="checkbox" name="{{ $field['name'] }}" value="1" class="form-check-input" id="chk_{{ $field['name'] }}" {{ !empty($field['required']) ? 'required' : '' }}>
                                                    <label class="form-check-label" for="chk_{{ $field['name'] }}">{{ $field['placeholder'] ?? $field['label'] }}</label>
                                                </div>
                                                
                                            @else
                                                <input type="{{ $field['type'] ?? 'text' }}" name="{{ $field['name'] }}" class="form-control" placeholder="{{ $field['placeholder'] ?? '' }}" {{ !empty($field['required']) ? 'required' : '' }}>
                                            @endif
                                            
                                            @error($field['name'])
                                                <span class="text-danger small">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    @endforeach
                                </div>
                                
                                <div class="text-center mt-4">
                                    <button type="submit" class="btn btn-primary btn-lg px-5" style="background-color: var(--primary-color); border-color: var(--primary-color);">
                                        {{ $form->submit_button_text ?? 'Submit' }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="alert alert-warning text-center">
                        Form not configured or disabled.
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
