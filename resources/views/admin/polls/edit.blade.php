@extends('layouts.admin')
@section('title', 'Edit Poll')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Edit Poll</h4>
        <a href="{{ route('admin.polls.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Polls
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.polls.update', $poll) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="question" class="form-label">Poll Question <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('question') is-invalid @enderror" id="question" name="question" value="{{ old('question', $poll->question) }}" required>
                            @error('question')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div id="options-container">
                            <label class="form-label">Poll Options <span class="text-danger">*</span></label>
                            <small class="form-text text-muted mb-2">Add at least 2 options for the poll. Note: Editing options will reset all vote counts.</small>

                            @foreach($poll->options as $index => $option)
                                <div class="option-item mb-2">
                                    <div class="input-group">
                                        <input type="text" class="form-control @error('options.' . $index) is-invalid @enderror" name="options[]" value="{{ old('options.' . $index, $option->option_text) }}" required>
                                        <button type="button" class="btn btn-outline-danger remove-option" style="display: {{ $poll->options->count() > 2 ? 'block' : 'none' }};">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                    @error('options.' . $index)
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endforeach
                        </div>

                        <div class="mb-3">
                            <button type="button" class="btn btn-outline-primary" id="add-option">
                                <i class="fas fa-plus"></i> Add Option
                            </button>
                        </div>

                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Warning:</strong> Updating the poll options will reset all existing vote counts to zero.
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Poll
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
    let optionCount = {{ $poll->options->count() }};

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
