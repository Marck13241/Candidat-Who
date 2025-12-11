@extends('layouts.user')

@section('title', (!empty($project->title) ? $project->title : 'Project') . ' - Project Details')

@section('content')
<div class="container">
    <h1>{{ !empty($project->title) ? $project->title : 'Untitled Project' }}</h1>
    @if($project->images && count($project->images) > 0)
        <p><strong>Progress Images:</strong></p>
        <div id="project-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach($project->images as $index => $image)
                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                        <div class="position-relative">
                            <img src="{{ asset('storage/' . $image['path']) }}" class="d-block w-100" alt="Project Progress" style="max-height: 600px; object-fit: cover;">
                            <div class="position-absolute bottom-0 start-0 bg-dark bg-opacity-75 text-white p-2 m-2 rounded">
                                {{ \Carbon\Carbon::parse($image['date'])->format('M d, Y') }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @if(count($project->images) > 1)
                <button class="carousel-control-prev" type="button" data-bs-target="#project-carousel" data-bs-slide="prev" style="background-color: rgba(0,0,0,0.5); border-radius: 50%; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; position: absolute; top: 50%; left: 10px; transform: translateY(-50%); z-index: 10;">
                    <span class="carousel-control-prev-icon" aria-hidden="true" style="filter: invert(1);"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#project-carousel" data-bs-slide="next" style="background-color: rgba(0,0,0,0.5); border-radius: 50%; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; position: absolute; top: 50%; right: 10px; transform: translateY(-50%); z-index: 10;">
                    <span class="carousel-control-next-icon" aria-hidden="true" style="filter: invert(1);"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            @endif
        </div>
    @endif
    <div class="d-flex justify-content-between mb-3">
        <p><strong>Candidate:</strong> {{ $project->candidate ? ($project->candidate->position && str_starts_with($project->candidate->position, 'Former') ? 'Former Official: ' . ($project->candidate->fullName ?? $project->candidate->fname . ' ' . $project->candidate->lname) : ($project->candidate->fullName ?? $project->candidate->fname . ' ' . $project->candidate->lname)) : 'Former Official' }}</p>
        <p><strong>Progress:</strong> {{ ucwords(str_replace('_', ' ', $project->progress)) }}</p>
        <p><strong>Status:</strong> {{ ucwords(str_replace('_', ' ', $project->status)) }}</p>
    </div>
    <p><strong>Description:</strong> {{ $project->description }}</p>
    <p><strong>Start Date:</strong> {{ $project->start_date ? $project->start_date->format('M d, Y') : 'N/A' }} &nbsp;&nbsp;&nbsp; <strong>End Date:</strong> {{ $project->end_date ? $project->end_date->format('M d, Y') : 'N/A' }}</p>

    <a href="{{ route('user.projects.index') }}" class="btn btn-secondary">Back</a>
</div>

@endsection


