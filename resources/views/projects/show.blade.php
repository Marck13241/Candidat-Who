@extends('layouts.admin')

@section('title', 'Project Details')

@section('content')
<div class="container">
    <h1>{{ $project->title }}</h1>
    @if($project->images && count($project->images) > 0)
        <p><strong>Progress Images:</strong></p>
        <div id="project-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
            <div class="carousel-inner">
                @foreach($project->images as $index => $image)
                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                        <div class="position-relative">
                            <img src="{{ asset('storage/' . $image['path']) }}" class="d-block w-100" alt="Project Progress" style="max-height: 600px; object-fit: cover;">
                            <div class="position-absolute top-0 start-0 bg-dark bg-opacity-75 text-white p-2 m-2 rounded">
                                {{ $image['label'] ?? 'No Label' }}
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
        <p><strong>Candidate:</strong> {{ $project->candidate ? ($project->candidate->position && str_starts_with($project->candidate->position, 'Former') ? 'Former Official: ' . ($project->candidate->full_name ?? $project->candidate->fname . ' ' . $project->candidate->lname) : ($project->candidate->full_name ?? $project->candidate->fname . ' ' . $project->candidate->lname)) : 'Former Official' }}</p>
        <p><strong>Project Progress:</strong> {{ ucwords(str_replace('_', ' ', $project->progress)) }}</p>
        <p><strong>Status:</strong> {{ ucwords(str_replace('_', ' ', $project->status)) }}</p>
    </div>
    <p><strong>Description:</strong> {{ $project->description }}</p>
    <p><strong>Start Date:</strong> {{ $project->start_date ? $project->start_date->format('M d, Y') : 'N/A' }} &nbsp;&nbsp;&nbsp; <strong>End Date:</strong> {{ $project->end_date ? $project->end_date->format('M d, Y') : 'N/A' }}</p>

    <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Back</a>
    <a href="{{ route('admin.projects.edit', $project) }}" class="btn" style="background-color: #14b8a6; border-color: #14b8a6; color: white;">Edit</a>
    @if(!$project->verified && auth()->guard('admin')->user()->isSuperAdmin())
    <form method="POST" action="{{ route('admin.projects.verify', $project) }}" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-success">Verify</button>
    </form>
    @endif
</div>

@endsection


