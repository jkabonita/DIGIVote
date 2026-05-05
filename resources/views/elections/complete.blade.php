@php($title = 'Voting complete')

<x-app-layout>
    <x-slot name="header">
        <h2 class="h5 mb-0">{{ $title }}</h2>
    </x-slot>

    <div class="py-4">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow-sm mb-4">
                        <div class="card-body p-4 p-lg-5 text-center">
                            <div class="mb-4">
                                <div class="text-success mb-3" style="font-size: 4rem;">
                                    <i class="bi bi-check-circle-fill"></i>
                                </div>
                                <h1 class="h3 fw-semibold mb-2">Vote Successfully Recorded!</h1>
                                <p class="text-muted mb-0">
                                    Thank you for participating in {{ $election->title }}. Your vote has been securely recorded.
                                </p>
                            </div>
                        </div>
                    </div>

                    @if (!empty($voteSummary))
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0 fw-semibold">
                                    <i class="bi bi-ballot-check me-2"></i>Your Vote Summary
                                </h5>
                            </div>
                            <div class="card-body p-4">
                                <div class="list-group list-group-flush">
                                    @foreach ($voteSummary as $vote)
                                        <div class="list-group-item px-0 py-3 @if(!$loop->last) border-bottom @endif">
                                            <div class="d-flex justify-content-between align-items-start gap-3">
                                                <div class="flex-grow-1">
                                                    <div class="fw-semibold text-primary mb-1">
                                                        {{ $vote['position'] }}
                                                    </div>
                                                    @if ($vote['is_abstain'])
                                                        <div class="text-muted">
                                                            <i class="bi bi-dash-circle me-1"></i>Abstained
                                                        </div>
                                                    @else
                                                        @foreach ($vote['candidates'] as $candidate)
                                                            <div class="text-dark">
                                                                <i class="bi bi-check-circle-fill text-success me-1"></i>
                                                                {{ $candidate['name'] }}
                                                            </div>
                                                        @endforeach
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="d-grid gap-2">
                        <a class="btn btn-primary btn-lg" href="{{ route('elections.index') }}">
                            <i class="bi bi-arrow-left me-2"></i>Return to Elections
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

