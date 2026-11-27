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
            <style>
                .uvote-confirm-selections .card-header {
                    background: #f5faf8;
                }
                .uvote-confirm-position + .uvote-confirm-position {
                    margin-top: 1.5rem;
                    padding-top: 1.5rem;
                    border-top: 1px solid #e1ebe7;
                }
                .uvote-confirm-position__heading {
                    color: #173f38;
                }
                .uvote-confirm-candidate-grid {
                    display: grid;
                    grid-template-columns: repeat(auto-fill, minmax(138px, 1fr));
                    gap: 0.85rem;
                    margin-top: 0.85rem;
                }
                .uvote-confirm-candidate-tile {
                    min-width: 0;
                    overflow: hidden;
                    border: 1px solid #dfe8e4;
                    border-radius: 10px;
                    background: #fff;
                    box-shadow: 0 4px 12px rgba(25, 58, 49, 0.05);
                }
                .uvote-confirm-candidate-photo {
                    display: block;
                    width: 100%;
                    aspect-ratio: 1 / 1;
                    object-fit: cover;
                    background: #f1f6f4;
                }
                .uvote-confirm-candidate-placeholder {
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: #176f5f;
                    font-size: 1.7rem;
                    font-weight: 750;
                    background: #eaf5f1;
                }
                .uvote-confirm-candidate-name {
                    min-height: 3.35rem;
                    display: flex;
                    align-items: center;
                    padding: 0.7rem 0.75rem;
                    color: #173f38;
                    font-size: 0.82rem;
                    font-weight: 700;
                    line-height: 1.3;
                    text-align: center;
                    overflow-wrap: anywhere;
                }
                .uvote-confirm-abstain {
                    display: flex;
                    align-items: center;
                    gap: 0.65rem;
                    padding: 0.85rem 1rem;
                    border: 1px dashed #cbd8d3;
                    border-radius: 8px;
                    color: #60736c;
                    background: #f8fbfa;
                }
                @media (max-width: 420px) {
                    .uvote-confirm-candidate-grid {
                        grid-template-columns: repeat(2, minmax(0, 1fr));
                    }
                }
            </style>

            <!-- Type CONFIRM Box at the Top -->
            <form method="POST" action="{{ route('elections.cast', $election) }}" class="card card-body mb-4">
                @csrf
                @if ($errors->has('confirmation_text'))
                    <div class="alert alert-danger mb-3">
                        You must type "CONFIRM" to proceed with casting your vote.
                    </div>
                @endif
                <div class="mb-3">
                    <label class="form-label fw-bold fs-5">Type "CONFIRM" to cast your vote</label>
                    <input
                        class="form-control form-control-lg"
                        name="confirmation_text"
                        required
                        value="{{ old('confirmation_text') }}"
                        placeholder="Type CONFIRM here"
                        autocomplete="off"
                        style="font-size: 1.1rem;"
                    >
                    <small class="text-muted d-block mt-2">This confirms that you have reviewed your selections below and wish to cast your vote.</small>
                </div>
                <button class="btn btn-success btn-lg w-100" type="submit">Cast vote</button>
            </form>

            <!-- Your Selections -->
            <div class="card mb-3 uvote-confirm-selections">
                <div class="card-header py-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="digivo-mini-icon is-primary"><i class="bi bi-check2-square"></i></span>
                        <div>
                            <div class="fw-semibold">Your selections</div>
                            <div class="text-muted small">Review each position before casting your vote.</div>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    @foreach ($summary as $row)
                        <section class="uvote-confirm-position">
                            <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap">
                                <div>
                                    <div class="small text-uppercase text-muted fw-semibold mb-1">Position {{ $loop->iteration }}</div>
                                    <h3 class="h6 mb-0 uvote-confirm-position__heading">{{ $row['position'] }}</h3>
                                </div>
                                <span class="badge text-bg-light border">{{ $row['selection'] }}</span>
                            </div>

                            @if (!empty($row['candidates']))
                                <div class="uvote-confirm-candidate-grid">
                                    @foreach ($row['candidates'] as $c)
                                        @php($initial = strtoupper(mb_substr(trim($c['name']), 0, 1)))
                                        <div class="uvote-confirm-candidate-tile">
                                            @if (!empty($c['image_path']))
                                                <a href="{{ asset('storage/' . $c['image_path']) }}" target="_blank" rel="noopener" aria-label="View photo of {{ $c['name'] }}">
                                                    <img
                                                        src="{{ asset('storage/' . $c['image_path']) }}"
                                                        alt="{{ $c['name'] }}"
                                                        class="uvote-confirm-candidate-photo"
                                                        loading="lazy"
                                                        onerror="this.onerror=null; this.outerHTML='<span class=\'uvote-confirm-candidate-photo uvote-confirm-candidate-placeholder\' aria-hidden=\'true\'>{{ $initial }}</span>';"
                                                    >
                                                </a>
                                            @else
                                                <span class="uvote-confirm-candidate-photo uvote-confirm-candidate-placeholder" aria-hidden="true">{{ $initial }}</span>
                                            @endif
                                            <div class="uvote-confirm-candidate-name">{{ $c['name'] }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="uvote-confirm-abstain mt-3">
                                    <i class="bi bi-dash-circle"></i>
                                    <span>No candidate selected for this position.</span>
                                </div>
                            @endif
                        </section>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

