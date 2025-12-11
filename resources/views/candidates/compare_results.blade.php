@extends($layout)

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<div class="container mt-4">
    <h3 style="color:#14b8a6;">Candidate Comparison</h3>

    <div class="table-responsive mt-3">
        <table class="table table-bordered text-center align-top">
            <thead class="table-light">
                <tr>
                    <th>Attribute</th>
                    @foreach($candidates as $candidate)
                        <th>
                            <!-- Photo -->
                            <img src="{{ $candidate->photo ? asset('storage/'.$candidate->photo) : 'https://via.placeholder.com/150' }}"
                                 alt="Photo"
                                 class="rounded-md mb-2"
                                 style="width:150px; height:150px; object-fit:cover;"><br>
                            <!-- Full Name -->
                            <strong>{{ $candidate->full_name ?? ($candidate->fname . ' ' . ($candidate->middle_initial ?? '') . ' ' . $candidate->lname) }}</strong><br>
                            <!-- Position -->
                            <span class="text-muted">{{ $candidate->position ?? 'N/A' }}</span>
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Age</strong></td>
                    @foreach($candidates as $candidate)
                        <td>
                            @isset($candidate->birthdate)
                                {{ \Carbon\Carbon::parse($candidate->birthdate)->age }} years
                            @else
                                N/A
                            @endisset
                        </td>
                    @endforeach
                </tr>

                <tr>
                    <td><strong>Gender</strong></td>
                    @foreach($candidates as $candidate)
                        <td>{{ $candidate->gender ?? 'N/A' }}</td>
                    @endforeach
                </tr>

                <tr>
                    <td><strong>Birthdate</strong></td>
                    @foreach($candidates as $candidate)
                        <td>{{ $candidate->birthdate ? \Carbon\Carbon::parse($candidate->birthdate)->format('M d, Y') : 'N/A' }}</td>
                    @endforeach
                </tr>

                <tr>
                    <td><strong>Address</strong></td>
                    @foreach($candidates as $candidate)
                        <td>{{ $candidate->address ?? 'N/A' }}</td>
                    @endforeach
                </tr>

                <tr>
                    <td><strong>Contact</strong></td>
                    @foreach($candidates as $candidate)
                        <td>
                            @if($candidate->phone)<p><i class="fas fa-phone"></i> {{ $candidate->phone }}</p>@endif
                            @if($candidate->email)<p><i class="fas fa-envelope"></i> {{ $candidate->email }}</p>@endif
                        </td>
                    @endforeach
                </tr>

                <tr>
                <td><strong>Platforms</strong></td>
                @foreach($candidates as $index => $candidate)
                    <td class="text-start">
                        @if(!empty($candidate->platform))
                            <button class="btn btn-link p-0 mb-1" type="button" data-bs-toggle="collapse" data-bs-target="#platformCollapse{{ $index }}" aria-expanded="false">
                                <small style="color:#14b8a6;"><i class="fas fa-chevron-down me-1"></i>Show Platforms</small>
                            </button>
                            <div class="collapse" id="platformCollapse{{ $index }}">
                                <ul class="list-unstyled mb-0 mt-1">
                                    @foreach($candidate->platform as $item)
                                        <li>• {{ $item }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @else
                            N/A
                        @endif
                    </td>
                @endforeach
            </tr>

            <tr>
                <td><strong>Credentials</strong></td>
                @foreach($candidates as $index => $candidate)
                    <td class="text-start">
                        @if(!empty($candidate->credentials) && $candidate->isVerified())
                            <button class="btn btn-link p-0 mb-1" type="button" data-bs-toggle="collapse" data-bs-target="#credentialsCollapse{{ $index }}" aria-expanded="false">
                                <small style="color:#14b8a6;"><i class="fas fa-chevron-down me-1"></i>Show Credentials</small>
                            </button>
                            <div class="collapse" id="credentialsCollapse{{ $index }}">
                                <ul class="list-unstyled mb-0 mt-1">
                                    @foreach($candidate->credentials as $item)
                                        <li>• {{ $item }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @else
                            N/A
                        @endif
                    </td>
                @endforeach
            </tr>
                <tr>
                    <td><strong>Average Rating</strong></td>
                    @foreach($candidates as $candidate)
                        <td>{{ number_format($candidate->average_rating ?? 0, 2) }} / 5</td>
                    @endforeach
                </tr>

                <tr>
                    <td><strong>Poll Votes</strong></td>
                    @foreach($candidates as $candidate)
                        <td>{{ $candidate->poll_votes ?? 0 }}</td>
                    @endforeach
                </tr>

                <tr>
                    <td><strong>Total Feedbacks</strong></td>
                    @foreach($candidates as $candidate)
                        <td>{{ $candidate->total_feedbacks ?? 0 }}</td>
                    @endforeach
                </tr>

                <tr>
                    <td><strong>Actions</strong></td>
                    @foreach($candidates as $candidate)
                        @php
                            $modelClass = get_class($candidate);
                            $showRoute = match ($modelClass) {
                                'App\Models\Official' => route('brgyofficials.show', $candidate->id),
                                'App\Models\RunningOfficial' => route('runningofficials.show', $candidate->id),
                                'App\Models\CurrentSk' => route('currentsk.show', $candidate->id),
                                'App\Models\RunningSk' => route('runningsk.show', $candidate->id),
                                default => null,
                            };
                        @endphp
                        <td>
                            @if($showRoute)
                                <a href="{{ $showRoute }}" target="_blank" class="btn btn-sm" style="background-color:#14b8a6;color:#fff;border:none;">
                                    View Profile
                                </a>
                            @endif
                        </td>
                    @endforeach
                </tr>
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        <h4 style="color:#14b8a6;">Comparison Chart</h4>
        <canvas id="comparisonChart" width="400" height="200"></canvas>
    </div>

    <a href="{{ url()->previous() }}" class="btn btn-secondary mt-3">
        <i class="bi bi-arrow-left me-2"></i>Back
    </a>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('comparisonChart').getContext('2d');

    // Prepare data for the chart
    const candidateNames = @json($candidates->map(function($candidate) {
        return $candidate->full_name ?? ($candidate->fname . ' ' . ($candidate->middle_initial ?? '') . ' ' . $candidate->lname);
    }));

    const totalFeedbacks = @json($candidates->pluck('total_feedbacks')->map(function($value) {
        return $value ?? 0;
    }));

    const averageRatings = @json($candidates->pluck('average_rating')->map(function($value) {
        return $value ?? 0;
    }));

    const pollVotes = @json($candidates->pluck('poll_votes')->map(function($value) {
        return $value ?? 0;
    }));

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: candidateNames,
            datasets: [
                {
                    label: 'Total Feedbacks',
                    data: totalFeedbacks,
                    backgroundColor: 'rgba(20, 184, 166, 0.6)',
                    borderColor: 'rgba(20, 184, 166, 1)',
                    borderWidth: 1
                },
                {
                    label: 'Average Rating',
                    data: averageRatings,
                    backgroundColor: 'rgba(59, 130, 246, 0.6)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 1
                },
                {
                    label: 'Poll Votes',
                    data: pollVotes,
                    backgroundColor: 'rgba(16, 185, 129, 0.6)',
                    borderColor: 'rgba(16, 185, 129, 1)',
                    borderWidth: 1
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: true,
                    text: 'Candidate Performance Comparison'
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});
</script>
@endsection
