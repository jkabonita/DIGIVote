<x-app-layout>
    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between gap-3">
            <div>
                <div class="small text-uppercase fw-bold text-success">Workspace</div>
                <h2 class="h4 mb-0 fw-bold">
            {{ __('Dashboard') }}
                </h2>
            </div>
            <a class="btn btn-sm btn-outline-primary" href="{{ route('elections.index') }}">
                <i class="bi bi-ballot-check me-1" aria-hidden="true"></i>Voting center
            </a>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="container">
            <section class="card border-0" style="background:#1b554b;color:#fff;">
                <div class="card-body p-4 p-lg-5">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <div class="small text-uppercase fw-bold opacity-75 mb-2">DEJAVOTE workspace</div>
                            <h1 class="h3 mb-2">{{ __('You are signed in.') }}</h1>
                            <p class="mb-0 opacity-75">Open the voting center to review current elections and your voting status.</p>
                        </div>
                        <a class="btn btn-light text-success fw-bold" href="{{ route('elections.index') }}">
                            <i class="bi bi-arrow-right me-1" aria-hidden="true"></i>Open elections
                        </a>
                    </div>
                </div>
        </div>
    </div>
</x-app-layout>
