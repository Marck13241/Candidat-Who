@extends('layouts.admin')

@section('title', 'Projects')

@section('content')
<div class="relative">

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-6 pb-32"> <!-- pb-32 ensures space above footer -->
        <h1 class="text-2xl font-bold mb-4" style="color: #14b8a6;">Projects</h1>
        <a href="{{ route('admin.projects.create') }}" class="btn btn-primary mb-4 inline-block">Add Project</a>

        <div class="row g-4">
            @foreach($projects as $project)
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card shadow-sm border-0 h-100" style="background-color: rgba(20,184,166,0.05);">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold" style="color: #14b8a6;">{{ $project->title }}</h5>
                        <p class="mb-1"><strong>Status:</strong> {{ ucfirst($project->status) }}</p>
                        <p class="mb-1"><strong>Verified:</strong> {{ $project->verified ? 'Yes' : 'No' }}</p>
                        <p class="mb-1"><strong>Project Progress:</strong>{{ ['in progress' => 'In Progress', 'completed' => 'Completed', 'on hold' => 'On Hold' ][ $project->progress] ?? 'Unknown' }}</p>
                        <div class="bg-gray-200 rounded h-4 w-full mb-2">
                            <div class="bg-teal-500 h-4 rounded" style="width: {{ $project->progress }}%"></div>
                        </div>
                        @if($project->image)
                        <img src="{{ asset('storage/' . $project->image) }}" alt="Image" class="img-thumbnail mb-2 w-20 h-20 object-cover">
                        @endif
                        <p class="mb-2"><strong>Candidate:</strong> {{ $project->candidate ? ($project->candidate->position && str_starts_with($project->candidate->position, 'Former') ? 'Former Official: ' . ($project->candidate->full_name ?? $project->candidate->fname . ' ' . $project->candidate->lname) : ($project->candidate->full_name ?? $project->candidate->fname . ' ' . $project->candidate->lname)) : 'Former Official' }}</p>

                        <div class="mt-auto d-flex flex-wrap gap-2">
                            <a href="{{ route('admin.projects.show', $project) }}" class="btn btn-sm btn-info">View</a>
                            <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-sm" style="background-color: #14b8a6; color: white;">Edit</a>
                            @if(!$project->verified && auth()->guard('admin')->user()->isSuperAdmin())
                            <form method="POST" action="{{ route('admin.projects.verify', $project) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">Verify</button>
                            </form>
                            @endif
                            <form method="POST" action="{{ route('admin.projects.destroy', $project) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $projects->links() }}
        </div>
    </div>
</div>
@endsection
