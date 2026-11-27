@php
    $title = $election->title;
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h5 mb-0">{{ $title }}</h2>
            <a class="btn btn-sm btn-outline-secondary" href="{{ route('elections.index') }}">Back</a>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="container">
            @php
                $positionCount = $positions->count();
                $candidateCount = $positions->reduce(function ($carry, $position) use ($candidatesByPosition) {
                    return $carry + (($candidatesByPosition[$position->id] ?? collect())->count());
                }, 0);
            @endphp

            <div class="card uvote-ballot-hero shadow-sm mb-4">
                <div class="card-body p-4 p-lg-5">
                    <div class="row g-4 align-items-center">
                        <div class="col-lg-8">
                            <div class="uvote-voter-kicker text-primary">Live ballot</div>
                            <h1 class="h2 fw-semibold mb-2">{{ $election->title }}</h1>
                            <p class="text-muted mb-0">
                                {{ $election->description ?: 'Review each position carefully, choose your preferred candidates, and confirm once every section is complete.' }}
                            </p>
                        </div>
                        <div class="col-lg-4">
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="uvote-summary-tile">
                                        <div class="small text-muted">Positions</div>
                                        <div class="h3 mb-0">{{ $positionCount }}</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="uvote-summary-tile">
                                        <div class="small text-muted">Candidates</div>
                                        <div class="h3 mb-0">{{ $candidateCount }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="uvote-election-meta mt-3">
                                <div class="uvote-election-meta-item">
                                    <i class="bi bi-info-circle"></i>
                                    <span>Select one candidate per role, or up to the maximum allowed for positions with multiple selections.</span>
                                </div>
                                <div class="uvote-election-meta-item">
                                    <i class="bi bi-shield-check"></i>
                                    <span>You can abstain on any position if you do not want to select a candidate.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 align-items-start">
                <div class="col-lg-8">
                    <form id="ballotForm" method="POST" action="{{ route('elections.confirm', $election) }}">
                @csrf

                @foreach ($positions as $position)
                    @php($maxSelections = $position->max_selections ?? 1)
                    @php($allowMultiple = $maxSelections > 1)
                    @php($items = $candidatesByPosition[$position->id] ?? collect())

                    <div class="card mb-3 uvote-position-card" data-position-block data-position-id="{{ $position->id }}" data-allow-multiple="{{ $allowMultiple ? '1' : '0' }}" data-max-selections="{{ $maxSelections }}">
                        <div class="card-header uvote-position-card__header d-flex justify-content-between align-items-start gap-3">
                            <div>
                                <div class="small text-uppercase text-muted fw-semibold mb-1">Position {{ $loop->iteration }} of {{ $positionCount }}</div>
                                <div class="fw-semibold fs-5">{{ $position->title }}</div>
                            @if ($position->description)
                                <div class="small text-muted mt-1">{{ $position->description }}</div>
                            @endif
                                <div class="small text-muted mt-2">
                                    @if ($allowMultiple)
                                        Choose up to {{ $maxSelections }} candidates, or abstain from this position.
                                    @else
                                        Choose 1 candidate, or abstain from this position.
                                    @endif
                                </div>
                            </div>
                            <div class="text-muted small text-nowrap">
                                @if ($allowMultiple)
                                    <span class="badge text-bg-light border"><span data-selection-count>0</span>/{{ $maxSelections }} selected</span>
                                @else
                                    <span data-position-status class="badge text-bg-secondary">Not selected</span>
                                @endif
                            </div>
                        </div>
                        <div class="card-body p-4">

                            @if ($items->isEmpty())
                                <div class="text-muted">No candidates available.</div>
                            @else
                                @if ($allowMultiple)
                                    <div class="row g-3">
                                        @foreach ($items as $c)
                                            <div class="col-12 col-md-6">
                                                <input class="btn-check" type="checkbox" name="votes[{{ $position->id }}][]" value="{{ $c->id }}" id="pos{{ $position->id }}cand{{ $c->id }}" data-candidate-name="{{ $c->name }}">
                                                <label class="btn w-100 text-start border rounded p-3 uvote-choice uvote-choice-card" for="pos{{ $position->id }}cand{{ $c->id }}">
                                                    <span class="d-flex align-items-center gap-3 w-100">
                                                    @if ($c->image_path)
                                                        <button
                                                            type="button"
                                                            class="uvote-candidate-photo-btn"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#candidatePhotoModal"
                                                            data-photo-src="{{ asset('storage/' . $c->image_path) }}"
                                                            data-photo-alt="{{ $c->name }}"
                                                            aria-label="View photo of {{ $c->name }}"
                                                        >
                                                            <img
                                                                src="{{ asset('storage/' . $c->image_path) }}"
                                                                alt="{{ $c->name }}"
                                                                class="uvote-candidate-photo uvote-candidate-photo--square"
                                                                loading="lazy"
                                                                onerror="this.onerror=null; this.parentElement.outerHTML='<span class=\'uvote-candidate-photo uvote-candidate-photo--square uvote-candidate-placeholder\' aria-hidden=\'true\'>{{ strtoupper(mb_substr(trim($c->name), 0, 1)) }}</span>';"
                                                            >
                                                        </button>
                                                    @else
                                                        <span class="uvote-candidate-photo uvote-candidate-photo--square uvote-candidate-placeholder" aria-hidden="true">
                                                            {{ strtoupper(mb_substr(trim($c->name), 0, 1)) }}
                                                        </span>
                                                    @endif
                                                    <span class="flex-grow-1">
                                                        <div class="fw-semibold">{{ $c->name }}</div>
                                                        <div class="text-muted small">
                                                            @if ($c->partyList) {{ $c->partyList->name }} @else Independent @endif
                                                        </div>
                                                        <div class="small text-primary mt-2">Tap to select this candidate</div>
                                                    </span>
                                                </span>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="mt-3">
                                        <input class="btn-check" type="checkbox" name="votes[{{ $position->id }}][]" value="abstain" id="pos{{ $position->id }}abstain" data-abstain="1">
                                        <label class="btn w-100 text-start border rounded p-3 uvote-choice uvote-choice-card uvote-choice--abstain" for="pos{{ $position->id }}abstain">
                                            <span class="d-flex justify-content-between align-items-center gap-3">
                                                <span>
                                                    <span class="fw-semibold d-block">Abstain</span>
                                                    <span class="text-muted small">No candidate selected for this position</span>
                                                </span>
                                                <i class="bi bi-dash-circle text-muted"></i>
                                            </span>
                                        </label>
                                    </div>
                                @else
                                    <div class="row g-3">
                                        @foreach ($items as $c)
                                            <div class="col-12 col-md-6">
                                                <input class="btn-check" type="radio" name="votes[{{ $position->id }}]" value="{{ $c->id }}" id="pos{{ $position->id }}cand{{ $c->id }}" required data-candidate-name="{{ $c->name }}">
                                                <label class="btn w-100 text-start border rounded p-3 uvote-choice uvote-choice-card" for="pos{{ $position->id }}cand{{ $c->id }}">
                                                    <span class="d-flex align-items-center gap-3 w-100">
                                                    @if ($c->image_path)
                                                        <button
                                                            type="button"
                                                            class="uvote-candidate-photo-btn"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#candidatePhotoModal"
                                                            data-photo-src="{{ asset('storage/' . $c->image_path) }}"
                                                            data-photo-alt="{{ $c->name }}"
                                                            aria-label="View photo of {{ $c->name }}"
                                                        >
                                                            <img
                                                                src="{{ asset('storage/' . $c->image_path) }}"
                                                                alt="{{ $c->name }}"
                                                                class="uvote-candidate-photo uvote-candidate-photo--square"
                                                                loading="lazy"
                                                                onerror="this.onerror=null; this.parentElement.outerHTML='<span class=\'uvote-candidate-photo uvote-candidate-photo--square uvote-candidate-placeholder\' aria-hidden=\'true\'>{{ strtoupper(mb_substr(trim($c->name), 0, 1)) }}</span>';"
                                                            >
                                                        </button>
                                                    @else
                                                        <span class="uvote-candidate-photo uvote-candidate-photo--square uvote-candidate-placeholder" aria-hidden="true">
                                                            {{ strtoupper(mb_substr(trim($c->name), 0, 1)) }}
                                                        </span>
                                                    @endif
                                                    <span class="flex-grow-1">
                                                        <div class="fw-semibold">{{ $c->name }}</div>
                                                        <div class="text-muted small">
                                                            @if ($c->partyList) {{ $c->partyList->name }} @else Independent @endif
                                                        </div>
                                                        <div class="small text-primary mt-2">Tap to select this candidate</div>
                                                    </span>
                                                </span>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="mt-3">
                                        <input class="btn-check" type="radio" name="votes[{{ $position->id }}]" value="abstain" id="pos{{ $position->id }}abstain" required data-abstain="1">
                                        <label class="btn w-100 text-start border rounded p-3 uvote-choice uvote-choice-card uvote-choice--abstain" for="pos{{ $position->id }}abstain">
                                            <span class="d-flex justify-content-between align-items-center gap-3">
                                                <span>
                                                    <span class="fw-semibold d-block">Abstain</span>
                                                    <span class="text-muted small">No candidate selected for this position</span>
                                                </span>
                                                <i class="bi bi-dash-circle text-muted"></i>
                                            </span>
                                        </label>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                @endforeach

                    </form>
                </div>

                <div class="col-lg-4">
                    <div class="card shadow-sm position-sticky uvote-ballot-sidebar" style="top: 1rem;">
                        <div class="card-header fw-semibold">
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <span>Your selections</span>
                                <span id="selectionProgress" class="badge text-bg-primary">0/{{ $positionCount }}</span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="progress mb-3" role="progressbar" aria-label="Ballot completion" aria-valuemin="0" aria-valuemax="{{ $positionCount }}" aria-valuenow="0">
                                <div id="selectionProgressBar" class="progress-bar" style="width: 0%"></div>
                            </div>
                            <div class="uvote-status-panel mb-3">
                                <div class="small text-muted text-uppercase fw-semibold mb-1">Progress</div>
                                <div id="selectionHint" class="text-muted small">Pick a candidate (or abstain) for each position.</div>
                            </div>
                            <ul id="selectionList" class="list-group list-group-flush uvote-selection-list"></ul>
                            <div class="uvote-sidebar-actions mt-4">
                                <button id="confirmBtn" class="btn btn-primary w-100" type="submit" form="ballotForm" disabled>Confirm votes</button>
                                <button class="btn btn-outline-secondary w-100 mt-2" type="button" id="scrollTopBtn">Review top</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="candidatePhotoModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Candidate photo</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-center">
                            <img id="candidatePhotoModalImg" src="" alt="" class="img-fluid rounded-3" style="max-height: 420px;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modalEl = document.getElementById('candidatePhotoModal');
        if (!modalEl) return;

        modalEl.addEventListener('show.bs.modal', function (event) {
            var trigger = event.relatedTarget;
            if (!trigger) return;

            var src = trigger.getAttribute('data-photo-src');
            var alt = trigger.getAttribute('data-photo-alt') || 'Candidate photo';
            var img = document.getElementById('candidatePhotoModalImg');
            if (!img) return;

            img.src = src || '';
            img.alt = alt;
        });

        modalEl.addEventListener('hidden.bs.modal', function () {
            var img = document.getElementById('candidatePhotoModalImg');
            if (!img) return;
            img.src = '';
            img.alt = '';
        });

        // Interactive ballot UI
        var blocks = Array.prototype.slice.call(document.querySelectorAll('[data-position-block]'));
        var listEl = document.getElementById('selectionList');
        var hintEl = document.getElementById('selectionHint');
        var confirmBtn = document.getElementById('confirmBtn');
        var scrollTopBtn = document.getElementById('scrollTopBtn');
        var progressEl = document.getElementById('selectionProgress');
        var progressBar = document.getElementById('selectionProgressBar');

        function getChoiceLabel(block) {
            var titleEl = block.querySelector('.uvote-position-card__header .fs-5') || block.querySelector('.fw-semibold');
            var posTitle = (titleEl || {}).textContent || 'Position';
            var posId = block.getAttribute('data-position-id');
            var allowMultiple = block.getAttribute('data-allow-multiple') === '1';
            var abstainEl = block.querySelector('[data-abstain="1"]');

            if (allowMultiple) {
                var checked = Array.prototype.slice.call(block.querySelectorAll('input[type="checkbox"].btn-check:checked'))
                    .filter(function (el) { return el.value !== 'abstain'; });
                var abstainChecked = !!(abstainEl && abstainEl.checked);
                if (abstainChecked) {
                    return { position: posTitle, value: 'Abstain', ok: true, posId: posId };
                }
                if (checked.length === 0) {
                    return { position: posTitle, value: 'Not selected', ok: false, posId: posId };
                }
                var names = checked.map(function (el) { return el.getAttribute('data-candidate-name') || el.value; });
                return { position: posTitle, value: names.join(', '), ok: true, posId: posId };
            } else {
                var selected = block.querySelector('input[type="radio"].btn-check:checked');
                if (!selected) return { position: posTitle, value: 'Not selected', ok: false, posId: posId };
                if (selected.value === 'abstain') return { position: posTitle, value: 'Abstain', ok: true, posId: posId };
                return { position: posTitle, value: selected.getAttribute('data-candidate-name') || selected.value, ok: true, posId: posId };
            }
        }

        function enforceRepMax(block) {
            var allowMultiple = block.getAttribute('data-allow-multiple') === '1';
            if (!allowMultiple) return;
            
            var maxSelections = parseInt(block.getAttribute('data-max-selections') || '1', 10);
            var abstain = block.querySelector('[data-abstain="1"]');
            var chosen = Array.prototype.slice.call(block.querySelectorAll('input[type="checkbox"].btn-check'))
                .filter(function (el) { return el.value !== 'abstain' && el.checked; });
            var countEl = block.querySelector('[data-selection-count]');
            if (countEl) countEl.textContent = String(chosen.length);

            // If abstain is selected, clear others.
            if (abstain && abstain.checked) {
                Array.prototype.slice.call(block.querySelectorAll('input[type="checkbox"].btn-check'))
                    .forEach(function (el) { if (el.value !== 'abstain') el.checked = false; });
                if (countEl) countEl.textContent = '0';
                chosen = [];
            } else {
                // If choosing candidates, clear abstain.
                if (abstain) abstain.checked = false;
            }

            // Hard limit to max_selections
            if (chosen.length > maxSelections) {
                chosen[chosen.length - 1].checked = false;
                chosen = chosen.slice(0, maxSelections);
                if (countEl) countEl.textContent = String(chosen.length);
            }
        }

        function updateCardStyles(block) {
            Array.prototype.slice.call(block.querySelectorAll('input.btn-check')).forEach(function (input) {
                var label = block.querySelector('label[for="' + input.id + '"]');
                if (!label) return;
                if (input.checked) {
                    label.classList.add('is-selected', 'border-primary', 'bg-primary-subtle');
                } else {
                    label.classList.remove('is-selected', 'border-primary', 'bg-primary-subtle');
                }
            });

            var allowMultiple = block.getAttribute('data-allow-multiple') === '1';
            if (!allowMultiple) {
                var badge = block.querySelector('[data-position-status]');
                if (!badge) return;
                var selected = block.querySelector('input[type="radio"].btn-check:checked');
                if (selected) {
                    badge.textContent = (selected.value === 'abstain') ? 'Abstain' : 'Selected';
                    badge.className = 'badge text-bg-success';
                } else {
                    badge.textContent = 'Not selected';
                    badge.className = 'badge text-bg-secondary';
                }
            }
        }

        function renderSummary() {
            if (!listEl) return;
            listEl.innerHTML = '';
            var okAll = true;
            var completedCount = 0;

            blocks.forEach(function (block) {
                var s = getChoiceLabel(block);
                okAll = okAll && s.ok;
                if (s.ok) completedCount += 1;
                var li = document.createElement('li');
                li.className = 'list-group-item';
                li.innerHTML = '<div class="fw-semibold">' + s.position + '</div><div class="text-muted small">' + s.value + '</div>';
                if (s.ok) {
                    li.classList.add('is-complete');
                }
                listEl.appendChild(li);
            });

            if (confirmBtn) confirmBtn.disabled = !okAll;
            if (hintEl) {
                hintEl.textContent = okAll
                    ? 'All positions are complete. Review your choices, then confirm your vote.'
                    : 'Complete each position to unlock vote confirmation.';
            }
            if (progressEl) {
                progressEl.textContent = completedCount + '/' + blocks.length;
                progressEl.className = 'badge ' + (okAll ? 'text-bg-success' : 'text-bg-primary');
            }
            if (progressBar) {
                var progressPercent = blocks.length ? (completedCount / blocks.length) * 100 : 0;
                progressBar.style.width = progressPercent + '%';
                progressBar.parentElement.setAttribute('aria-valuenow', String(completedCount));
            }
        }

        blocks.forEach(function (block) {
            block.addEventListener('change', function () {
                enforceRepMax(block);
                updateCardStyles(block);
                renderSummary();
            });
            // initial
            enforceRepMax(block);
            updateCardStyles(block);
        });
        renderSummary();

        if (scrollTopBtn) {
            scrollTopBtn.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }
    });
</script>

