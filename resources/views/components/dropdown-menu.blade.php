@props([
    'name',
    'id' => null,
    'value' => '',
    'options' => [],
    'placeholder' => 'Pilih Pilihan',
    'section' => null,
    'required' => false,
])

@php
    $inputId = $id ?? $name;
    $currentVal = (string) (old($name, $value) ?? '');
    
    // Normalize options into [ ['value' => ..., 'label' => ..., 'icon' => ...] ]
    $normalizedOptions = [];
    $selectedLabel = '';
    $selectedIcon = '';
    
    foreach ($options as $key => $opt) {
        if (is_array($opt)) {
            $optVal = (string) ($opt['value'] ?? $key);
            $optLabel = (string) ($opt['label'] ?? $optVal);
            $optIcon = (string) ($opt['icon'] ?? '');
        } else {
            $optVal = (string) (is_numeric($key) ? $opt : $key);
            $optLabel = (string) $opt;
            $optIcon = '';
        }
        $normalizedOptions[] = [
            'value' => $optVal,
            'label' => $optLabel,
            'icon' => $optIcon,
        ];
        if ($currentVal !== '' && $optVal === $currentVal) {
            $selectedLabel = $optLabel;
            $selectedIcon = $optIcon;
        }
    }
    
    if ($selectedLabel === '' && $currentVal !== '') {
        $selectedLabel = $currentVal;
    }
@endphp

<div class="porsis-dropdown-container position-relative w-100" data-dropdown-for="{{ $inputId }}">
    <input type="hidden" 
           name="{{ $name }}" 
           id="{{ $inputId }}" 
           value="{{ $currentVal }}" 
           class="porsis-dropdown-input track-field" 
           @if($section !== null) data-section="{{ $section }}" @endif 
           data-required="{{ $required ? 'true' : 'false' }}"
           @if($required) required @endif>

    <button type="button" 
            class="porsis-dropdown-trigger w-100 d-flex align-items-center justify-content-between px-3.5 py-2.5 rounded-xl shadow-xs"
            aria-expanded="false">
        <span class="d-flex align-items-center gap-2 text-truncate porsis-dropdown-label">
            @if($selectedIcon)
                <i class="{{ $selectedIcon }} porsis-dropdown-icon"></i>
            @else
                <i class="bi bi-circle-fill porsis-dropdown-icon" style="font-size: 0.45rem; opacity: 0.35;"></i>
            @endif
            <span class="porsis-dropdown-text {{ $currentVal !== '' ? 'porsis-text-selected' : 'porsis-text-placeholder' }}">
                {{ $selectedLabel !== '' ? $selectedLabel : $placeholder }}
            </span>
        </span>
        <span class="porsis-chevron ms-2 flex-shrink-0">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="m6 9 6 6 6-6"/>
            </svg>
        </span>
    </button>

    <div class="porsis-dropdown-menu position-absolute start-0 end-0 mt-2 p-1.5 rounded-xl flex-column gap-1">
        <div class="porsis-dropdown-options-list">
            @if(empty($normalizedOptions))
                <div class="px-3 py-2 text-muted small">Tidak ada pilihan</div>
            @else
                @foreach($normalizedOptions as $index => $opt)
                    <button type="button" 
                            class="porsis-dropdown-option w-100 d-flex align-items-center gap-2 px-3 py-2.5 rounded-lg border-0 text-start {{ $currentVal === $opt['value'] ? 'is-selected' : '' }}"
                            data-value="{{ $opt['value'] }}"
                            data-label="{{ $opt['label'] }}"
                            data-icon="{{ $opt['icon'] }}"
                            style="--item-index: {{ $index }};">
                        @if($opt['icon'])
                            <i class="{{ $opt['icon'] }} flex-shrink-0 option-icon" style="width: 20px; text-align: center;"></i>
                        @else
                            <i class="bi bi-check2 flex-shrink-0 option-icon {{ $currentVal === $opt['value'] ? 'opacity-100' : 'opacity-0' }}" style="width: 20px; text-align: center;"></i>
                        @endif
                        <span class="text-truncate small flex-grow-1 option-label">{{ $opt['label'] }}</span>
                        @if($currentVal === $opt['value'])
                            <i class="bi bi-check-circle-fill ms-auto small selected-check-icon"></i>
                        @endif
                    </button>
                @endforeach
            @endif
        </div>
    </div>
</div>
