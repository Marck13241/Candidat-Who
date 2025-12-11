@extends('layouts.user')

@section('title', 'Projects')

@section('content')
<div class="flex flex-col min-h-screen">
    <div class="flex-grow">
        <h1 class="text-2xl font-bold mb-4">Officials Projects</h1>
        <table class="table table-striped table-bordered w-full">
    <thead>
        <tr>
            <th>Title</th>
            <th>Status</th>
            <th>Project Progress</th>
            <th>Candidate</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($projects as $project)
        <tr>
            <td>{{ $project->title }}</td>
            <td>{{ ucfirst($project->status) }}</td>
            <td>
                <p class="text-sm mb-1">{{ [ 'in progress' => 'In Progress', 'completed' => 'Completed', 'on hold' => 'On Hold'][$project->progress] ?? 'Unknown' }}</p>
            </td>
            <td>{{ $project->candidate ? ($project->candidate->position && str_starts_with($project->candidate->position, 'Former') ? 'Former Official: ' . ($project->candidate->fullName ?? $project->candidate->fname . ' ' . $project->candidate->lname) : ($project->candidate->fullName ?? $project->candidate->fname . ' ' . $project->candidate->lname)) : 'Former Official' }}</td>
            <td>
                <a href="{{ route('user.projects.show', $project) }}" class="btn btn-sm btn-info">View</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
<div class="mt-4">
    {{ $projects->links() }}
</div>
@endsection
