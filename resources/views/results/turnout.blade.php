<x-app-layout>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-11">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="h3 mb-1">Voter Turnout by College</h1>
                        <p class="text-muted mb-0">{{ $election->title }}</p>
                    </div>
                    <a href="{{ route('results.show', $election) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Results
                    </a>
                </div>

                <!-- Overall Statistics Card -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-3">
                            <i class="bi bi-graph-up text-primary"></i> Overall Turnout
                        </h5>
                        <div class="row g-3">
                            <div class="col-md-3">
                                <div class="p-3 bg-light rounded">
                                    <div class="text-muted small mb-1">Total Registered Students</div>
                                    <div class="h4 mb-0">{{ number_format($totalStudents) }}</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3 bg-light rounded">
                                    <div class="text-muted small mb-1">Students Who Voted</div>
                                    <div class="h4 mb-0 text-success">{{ number_format($totalVoted) }}</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3 bg-primary bg-opacity-10 rounded">
                                    <div class="text-muted small mb-1">Overall Turnout</div>
                                    <div class="h4 mb-0 text-primary">{{ number_format($overallTurnout, 2) }}%</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3 bg-info bg-opacity-10 rounded">
                                    <div class="text-muted small mb-1">Custom Calculation</div>
                                    <div class="h4 mb-0 text-info" id="customTurnout">—</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Turnout by College Table -->
                <div class="card shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bi bi-building"></i> Turnout by College
                        </h5>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-outline-secondary" onclick="toggleColumns()">
                                <i class="bi bi-eye" id="toggleIcon"></i> <span id="toggleBtnText">Hide Details</span>
                            </button>
                            <button class="btn btn-sm btn-primary" onclick="toggleEditMode()">
                                <i class="bi bi-pencil"></i> <span id="editBtnText">Edit Max Students</span>
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" id="turnoutTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>College</th>
                                        <th class="text-end toggleable-col">Registered Students</th>
                                        <th class="text-end toggleable-col">Max Students</th>
                                        <th class="text-end">Voted</th>
                                        <th class="text-end toggleable-col">Not Voted</th>
                                        <th class="text-end toggleable-col">Turnout % (Registered)</th>
                                        <th class="text-end toggleable-col">Turnout % (Max)</th>
                                        <th style="width: 180px;" class="toggleable-col">Progress</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($turnoutData as $college)
                                        @php
                                            $notVoted = $college->total_students - $college->voted_students;
                                            $percentage = $college->turnout_percentage ?? 0;
                                            
                                            // Color coding based on turnout
                                            if ($percentage >= 75) {
                                                $progressColor = 'success';
                                                $badgeColor = 'success';
                                            } elseif ($percentage >= 50) {
                                                $progressColor = 'info';
                                                $badgeColor = 'info';
                                            } elseif ($percentage >= 25) {
                                                $progressColor = 'warning';
                                                $badgeColor = 'warning';
                                            } else {
                                                $progressColor = 'danger';
                                                $badgeColor = 'danger';
                                            }
                                        @endphp
                                        <tr data-college-id="{{ $college->college_id }}" 
                                            data-college-name="{{ $college->college_name }}"
                                            data-voted="{{ $college->voted_students }}"
                                            data-registered="{{ $college->total_students }}">
                                            <td class="fw-semibold">{{ $college->college_name }}</td>
                                            <td class="text-end toggleable-col">{{ number_format($college->total_students) }}</td>
                                            <td class="text-end toggleable-col">
                                                <span class="max-display">{{ number_format($college->total_students) }}</span>
                                                <input type="number" 
                                                       class="form-control form-control-sm max-input d-none" 
                                                       value="{{ $college->total_students }}"
                                                       min="0"
                                                       style="width: 100px; display: inline-block;"
                                                       onchange="calculateCustomPercentage()">
                                            </td>
                                            <td class="text-end text-success fw-semibold">{{ number_format($college->voted_students) }}</td>
                                            <td class="text-end text-muted toggleable-col">{{ number_format($notVoted) }}</td>
                                            <td class="text-end toggleable-col">
                                                <span class="badge bg-{{ $badgeColor }}">
                                                    {{ number_format($percentage, 2) }}%
                                                </span>
                                            </td>
                                            <td class="text-end toggleable-col">
                                                <span class="badge bg-info custom-percentage">—</span>
                                            </td>
                                            <td class="toggleable-col">
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar bg-{{ $progressColor }} registered-progress" 
                                                         role="progressbar" 
                                                         style="width: {{ $percentage }}%"
                                                         aria-valuenow="{{ $percentage }}" 
                                                         aria-valuemin="0" 
                                                         aria-valuemax="100">
                                                        @if($percentage > 10)
                                                            {{ number_format($percentage, 1) }}%
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-light fw-bold">
                                    <tr>
                                        <td>TOTAL</td>
                                        <td class="text-end toggleable-col" id="totalRegistered">{{ number_format($totalStudents) }}</td>
                                        <td class="text-end toggleable-col" id="totalMax">{{ number_format($totalStudents) }}</td>
                                        <td class="text-end text-success" id="totalVoted">{{ number_format($totalVoted) }}</td>
                                        <td class="text-end text-muted toggleable-col" id="totalNotVoted">{{ number_format($totalStudents - $totalVoted) }}</td>
                                        <td class="text-end toggleable-col">
                                            <span class="badge bg-primary">
                                                {{ number_format($overallTurnout, 2) }}%
                                            </span>
                                        </td>
                                        <td class="text-end toggleable-col">
                                            <span class="badge bg-info" id="totalCustomPercentage">—</span>
                                        </td>
                                        <td class="toggleable-col">
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-primary" 
                                                     id="totalProgressBar"
                                                     role="progressbar" 
                                                     style="width: {{ $overallTurnout }}%"
                                                     aria-valuenow="{{ $overallTurnout }}" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="100">
                                                    {{ number_format($overallTurnout, 1) }}%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Legend -->
                <div class="card shadow-sm mt-3">
                    <div class="card-body">
                        <h6 class="mb-3">Turnout Legend</h6>
                        <div class="row g-2">
                            <div class="col-md-3">
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-success me-2">75%+</span>
                                    <span class="small">Excellent</span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-info me-2">50-74%</span>
                                    <span class="small">Good</span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-warning me-2">25-49%</span>
                                    <span class="small">Fair</span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-danger me-2">0-24%</span>
                                    <span class="small">Low</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info Note -->
                <div class="alert alert-info mt-3">
                    <i class="bi bi-info-circle"></i>
                    <strong>Note:</strong> 
                    <ul class="mb-0 mt-2">
                        <li><strong>Registered Students:</strong> Students currently in the system</li>
                        <li><strong>Max Students:</strong> Click "Edit Max Students" to input actual enrollment numbers</li>
                        <li><strong>Turnout % (Registered):</strong> Based on registered students in system</li>
                        <li><strong>Turnout % (Max):</strong> Based on your custom max student input</li>
                        <li><strong>Administration college is completely excluded</strong> from all data and calculations</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
