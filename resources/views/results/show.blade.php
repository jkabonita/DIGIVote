@php($title = 'Results: ' . $election->title)

<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h5 mb-0">{{ $title }}</h2>
            <div class="d-flex gap-2">
                <a class="btn btn-sm btn-outline-info" href="{{ route('results.turnout', $election) }}">
                    <i class="bi bi-graph-up"></i> College Turnout
                </a>
                <a class="btn btn-sm btn-outline-primary" id="exportPdfBtn" href="{{ route('results.export', $election) }}">Export PDF</a>
                <a class="btn btn-sm btn-outline-warning" id="exportAnonymousPdfBtn" href="{{ route('results.export', $election) }}?anonymous=1">
                    <i class="bi bi-file-pdf"></i> Export PDF (Anonymous)
                </a>
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('results.export.csv', $election) }}">CSV</a>
                <a class="btn btn-sm btn-outline-success" href="{{ route('results.export.voters', $election) }}">
                    <i class="bi bi-people-fill"></i> Export Voter Details
                </a>
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.elections.index') }}">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="container">
            <div class="card card-body mb-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <span class="fw-semibold">Total uploaded (eligible) voters:</span> 
                        <span id="uploadedVotersDisplay">{{ $totalUploadedVoters }}</span>
                        <button class="btn btn-sm btn-outline-primary ms-2" onclick="toggleCustomTotal()">
                            <i class="bi bi-pencil"></i> <span id="editTotalBtnText">Edit Total</span>
                        </button>
                    </div>
                    <div class="d-flex gap-2">
                        <input id="resultsSearch" class="form-control form-control-sm" style="max-width: 320px;" placeholder="Search candidate / party / college…">
                        <button id="expandAllBtn" type="button" class="btn btn-sm btn-outline-secondary">Expand all</button>
                        <button id="collapseAllBtn" type="button" class="btn btn-sm btn-outline-secondary">Collapse all</button>
                    </div>
                </div>
                <div class="mt-2">
                    <small class="text-muted">
                        <i class="bi bi-info-circle"></i> 
                        <strong>Note:</strong> College Representative percentages are calculated based on actual voters from each college who participated in this election.
                        @if(isset($votersPerCollege))
                            @foreach($votersPerCollege as $collegeData)
                                <span class="badge bg-info bg-opacity-10 text-info ms-1">{{ $collegeData->college_name }}: {{ number_format($collegeData->voter_count) }} voters</span>
                            @endforeach
                        @endif
                    </small>
                </div>
                <div id="customTotalInput" class="mt-3 d-none">
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <label class="form-label small">Custom Total Eligible Voters</label>
                            <input type="number" 
                                   id="customTotalValue" 
                                   class="form-control" 
                                   value="{{ $totalUploadedVoters }}"
                                   min="1"
                                   placeholder="Enter total eligible voters">
                        </div>
                        <div class="col-md-8">
                            <button class="btn btn-success" onclick="applyCustomTotal()">
                                <i class="bi bi-check-circle"></i> Apply Custom Total
                            </button>
                            <button class="btn btn-secondary" onclick="resetToUploaded()">
                                <i class="bi bi-arrow-counterclockwise"></i> Reset to Uploaded ({{ $totalUploadedVoters }})
                            </button>
                            <small class="text-muted ms-2">
                                <i class="bi bi-info-circle"></i> This will recalculate all percentages based on your custom total
                            </small>
                        </div>
                    </div>
                </div>
                <div class="text-muted small mt-2">
                    <i class="bi bi-info-circle"></i> Tip: Click on any candidate row to view college-wise vote breakdown
                </div>
            </div>

            <div class="accordion" id="resultsAccordion">
                @foreach ($results as $i => $block)
                    @php($pos = $block['position'])
                    @php($st = $block['stats'] ?? [])
                    @php($accId = 'pos' . $pos->id)
                    <div class="accordion-item mb-2">
                        <h2 class="accordion-header" id="{{ $accId }}-hdr">
                            <button class="accordion-button {{ $i === 0 ? '' : 'collapsed' }}" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#{{ $accId }}-body"
                                    aria-expanded="{{ $i === 0 ? 'true' : 'false' }}" aria-controls="{{ $accId }}-body">
                                <div class="w-100">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <div>
                                            <span class="fw-semibold">{{ $pos->title }}</span>
                                            @if(!empty($st['is_college_specific']) && !empty($st['college_voter_count']))
                                                <span class="badge bg-info bg-opacity-10 text-info ms-2">
                                                    <i class="bi bi-people-fill"></i> {{ number_format($st['college_voter_count']) }} voters
                                                </span>
                                            @endif
                                        </div>
                                        <div class="d-flex flex-wrap gap-2">
                                            <span class="badge text-bg-primary">Voters: {{ $st['voters'] ?? 0 }}</span>
                                            <span class="badge text-bg-success">Turnout: {{ number_format((float)($st['turnout_pct'] ?? 0), 1) }}%</span>
                                            <span class="badge text-bg-secondary">Selections: {{ $st['selections'] ?? 0 }}</span>
                                            <span class="badge text-bg-dark">Abstains: {{ $st['abstains'] ?? 0 }}</span>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        @php($turnout = (float)($st['turnout_pct'] ?? 0))
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar" role="progressbar"
                                                 style="width: {{ min(100, max(0, $turnout)) }}%;"
                                                 aria-valuenow="{{ $turnout }}" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                        @if (!empty($st['is_rep']))
                                            <div class="text-muted small mt-2">
                                                Representative position: voters may select up to 2 candidates.
                                                @if(!empty($st['is_college_specific']))
                                                    <strong>Percentages calculated based on {{ number_format($st['college_voter_count']) }} {{ $pos->college?->name ?? 'college' }} voters who participated.</strong>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </button>
                        </h2>

                        <div id="{{ $accId }}-body" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}"
                             aria-labelledby="{{ $accId }}-hdr" data-bs-parent="#resultsAccordion">
                            <div class="accordion-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0 results-table" 
                                           data-position-id="{{ $pos->id }}"
                                           data-is-rep="{{ !empty($st['is_rep']) ? '1' : '0' }}"
                                           data-is-college-specific="{{ !empty($st['is_college_specific']) ? '1' : '0' }}"
                                           data-voters="{{ $st['voters'] ?? 0 }}"
                                           data-college-voter-count="{{ $st['college_voter_count'] ?? 0 }}">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Candidate</th>
                                                <th>Party</th>
                                                <th>College</th>
                                                <th class="text-end">Votes</th>
                                                <th class="text-end">
                                                    @if(!empty($st['is_college_specific']))
                                                        % (of {{ $pos->college?->name ?? 'college' }} voters)
                                                    @elseif(!empty($st['is_rep']))
                                                        % (of uploaded)
                                                    @else
                                                        % (of voters)
                                                    @endif
                                                </th>
                                                <th class="text-center" style="width: 50px;">
                                                    <i class="bi bi-bar-chart-fill text-muted" title="College Breakdown"></i>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($block['rows'] as $rowIndex => $row)
                                                @php($cand = $row['candidate'] ?? null)
                                                @php($isAbstain = !empty($row['is_abstain']))
                                                @php($hasCollegeBreakdown = !empty($row['college_breakdown']))
                                                @php($rowId = 'row-' . $pos->id . '-' . $rowIndex)
                                                
                                                <tr class="results-row {{ $hasCollegeBreakdown ? 'clickable-row' : '' }}"
                                                    data-search="{{ strtolower(trim(($isAbstain ? 'abstain' : ($cand?->name ?? '')) . ' ' . ($cand?->partyList?->name ?? '') . ' ' . ($cand?->college?->name ?? ''))) }}"
                                                    @if($hasCollegeBreakdown) 
                                                        onclick="toggleCollegeBreakdown('{{ $rowId }}')"
                                                        style="cursor: pointer;"
                                                        title="Click to view college breakdown"
                                                    @endif>
                                                    <td>
                                                        @if ($isAbstain)
                                                            <span class="fw-semibold text-muted">ABSTAIN</span>
                                                        @else
                                                            <div class="d-flex align-items-center gap-2">
                                                                @if (!empty($cand?->image_path))
                                                                    <a href="{{ asset('storage/' . $cand->image_path) }}" target="_blank" rel="noopener" onclick="event.stopPropagation();">
                                                                        <img src="{{ asset('storage/' . $cand->image_path) }}" alt="{{ $cand->name }}"
                                                                             class="rounded" style="width: 40px; height: 40px; object-fit: cover;" loading="lazy">
                                                                    </a>
                                                                @else
                                                                    <span class="bg-primary bg-opacity-10 text-primary rounded d-inline-flex align-items-center justify-content-center"
                                                                          style="width: 40px; height: 40px; font-weight: 600; font-size: 18px;">
                                                                        {{ strtoupper(mb_substr(trim($cand?->name ?? ''), 0, 1)) }}
                                                                    </span>
                                                                @endif
                                                                <span class="fw-medium">{{ $cand->name }}</span>
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($cand?->partyList?->name)
                                                            <span class="badge bg-secondary bg-opacity-10 text-secondary">{{ $cand->partyList->name }}</span>
                                                        @else
                                                            <span class="text-muted">—</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $cand?->college?->name ?? '—' }}</td>
                                                    <td class="text-end fw-semibold">{{ number_format($row['votes']) }}</td>
                                                    <td class="text-end">
                                                        <span class="badge bg-info bg-opacity-10 text-info">{{ number_format($row['percentage'], 1) }}%</span>
                                                    </td>
                                                    <td class="text-center">
                                                        @if($hasCollegeBreakdown)
                                                            <i class="bi bi-chevron-down text-primary" id="icon-{{ $rowId }}" style="font-size: 1.2rem; transition: transform 0.3s;"></i>
                                                        @else
                                                            <span class="text-muted">—</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                
                                                @if($hasCollegeBreakdown)
                                                    <tr id="{{ $rowId }}" class="college-breakdown-row" style="display: none;">
                                                        <td colspan="6" class="p-0">
                                                            <div class="bg-light border-top border-bottom p-4">
                                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                                    <h6 class="mb-0 text-primary">
                                                                        <i class="bi bi-building"></i> College Breakdown: {{ $cand->name }}
                                                                    </h6>
                                                                    <span class="badge bg-primary">{{ count($row['college_breakdown']) }} Colleges</span>
                                                                </div>
                                                                <div class="row g-3">
                                                                    @foreach($row['college_breakdown'] as $cb)
                                                                        <div class="col-md-6 col-lg-4 col-xl-3">
                                                                            <div class="card h-100 shadow-sm border-0">
                                                                                <div class="card-body p-3">
                                                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                                                        <h6 class="card-title mb-0 fw-bold" style="font-size: 0.95rem;">{{ $cb['college_name'] }}</h6>
                                                                                        <span class="badge bg-success" style="font-size: 0.75rem;">{{ number_format($cb['percentage'], 1) }}%</span>
                                                                                    </div>
                                                                                    
                                                                                    <div class="text-center my-3">
                                                                                        <div class="display-6 fw-bold text-primary">{{ number_format($cb['votes']) }}</div>
                                                                                        <small class="text-muted">votes</small>
                                                                                    </div>
                                                                                    
                                                                                    <div class="progress" style="height: 20px;">
                                                                                        <div class="progress-bar" 
                                                                                             role="progressbar" 
                                                                                             style="width: {{ min(100, $cb['percentage']) }}%; background: linear-gradient(90deg, #198754 0%, #20c997 100%);"
                                                                                             aria-valuenow="{{ $cb['percentage'] }}" 
                                                                                             aria-valuemin="0" 
                                                                                             aria-valuemax="100">
                                                                                            <span class="fw-semibold" style="font-size: 0.8rem;">{{ number_format($cb['percentage'], 1) }}%</span>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>

