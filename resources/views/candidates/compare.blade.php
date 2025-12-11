@extends($layout ?? 'layouts.user')

@section('content')
<div class="container mt-4">
    @php
        $isAdmin = isset($layout) && $layout === 'layouts.admin';
        $query = request('query');
        $type = request('type');
    @endphp

    <div class="row justify-content-center mb-4">
        <div class="col-md-10 col-lg-8">
            <div class="card bg-light border-0 shadow-lg">
                <div class="card-body">
                    <h4 class="text-center mb-3" style="color:#14b8a6;">Select Candidates to Compare</h4>
                    <form action="{{ $isAdmin ? route('admin.candidates.compare') : route('candidates.compare') }}" method="GET" class="row g-3">
                        <div class="col-md-4">
                            <select name="type" class="form-select form-select-lg" required>
                                <option value="">Select Type</option>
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

    @if($type)
        @php
            $typeLabel = isset($tables[$type]['label']) ? $tables[$type]['label'] : 'Candidates';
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

        <form action="{{ $isAdmin ? route('admin.candidates.compare.post') : route('candidates.compare.post') }}" method="POST" id="compareForm">
            @csrf
            <div class="d-flex justify-content-between align-items-center mb-3">
                <button type="submit" class="btn" style="background-color:#14b8a6; color:#fff; border:none;" id="compareBtn" disabled>
                    <i class="bi bi-bar-chart-line me-2"></i>Compare Selected (2 required)
                </button>
                <small class="text-muted">Select exactly 2 candidates to compare</small>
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
                            $showRoute = $isAdmin ? route('admin.brgyofficials.show', $candidate->id) : '#';
                        } elseif ($modelClass === 'App\Models\RunningOfficial') {
                            $showRoute = $isAdmin ? route('admin.runningofficials.show', $candidate->id) : '#';
                        } elseif ($modelClass === 'App\Models\CurrentSk') {
                            $showRoute = $isAdmin ? route('admin.currentsk.show', $candidate->id) : '#';
                        } elseif ($modelClass === 'App\Models\RunningSk') {
                            $showRoute = $isAdmin ? route('admin.runningsk.show', $candidate->id) : '#';
                        }
                    @endphp

                    <li class="list-group-item d-flex align-items-center hover-shadow" style="cursor: pointer;">
                        <div class="me-3">
                            <input type="checkbox" name="selected[]" value="{{ class_basename($candidate) }}-{{ $candidate->id }}" class="candidate-checkbox">
                        </div>
                        <a href="{{ $showRoute }}" class="text-decoration-none d-flex align-items-center flex-grow-1" onclick="{{ $showRoute === '#' ? 'alert(\"Profile viewing is not available for public users. Please contact an administrator.\"); return false;' : '' }}">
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
        </form>
    @else
        <div class="alert alert-info mb-3">
            <i class="bi bi-info-circle me-2"></i>Please select a candidate type to start comparing candidates.
        </div>
    @endif

    <div class="text-center mt-4">
        @php
            $backRoute = $isAdmin ? route('admin.candidates.index') : route('search');
            $backText = $isAdmin ? 'Back to Candidates' : 'Back to Search';
        @endphp
        <a href="{{ $backRoute }}" class="btn btn-secondary me-2">
            <i class="bi bi-arrow-left me-2"></i>{{ $backText }}
        </a>
    </div>
</div>

@if($type)
@verbatim
<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.candidate-checkbox');
    const compareBtn = document.getElementById('compareBtn');
    const compareForm = document.getElementById('compareForm');

    function updateButton() {
        const checkedCount = document.querySelectorAll('.candidate-checkbox:checked').length;
        compareBtn.disabled = checkedCount !== 2;
        if (checkedCount === 2) {
            compareBtn.innerHTML = '<i class="bi bi-bar-chart-line me-2"></i>Compare Selected';
        } else {
            compareBtn.innerHTML = '<i class="bi bi-bar-chart-line me-2"></i>Compare Selected (' + checkedCount + '/2 required)';
        }
    }

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const checkedCount = document.querySelectorAll('.candidate-checkbox:checked').length;
            if (checkedCount > 2) {
                this.checked = false;
                return;
            }
            updateButton();
        });
    });

    updateButton();
});
</script>
@endverbatim
@endif
