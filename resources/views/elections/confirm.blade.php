@php
    $title = 'Confirm Vote';
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h5 mb-0">{{ $title }}</h2>
            <a class="btn btn-sm btn-outline-secondary" href="{{ route('elections.show', $election) }}">Back</a>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="container">
            <div class="card card-body mb-3">
                <div class="fw-semibold mb-2">Your selections</div>
                <ul class="mb-0">
                    @foreach ($summary as $row)
                        <li class="mb-2">
                            <div><span class="fw-semibold">{{ $row['position'] }}:</span> {{ $row['selection'] }}</div>
                            @if (!empty($row['candidates']))
                                <div class="d-flex flex-wrap gap-2 mt-2">
                                    @foreach ($row['candidates'] as $c)
                                        <div class="d-flex align-items-center gap-2 border rounded p-2">
                                            @if (!empty($c['image_path']))
                                                <a href="{{ asset('storage/' . $c['image_path']) }}" target="_blank" rel="noopener">
                                                    <img
                                                        src="{{ asset('storage/' . $c['image_path']) }}"
                                                        alt="{{ $c['name'] }}"
                                                        style="width: 44px; height: 44px; object-fit: cover;"
                                                        class="rounded"
                                                        loading="lazy"
                                                        onerror="this.onerror=null; this.parentElement.outerHTML='<div class=\'bg-light rounded d-flex align-items-center justify-content-center\' style=\'width: 44px; height: 44px; font-weight: 600;\'>{{ strtoupper(mb_substr(trim($c['name']), 0, 1)) }}</div>';"
                                                    >
                                                </a>
                                            @else
                                                <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                     style="width: 44px; height: 44px; font-weight: 600;">
                                                    {{ strtoupper(mb_substr(trim($c['name']), 0, 1)) }}
                                                </div>
                                            @endif
                                            <div class="small">{{ $c['name'] }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>

            <form method="POST" action="{{ route('elections.cast', $election) }}" class="card card-body">
                @csrf
                @if ($errors->has('verification_code'))
                    <div class="alert alert-danger mb-3">
                        Wrong code entered, please try again.
                    </div>
                @endif
                <div class="mb-3">
                    <div class="alert alert-info mb-2 py-2">
                        Your confirmation code is: <span class="fw-bold">{{ $confirmationCode }}</span>
                    </div>
                    <label class="form-label">Enter confirmation code</label>
                    <input class="form-control" name="verification_code" maxlength="6" required value="{{ old('verification_code') }}">
                </div>
                <button class="btn btn-primary" type="submit">Cast vote</button>
            </form>
        </div>
    </div>
</x-app-layout>

