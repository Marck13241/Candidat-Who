@extends('layouts.admin')

@section('title', 'Create Project')

@section('content')
<div class="container">
    <h1>Create Project</h1>
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('admin.projects.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="col-md-6">
                <label for="candidate" class="form-label">Candidate</label>
                <select class="form-select" id="candidate" name="candidate" required>
                    <optgroup label="Barangay Officials">
                        @foreach($candidates->where('type', 'Official') as $candidate)
                        <option value="{{ $candidate['type'] }}:{{ $candidate['id'] }}" {{ isset($selected) && $selected == $candidate['type'] . ':' . $candidate['id'] ? 'selected' : '' }}>
                            {{ $candidate['name'] }}
                        </option>
                        @endforeach
                    </optgroup>
                    <optgroup label="SK Officials">
                        @foreach($candidates->where('type', 'CurrentSK') as $candidate)
                        <option value="{{ $candidate['type'] }}:{{ $candidate['id'] }}" {{ isset($selected) && $selected == $candidate['type'] . ':' . $candidate['id'] ? 'selected' : '' }}>
                            {{ $candidate['name'] }}
                        </option>
                        @endforeach
                    </optgroup>
                </select>
            </div>
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <select class="form-select" id="title" name="title" required>
                <option value="">Select a title</option>
            </select>
        </div>
        <script>
            // Store candidate platforms data
            const candidatesData = @json($candidates->toArray());

            // Function to populate title options based on selected candidate
            function populateTitles() {
                const candidateSelect = document.getElementById('candidate');
                const titleSelect = document.getElementById('title');
                const selectedValue = candidateSelect.value;

                // Clear existing options except the first one
                titleSelect.innerHTML = '<option value="">Select a title</option>';

                if (selectedValue) {
                    // Parse candidate type and id
                    const [type, id] = selectedValue.split(':');
                    const candidate = candidatesData.find(c => c.type === type && c.id == id);

                    if (candidate && candidate.platform && Array.isArray(candidate.platform)) {
                        candidate.platform.forEach(platform => {
                            const option = document.createElement('option');
                            option.value = platform;
                            option.textContent = platform;
                            titleSelect.appendChild(option);
                        });
                    }
                }
            }

            // Add event listener to candidate select
            document.getElementById('candidate').addEventListener('change', populateTitles);

            // Populate titles on page load if candidate is pre-selected
            document.addEventListener('DOMContentLoaded', populateTitles);
        </script>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
        </div>
        <div class="row mb-3">
            <div class="col-md-4">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="previous">Previous</option>
                    <option value="current">Current</option>
                    <option value="upcoming">Upcoming</option>
                </select>
            </div>
            <div class="col-md-4">
                <label for="start_date" class="form-label">Start Date</label>
                <input type="date" class="form-control" id="start_date" name="start_date">
            </div>
            <div class="col-md-4">
                <label for="end_date" class="form-label">End Date</label>
                <input type="date" class="form-control" id="end_date" name="end_date">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="progress" class="form-label">Project Progress</label>
                <select class="form-select" id="progress" name="progress" required>
                    <option value="in progress">In Progress</option>
                    <option value="completed">Completed</option>
                    <option value="on hold">On Hold</option>
                </select>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Progress Images</label>
            <div id="images-container">
                <div class="image-input-group mb-2">
                    <input type="file" class="form-control mb-1" name="images[]" accept="image/*">
                    <input type="text" class="form-control" name="label" placeholder="Label">
                    <input type="date" class="form-control" name="image_dates[]" placeholder="Date taken">
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary" id="add-image">Add Another Image</button>
        </div>
        <script>
            document.getElementById('add-image').addEventListener('click', function() {
                const container = document.getElementById('images-container');
                const group = document.createElement('div');
                group.className = 'image-input-group mb-2';
                group.innerHTML = `
                    <input type="file" class="form-control mb-1" name="images[]" accept="image/*">
                    <input type="date" class="form-control" name="image_dates[]" placeholder="Date taken">
                    <button type="button" class="btn btn-sm btn-danger remove-image">Remove</button>
                `;
                container.appendChild(group);
            });
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-image')) {
                    e.target.parentElement.remove();
                }
            });
        </script>
        <button type="submit" class="btn btn-primary">Create</button>
    </form>
</div>
@endsection
