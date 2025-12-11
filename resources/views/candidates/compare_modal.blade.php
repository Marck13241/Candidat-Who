@extends($layout)

@section('content')
<div class="container mt-4">
    <h3 style="color:#14b8a6;">Candidate Comparison</h3>

    @php
        $candidateNames = [];
        $ratings = [];
        $polls = [];
        $feedbacks = [];
    @endphp

    <div class="table-responsive">
        <table class="table table-bordered text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>Attribute</th>
                    @foreach($candidates as $candidate)
                        @php
                            $fullName = $candidate->name ?? ($candidate->fname . ' ' . ($candidate->middle_initial ?? '') . ' ' . ($candidate->lname ?? ''));
                            $candidateNames[] = $fullName;
                            $ratings[] = $candidate->average_rating ?? 0;
                            $polls[] = $candidate->poll_votes ?? 0;
                            $feedbacks[] = $candidate->total_feedbacks ?? 0;

                            $modelClass = get_class($candidate);
                            $showRoute = match ($modelClass) {
                                'App\Models\Official' => route('brgyofficials.show', $candidate->id),
                                'App\Models\RunningOfficial' => route('runningofficials.show', $candidate->id),
                                'App\Models\CurrentSk' => route('currentsk.show', $candidate->id),
                                'App\Models\RunningSk' => route('runningsk.show', $candidate->id),
                                default => null,
                            };
                        @endphp
                        <th>{{ $fullName }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Photo</strong></td>
                    @foreach($candidates as $candidate)
                        @php
                            $fullName = $candidate->name ?? ($candidate->fname . ' ' . ($candidate->middle_initial ?? '') . ' ' . ($candidate->lname ?? ''));
                        @endphp
                        <td>
                            @if(!empty($candidate->photo))
                                <img src="{{ asset('storage/' . $candidate->photo) }}" alt="{{ $fullName }}" 
                                     style="width:100px;height:100px;object-fit:cover;border-radius:50%;">
                            @else
                                <img src="{{ asset('images/default-avatar.png') }}" alt="No Photo" 
                                     style="width:100px;height:100px;object-fit:cover;border-radius:50%;">
                            @endif
                        </td>
                    @endforeach
                </tr>

                <tr>
                    <td><strong>Position</strong></td>
                    @foreach($candidates as $candidate)
                        <td>{{ $candidate->position ?? 'N/A' }}</td>
                    @endforeach
                </tr>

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
                    <td><strong>Address</strong></td>
                    @foreach($candidates as $candidate)
                        <td>{{ $candidate->address ?? 'N/A' }}</td>
                    @endforeach
                </tr>

                <tr>
                    <td><strong>Average Rating</strong></td>
                    @foreach($candidates as $candidate)
                        <td>{{ $candidate->average_rating ?? 0 }} / 5</td>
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
                                <a href="{{ $showRoute }}" target="_blank" class="btn btn-sm" 
                                   style="background-color:#14b8a6;color:#fff;border:none;">
                                    View Profile
                                </a>
                            @endif
                        </td>
                    @endforeach
                </tr>
            </tbody>
        </table>
    </div>

    <a href="{{ url()->previous() }}" class="btn btn-secondary mt-3">
        <i class="bi bi-arrow-left me-2"></i>Back
    </a>
</div>
@endsection
