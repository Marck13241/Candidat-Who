@extends('layouts.admin')
@section('title', 'Create Poll')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Create New Poll</h4>
        <a href="{{ route('admin.polls.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Polls
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.polls.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="official" class="form-label">Select Official <span class="text-danger">*</span></label>
                            <select class="form-control @error('official') is-invalid @enderror" id="official" name="official" required>
                                <option value="">Choose an official...</option>
                                @if(isset($officials['brgyofficials']) && $officials['brgyofficials']->count() > 0)
                                    <optgroup label="Barangay Officials">
                                        @foreach($officials['brgyofficials'] as $official)
                                            <option value="App\Models\Official:{{ $official->id }}" {{ old('official') == "App\Models\Official:{$official->id}" ? 'selected' : '' }}>
                                                {{ $official->name }} ({{ $official->position }})
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endif
                                @if(isset($officials['runningofficials']) && $officials['runningofficials']->count() > 0)
                                    <optgroup label="Running Officials">
                                        @foreach($officials['runningofficials'] as $official)
                                            <option value="App\Models\RunningOfficial:{{ $official->id }}" {{ old('official') == "App\Models\RunningOfficial:{$official->id}" ? 'selected' : '' }}>
                                                {{ $official->name }} ({{ $official->position }})
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endif
                                @if(isset($officials['runningsk']) && $officials['runningsk']->count() > 0)
                                    <optgroup label="Running SK Officials">
                                        @foreach($officials['runningsk'] as $official)
                                            <option value="App\Models\RunningSK:{{ $official->id }}" {{ old('official') == "App\Models\RunningSK:{$official->id}" ? 'selected' : '' }}>
                                                {{ $official->name }} ({{ $official->position }})
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endif
                                @if(isset($officials['currentsk']) && $officials['currentsk']->count() > 0)
                                    <optgroup label="Current SK Officials">
                                        @foreach($officials['currentsk'] as $official)
                                            <option value="App\Models\CurrentSK:{{ $official->id }}" {{ old('official') == "App\Models\CurrentSK:{$official->id}" ? 'selected' : '' }}>
                                                {{ $official->name }} ({{ $official->position }})
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endif
                            </select>
                            @error('official')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="question" class="form-label">Poll Question <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('question') is-invalid @enderror" id="question" name="question" value="{{ old('question') }}" required>
                            @error('question')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div id="options-container">
                            <label class="form-label">Poll Options <span class="text-danger">*</span></label>
                            <small class="form-text text-muted mb-2">Add at least 2 options for the poll.</small>

                            <div class="option-item mb-2">
                                <div class="input-group">
                                    <input type="text" class="form-control @error('options.0') is-invalid @enderror" name="options[]" placeholder="Option 1" value="{{ old('options.0') }}" required>
                                    <button type="button" class="btn btn-outline-danger remove-option" style="display: none;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                @error('options.0')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="option-item mb-2">
                                <div class="input-group">
                                    <input type="text" class="form-control @error('options.1') is-invalid @enderror" name="options[]" placeholder="Option 2" value="{{ old('options.1') }}" required>
                                    <button type="button" class="btn btn-outline-danger remove-option" style="display: none;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                @error('options.1')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <button type="button" class="btn btn-outline-primary" id="add-option">
                                <i class="fas fa-plus"></i> Add Option
                            </button>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Create Poll
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let optionCount = 2;

    document.getElementById('add-option').addEventListener('click', function() {
        optionCount++;
        const container = document.getElementById('options-container');
        const optionItem = document.createElement('div');
        optionItem.className = 'option-item mb-2';
        optionItem.innerHTML = `
            <div class="input-group">
                <input type="text" class="form-control" name="options[]" placeholder="Option ${optionCount}" required>
                <button type="button" class="btn btn-outline-danger remove-option">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `;
        container.appendChild(optionItem);
        updateRemoveButtons();
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-option') || e.target.closest('.remove-option')) {
            e.target.closest('.option-item').remove();
            optionCount--;
            updateRemoveButtons();
        }
    });

    function updateRemoveButtons() {
        const removeButtons = document.querySelectorAll('.remove-option');
        removeButtons.forEach(button => {
            button.style.display = optionCount > 2 ? 'block' : 'none';
        });
    }

    updateRemoveButtons();
});
</script>
@endpush
@endsection
