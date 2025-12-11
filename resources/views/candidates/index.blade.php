@extends($layout ?? 'layouts.user')

@section('content')
<div class="container mt-4">
    @php
        $isAdmin = isset($layout) && $layout === 'layouts.admin';
        $query = request('query');
    @endphp

    @if($isAdmin)
        <!-- Admin Search Form -->
        <div class="row justify-content-center mb-4">
            <div class="col-md-10 col-lg-8">
                <div class="card bg-light border-0 shadow-lg">
                    <div class="card-body">
                        <form action="{{ route('admin.candidates.index') }}" method="GET" class="row g-3">
                            <div class="col-md-4">
                                <select name="type" class="form-select form-select-lg">
                                    <option value="">All Types</option>
                                    @foreach($tables ?? [] as $key => $table)
                                        <option value="{{ $key }}" {{ $type == $key ? 'selected' : '' }}>{{ $table['label'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <input type="text"
                                       name="query"
                                       class="form-control form-control-lg"
                                       placeholder="Search by name or position..."
                                       value="{{ $query }}">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-lg w-100" style="background-color:#14b8a6; color:#fff; border:none;">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </form>
                        <div class="text-center mt-2">
                            <small class="text-muted">Filter by type and search by name or position</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- User Search Form -->
        <div class="row justify-content-center mb-4">
            <div class="col-md-10 col-lg-8">
                <div class="card bg-light border-0 shadow-lg">
                    <div class="card-body">
                        <form action="{{ route('search') }}" method="GET" class="row g-3">
                            <div class="col-md-4">
                                <select name="type" class="form-select form-select-lg" required>
                                    @foreach($tables ?? [] as $key => $table)
                                        <option value="{{ $key }}" {{ $type == $key ? 'selected' : '' }}>{{ $table['label'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <input type="text"
                                       name="query"
                                       class="form-control form-control-lg"
                                       placeholder="Search by name or position..."
                                       value="{{ $query }}">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-lg w-100" style="background-color:#14b8a6; color:#fff; border:none;">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </form>
                        <div class="text-center mt-2">
                            <small class="text-muted">Filter by type and search by name or position</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @php
        $typeLabel = isset($tables[$type]['label']) ? $tables[$type]['label'] : 'All Candidates';
    @endphp
    @if($query)
        <h3 style="color:#14b8a6;">{{ $typeLabel }} - Search Results for "{{ $query }}"</h3>
    @else
        <h3 style="color:#14b8a6;">{{ $typeLabel }}</h3>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if(!empty($type))
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="{{ $isAdmin ? route('admin.candidates.compare', ['type' => $type, 'query' => $query]) : route('candidates.compare', ['type' => $type, 'query' => $query]) }}" class="btn" style="background-color:#14b8a6; color:#fff; border:none;">
                <i class="bi bi-bar-chart-line me-2"></i>Compare Candidates
            </a>
            <small class="text-muted">Go to comparison page to select candidates</small>
        </div>

            <ul class="list-group mt-3">
                @forelse($candidates as $candidate)
                    @php
                        // Full name
                        $fullName = $candidate->name
                            ?? ($candidate->fname . ' ' . ($candidate->middle_initial ?? '') . ' ' . ($candidate->lname ?? ''));

                        // Show route
                        $showRoute = '';
                        $modelClass = get_class($candidate);
                        if ($modelClass === 'App\Models\Official') {
                            $showRoute = $isAdmin ? route('admin.brgyofficials.show', $candidate->id) : route('brgyofficials.show', $candidate->id);
                        } elseif ($modelClass === 'App\Models\RunningOfficial') {
                            $showRoute = $isAdmin ? route('admin.runningofficials.show', $candidate->id) : route('runningofficials.show', $candidate->id);
                        } elseif ($modelClass === 'App\Models\CurrentSk') {
                            $showRoute = $isAdmin ? route('admin.currentsk.show', $candidate->id) : route('currentsk.show', $candidate->id);
                        } elseif ($modelClass === 'App\Models\RunningSk') {
                            $showRoute = $isAdmin ? route('admin.runningsk.show', $candidate->id) : route('runningsk.show', $candidate->id);
                        }
                    @endphp

                    <li class="list-group-item d-flex align-items-center hover-shadow" style="cursor: pointer;">
                        <a href="{{ $showRoute }}" class="text-decoration-none d-flex align-items-center flex-grow-1">
                            <!-- Candidate Photo -->
                            @if(!empty($candidate->photo))
                                <img src="{{ asset('storage/' . $candidate->photo) }}"
                                     alt="{{ $fullName }}"
                                     class="me-3"
                                     style="width: 80px; height: 80px; object-fit: cover; border-radius: 50%;">
                            @else
                                <img src="{{ asset('images/default-avatar.png') }}"
                                     alt="No Photo"
                                     class="me-3"
                                     style="width: 80px; height: 80px; object-fit: cover; border-radius: 50%;">
                            @endif

                            <!-- Name & Position -->
                            <div class="flex-grow-1">
                                <strong style="color:#14b8a6;">{{ $fullName }}</strong><br>
                                @isset($candidate->position)
                                    <span class="text-muted">{{ $candidate->position }}</span>
                                @endisset
                            </div>

                            @php
                                $showRoute = '#';
                                $class = get_class($candidate);

                                if ($class === 'App\Models\Official') {
                                    $showRoute = $isAdmin ? route('admin.brgyofficials.index') : route('brgyofficials.index');
                                } elseif ($class === 'App\Models\RunningOfficial') {
                                    $showRoute = $isAdmin ? route('admin.runningofficials.index') : route('runningofficials.index');
                                } elseif ($class === 'App\Models\CurrentSk') {
                                    $showRoute = $isAdmin ? route('admin.currentsk.index') : route('currentsk.index');
                                } elseif ($class === 'App\Models\RunningSk') {
                                    $showRoute = $isAdmin ? route('admin.runningsk.index') : route('runningsk.index');
                                }
                            @endphp

                            <div class="text-end" style="cursor: pointer;" onclick="window.location='{{ $showRoute }}'">
                                <small class="text-muted">View →</small>
                            </div>

                        </a>
                    </li>
                @empty
                    <li class="list-group-item">No candidates found.</li>
                @endforelse
            </ul>
    @elseif(empty($type))
        <div class="alert alert-info mb-3">
            <i class="bi bi-info-circle me-2"></i>Please select a candidate type to enable comparison within the same bracket.
        </div>

        <ul class="list-group mt-3">
            @forelse($candidates as $candidate)
                @php
                    // Full name
                    $fullName = $candidate->name
                        ?? ($candidate->fname . ' ' . ($candidate->middle_initial ?? '') . ' ' . ($candidate->lname ?? ''));

                    // Show route
                    $showRoute = '';
                    $modelClass = get_class($candidate);
                    if ($modelClass === 'App\Models\Official') {
                        $showRoute = $isAdmin ? route('admin.brgyofficials.show', $candidate->id) : route('brgyofficials.show', $candidate->id);
                    } elseif ($modelClass === 'App\Models\RunningOfficial') {
                        $showRoute = $isAdmin ? route('admin.runningofficials.show', $candidate->id) : route('runningofficials.show', $candidate->id);
                    } elseif ($modelClass === 'App\Models\CurrentSk') {
                        $showRoute = $isAdmin ? route('admin.currentsk.show', $candidate->id) : route('currentsk.show', $candidate->id);
                    } elseif ($modelClass === 'App\Models\RunningSk') {
                        $showRoute = $isAdmin ? route('admin.runningsk.show', $candidate->id) : route('runningsk.show', $candidate->id);
                    }
                @endphp

                <li class="list-group-item d-flex align-items-center hover-shadow" style="cursor: pointer;">
                    <a href="{{ $showRoute }}" class="text-decoration-none d-flex align-items-center flex-grow-1">
                        <!-- Candidate Photo -->
                        @if(!empty($candidate->photo))
                            <img src="{{ asset('storage/' . $candidate->photo) }}"
                                 alt="{{ $fullName }}"
                                 class="me-3"
                                 style="width: 80px; height: 80px; object-fit: cover; border-radius: 50%;">
                        @else
                            <img src="{{ asset('images/default-avatar.png') }}"
                                 alt="No Photo"
                                 class="me-3"
                                 style="width: 80px; height: 80px; object-fit: cover; border-radius: 50%;">
                        @endif

                        <!-- Name & Position -->
                        <div class="flex-grow-1">
                            <strong style="color:#14b8a6;">{{ $fullName }}</strong><br>
                            @isset($candidate->position)
                                <span class="text-muted">{{ $candidate->position }}</span>
                            @endisset
                        </div>

                        <div class="text-end">
                            <small class="text-muted">View →</small>
                        </div>
                    </a>
                </li>
            @empty
                <li class="list-group-item">No candidates found.</li>
            @endforelse
        </ul>
    @endif

    <div class="text-center mt-4">
        @php
            $dashboardRoute = $isAdmin ? route('admin.home') : route('user.home');
            $dashboardText = $isAdmin ? 'Back to Admin Dashboard' : 'Back to Dashboard';
        @endphp
        <a href="{{ $dashboardRoute }}" class="btn btn-secondary">
            <i class="bi bi-house me-2"></i>{{ $dashboardText }}
        </a>
    </div>
</div>


@endsection

<style>
.hover-shadow:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1) !important;
    transform: translateY(-2px);
    transition: all 0.2s ease;
}

.list-group-item {
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    margin-bottom: 0.5rem;
}

.list-group-item:hover {
    background-color: #f8f9fa;
}
</style>
