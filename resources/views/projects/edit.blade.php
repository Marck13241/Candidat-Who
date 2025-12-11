@extends('layouts.admin')

@section('title', 'Edit Project')

@section('content')
<div class="container">
    <h1>Edit Project</h1>
    <form method="POST" action="{{ route('admin.projects.update', $project) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ $project->title }}" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3">{{ $project->description }}</textarea>
        </div>
        <div class="row mb-3">
            <div class="col-md-4">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="previous" {{ $project->status == 'previous' ? 'selected' : '' }}>Previous</option>
                    <option value="current" {{ $project->status == 'current' ? 'selected' : '' }}>Current</option>
                    <option value="upcoming" {{ $project->status == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                </select>
                @error('status')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4">
                <label for="start_date" class="form-label">Start Date</label>
                <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $project->start_date ? $project->start_date->format('Y-m-d') : '' }}">
            </div>
            <div class="col-md-4">
                <label for="end_date" class="form-label">End Date</label>
                <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $project->end_date ? $project->end_date->format('Y-m-d') : '' }}">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="progress" class="form-label">Progress</label>
                <select class="form-select" id="progress" name="progress" required>
                    <option value="not started" {{ $project->progress == 'not started' ? 'selected' : '' }}>Not Started</option>
                    <option value="in progress" {{ $project->progress == 'in progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="completed" {{ $project->progress == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="on hold" {{ $project->progress == 'on hold' ? 'selected' : '' }}>On Hold</option>
                </select>
            </div>
            <div class="col-md-6">
                <label for="candidate" class="form-label">Candidate</label>
                <select class="form-select" id="candidate" name="candidate" required>
                    <optgroup label="Officials">
                        @foreach($candidates->where('type', 'Official') as $candidate)
                        <option value="{{ $candidate['type'] }}:{{ $candidate['id'] }}" {{ $selected == $candidate['type'] . ':' . $candidate['id'] ? 'selected' : '' }}>
                            {{ $candidate['name'] }}
                        </option>
                        @endforeach
                    </optgroup>
                    <optgroup label="Running Officials">
                        @foreach($candidates->where('type', 'RunningOfficial') as $candidate)
                        <option value="{{ $candidate['type'] }}:{{ $candidate['id'] }}" {{ $selected == $candidate['type'] . ':' . $candidate['id'] ? 'selected' : '' }}>
                            {{ $candidate['name'] }}
                        </option>
                        @endforeach
                    </optgroup>
                    <optgroup label="Current SK">
                        @foreach($candidates->where('type', 'CurrentSK') as $candidate)
                        <option value="{{ $candidate['type'] }}:{{ $candidate['id'] }}" {{ $selected == $candidate['type'] . ':' . $candidate['id'] ? 'selected' : '' }}>
                            {{ $candidate['name'] }}
                        </option>
                        @endforeach
                    </optgroup>
                    <optgroup label="Running SK">
                        @foreach($candidates->where('type', 'RunningSK') as $candidate)
                        <option value="{{ $candidate['type'] }}:{{ $candidate['id'] }}" {{ $selected == $candidate['type'] . ':' . $candidate['id'] ? 'selected' : '' }}>
                            {{ $candidate['name'] }}
                        </option>
                        @endforeach
                    </optgroup>
                </select>
                @error('candidate')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Progress Images</label>
            <div id="existing-images">
                @if($project->images)
                    @foreach($project->images as $index => $image)
                        <div class="existing-image mb-2 p-2 border">
                            <img src="{{ asset('storage/' . $image['path']) }}" alt="Current Progress Image" class="img-fluid mb-1" style="max-width: 200px;">
                            <input type="hidden" name="existing_images[]" value="{{ $image['path'] }}">
                            <input type="date" class="form-control d-inline-block w-auto" name="existing_image_dates[]" value="{{ $image['date'] }}">
                            <input type="text" class="form-control d-inline-block w-auto" name="existing_image_labels[]" value="{{ $image['label'] ?? '' }}" placeholder="Label">
                            <button type="button" class="btn btn-sm btn-danger remove-existing">Remove</button>
                        </div>
                    @endforeach
                @endif
            </div>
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
                    <input type="text" class="form-control" name="image_labels[]" placeholder="Label">
                    <input type="date" class="form-control mb-1" name="image_dates[]" placeholder="Date taken">
                    <button type="button" class="btn btn-sm btn-danger remove-image">Remove</button>
                `;
                container.appendChild(group);
            });
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-image')) {
                    e.target.parentElement.remove();
                }
                if (e.target.classList.contains('remove-existing')) {
                    e.target.parentElement.remove();
                }
            });
        </script>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