let editMode = false;
let columnsVisible = true;

function toggleColumns() {
    columnsVisible = !columnsVisible;
    const toggleableCols = document.querySelectorAll('.toggleable-col');
    const toggleBtn = document.getElementById('toggleBtnText');
    const toggleIcon = document.getElementById('toggleIcon');
    
    if (columnsVisible) {
        toggleableCols.forEach(el => el.style.display = '');
        toggleBtn.textContent = 'Hide Details';
        toggleIcon.className = 'bi bi-eye';
    } else {
        toggleableCols.forEach(el => el.style.display = 'none');
        toggleBtn.textContent = 'Show Details';
        toggleIcon.className = 'bi bi-eye-slash';
    }
}

function toggleEditMode() {
    editMode = !editMode;
    const maxDisplays = document.querySelectorAll('.max-display');
    const maxInputs = document.querySelectorAll('.max-input');
    const editBtn = document.getElementById('editBtnText');
    
    if (editMode) {
        maxDisplays.forEach(el => el.classList.add('d-none'));
        maxInputs.forEach(el => el.classList.remove('d-none'));
        editBtn.textContent = 'Save Changes';
        calculateCustomPercentage();
    } else {
        maxDisplays.forEach(el => el.classList.remove('d-none'));
        maxInputs.forEach(el => el.classList.add('d-none'));
        editBtn.textContent = 'Edit Max Students';
    }
}

function calculateCustomPercentage() {
    const rows = document.querySelectorAll('#turnoutTable tbody tr');
    let totalVoted = 0;
    let totalMax = 0;
    let totalRegistered = 0;
    
    rows.forEach(row => {
        const voted = parseInt(row.dataset.voted);
        const registered = parseInt(row.dataset.registered);
        const maxInput = row.querySelector('.max-input');
        const maxValue = maxInput ? parseInt(maxInput.value) || registered : registered;
        
        // Update max display
        const maxDisplay = row.querySelector('.max-display');
        if (maxDisplay) {
            maxDisplay.textContent = maxValue.toLocaleString();
        }
        
        // Calculate percentage based on max
        const customPercentage = maxValue > 0 ? (voted / maxValue) * 100 : 0;
        const customBadge = row.querySelector('.custom-percentage');
        if (customBadge) {
            customBadge.textContent = customPercentage.toFixed(2) + '%';
            
            // Update badge color
            customBadge.className = 'badge';
            if (customPercentage >= 75) {
                customBadge.classList.add('bg-success');
            } else if (customPercentage >= 50) {
                customBadge.classList.add('bg-info');
            } else if (customPercentage >= 25) {
                customBadge.classList.add('bg-warning');
            } else {
                customBadge.classList.add('bg-danger');
            }
        }
        
        // Add to totals (Administration already excluded from query)
        totalVoted += voted;
        totalMax += maxValue;
        totalRegistered += registered;
    });
    
    // Update footer totals
    document.getElementById('totalMax').textContent = totalMax.toLocaleString();
    document.getElementById('totalRegistered').textContent = totalRegistered.toLocaleString();
    document.getElementById('totalVoted').textContent = totalVoted.toLocaleString();
    document.getElementById('totalNotVoted').textContent = (totalRegistered - totalVoted).toLocaleString();
    
    // Calculate and display custom turnout percentage
    const customTurnoutPercentage = totalMax > 0 ? (totalVoted / totalMax) * 100 : 0;
    document.getElementById('totalCustomPercentage').textContent = customTurnoutPercentage.toFixed(2) + '%';
    document.getElementById('customTurnout').textContent = customTurnoutPercentage.toFixed(2) + '%';
    
    // Update progress bar
    const progressBar = document.getElementById('totalProgressBar');
    progressBar.style.width = customTurnoutPercentage + '%';
    progressBar.setAttribute('aria-valuenow', customTurnoutPercentage);
    progressBar.textContent = customTurnoutPercentage.toFixed(1) + '%';
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    calculateCustomPercentage();
});
</script>

<style>
    .max-input {
        text-align: right;
    }
    
    .toggleable-col {
        transition: all 0.3s ease;
    }
</style>