<style>
    .clickable-row {
        transition: background-color 0.2s ease;
    }
    
    .clickable-row:hover {
        background-color: #f0f7ff !important;
    }
    
    .college-breakdown-row {
        background-color: #f8f9fa;
    }
    
    .college-breakdown-row .card {
        transition: all 0.3s ease;
        border: 1px solid #e0e0e0;
    }
    
    .college-breakdown-row .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.15) !important;
        border-color: #0d6efd;
    }
    
    .results-table tbody tr {
        border-bottom: 1px solid #dee2e6;
    }
    
    .progress {
        border-radius: 8px;
        overflow: hidden;
    }
    
    .progress-bar {
        transition: width 0.6s ease;
    }
    
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .college-breakdown-row[style*="table-row"] td > div {
        animation: slideDown 0.3s ease;
    }
</style>

<script>
    const originalTotal = {{ $totalUploadedVoters }};
    let currentTotal = originalTotal;

    document.addEventListener('DOMContentLoaded', function () {
        var search = document.getElementById('resultsSearch');
        var rows = Array.prototype.slice.call(document.querySelectorAll('.results-row'));
        var expandAllBtn = document.getElementById('expandAllBtn');
        var collapseAllBtn = document.getElementById('collapseAllBtn');

        function applyFilter(q) {
            var term = (q || '').trim().toLowerCase();
            rows.forEach(function (tr) {
                var hay = tr.getAttribute('data-search') || '';
                var show = !term || hay.indexOf(term) !== -1;
                tr.style.display = show ? '' : 'none';
            });
        }

        if (search) {
            search.addEventListener('input', function () {
                applyFilter(search.value);
            });
        }

        function setAll(open) {
            var collapses = Array.prototype.slice.call(document.querySelectorAll('.accordion-collapse'));
            collapses.forEach(function (el) {
                var inst = bootstrap.Collapse.getOrCreateInstance(el, { toggle: false });
                if (open) inst.show(); else inst.hide();
            });
        }

        expandAllBtn && expandAllBtn.addEventListener('click', function () { setAll(true); });
        collapseAllBtn && collapseAllBtn.addEventListener('click', function () { setAll(false); });
    });

    function toggleCustomTotal() {
        const inputDiv = document.getElementById('customTotalInput');
        const btnText = document.getElementById('editTotalBtnText');
        
        if (inputDiv.classList.contains('d-none')) {
            inputDiv.classList.remove('d-none');
            btnText.textContent = 'Cancel';
        } else {
            inputDiv.classList.add('d-none');
            btnText.textContent = 'Edit Total';
        }
    }

    function applyCustomTotal() {
        const customValue = parseInt(document.getElementById('customTotalValue').value);
        
        if (!customValue || customValue < 1) {
            alert('Please enter a valid number greater than 0');
            return;
        }
        
        currentTotal = customValue;
        document.getElementById('uploadedVotersDisplay').textContent = customValue.toLocaleString();
        
        // Update PDF export link with custom total
        updatePdfExportLink(customValue);
        
        // Recalculate all percentages
        recalculatePercentages(customValue);
        
        // Hide input and show success message
        toggleCustomTotal();
        
        // Show temporary success message
        const display = document.getElementById('uploadedVotersDisplay');
        const originalHTML = display.innerHTML;
        display.innerHTML = customValue.toLocaleString() + ' <span class="badge bg-success ms-2">Updated!</span>';
        setTimeout(() => {
            display.innerHTML = customValue.toLocaleString();
        }, 3000);
    }

    function resetToUploaded() {
        document.getElementById('customTotalValue').value = originalTotal;
        currentTotal = originalTotal;
        document.getElementById('uploadedVotersDisplay').textContent = originalTotal.toLocaleString();
        
        // Reset PDF export link
        updatePdfExportLink(null);
        
        recalculatePercentages(originalTotal);
        toggleCustomTotal();
    }

    function updatePdfExportLink(customTotal) {
        const pdfBtn = document.getElementById('exportPdfBtn');
        const anonymousPdfBtn = document.getElementById('exportAnonymousPdfBtn');
        
        if (pdfBtn) {
            const baseUrl = pdfBtn.href.split('?')[0];
            if (customTotal && customTotal !== originalTotal) {
                pdfBtn.href = baseUrl + '?custom_total=' + customTotal;
                pdfBtn.innerHTML = '<i class="bi bi-file-pdf"></i> Export PDF (Custom Total)';
                pdfBtn.classList.remove('btn-outline-primary');
                pdfBtn.classList.add('btn-primary');
            } else {
                pdfBtn.href = baseUrl;
                pdfBtn.innerHTML = 'Export PDF';
                pdfBtn.classList.remove('btn-primary');
                pdfBtn.classList.add('btn-outline-primary');
            }
        }
        
        if (anonymousPdfBtn) {
            const baseUrl = anonymousPdfBtn.href.split('?')[0];
            if (customTotal && customTotal !== originalTotal) {
                anonymousPdfBtn.href = baseUrl + '?anonymous=1&custom_total=' + customTotal;
                anonymousPdfBtn.innerHTML = '<i class="bi bi-file-pdf"></i> Export PDF (Anonymous + Custom)';
                anonymousPdfBtn.classList.remove('btn-outline-warning');
                anonymousPdfBtn.classList.add('btn-warning');
            } else {
                anonymousPdfBtn.href = baseUrl + '?anonymous=1';
                anonymousPdfBtn.innerHTML = '<i class="bi bi-file-pdf"></i> Export PDF (Anonymous)';
                anonymousPdfBtn.classList.remove('btn-warning');
                anonymousPdfBtn.classList.add('btn-outline-warning');
            }
        }
    }

    function recalculatePercentages(newTotal) {
        // Find all percentage cells and recalculate based on position type
        document.querySelectorAll('.results-table').forEach(table => {
            const isRep = table.getAttribute('data-is-rep') === '1';
            const isCollegeSpecific = table.getAttribute('data-is-college-specific') === '1';
            const voters = parseInt(table.getAttribute('data-voters')) || 0;
            const collegeVoterCount = parseInt(table.getAttribute('data-college-voter-count')) || 0;
            
            // Determine the denominator for this position
            let denominator;
            if (isCollegeSpecific) {
                // College representatives use their college's voter count
                denominator = collegeVoterCount;
            } else if (isRep) {
                // Other representatives use the custom total (uploaded voters)
                denominator = newTotal;
            } else {
                // Executive positions use the voters count for that position
                denominator = voters;
            }
            
            // Recalculate percentages for all rows in this table
            table.querySelectorAll('tbody tr.results-row').forEach(row => {
                const voteCell = row.cells[3]; // Votes column
                if (voteCell) {
                    const votes = parseInt(voteCell.textContent.replace(/,/g, ''));
                    const percentageCell = row.cells[4]; // Percentage column
                    
                    if (percentageCell && !isNaN(votes) && denominator > 0) {
                        const newPercentage = (votes / denominator) * 100;
                        const badge = percentageCell.querySelector('.badge');
                        if (badge) {
                            badge.textContent = newPercentage.toFixed(1) + '%';
                        } else {
                            percentageCell.textContent = newPercentage.toFixed(1) + '%';
                        }
                    }
                }
            });
        });
    }

    function toggleCollegeBreakdown(rowId) {
        var breakdownRow = document.getElementById(rowId);
        var icon = document.getElementById('icon-' + rowId);
        
        if (breakdownRow) {
            var isHidden = breakdownRow.style.display === 'none';
            
            if (isHidden) {
                breakdownRow.style.display = 'table-row';
                if (icon) {
                    icon.classList.remove('bi-chevron-down');
                    icon.classList.add('bi-chevron-up');
                    icon.style.transform = 'rotate(180deg)';
                }
            } else {
                breakdownRow.style.display = 'none';
                if (icon) {
                    icon.classList.remove('bi-chevron-up');
                    icon.classList.add('bi-chevron-down');
                    icon.style.transform = 'rotate(0deg)';
                }
            }
        }
    }
</script>
