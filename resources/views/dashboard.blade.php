@extends('layouts.app')

@section('content')
<!-- Dashboard Header -->
<div class="row mb-4">
    <div class="col-md-8">
        <h2 class="mb-0">
            <i class="fas fa-tachometer-alt me-2 text-primary"></i>Dashboard
        </h2>
        <p class="text-muted mb-0">Manage and view all your data entries</p>
        @if(isset($currentTime))
        <small class="text-info">
            <i class="fas fa-clock me-1"></i>Current Time (Pakistan): {{ $currentTime->format('Y-m-d H:i:s') }}
        </small>
        @endif
    </div>
    <div class="col-md-4 text-end">
        @if(!auth()->user()->isViewer())
        <a href="/entries/create" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>New Entry
        </a>
        @else
        <span class="badge bg-info fs-6">
            <i class="fas fa-eye me-1"></i>Viewer Mode - Read Only
        </span>
        @endif
    </div>
</div>

<!-- Time-based Filter Alert -->
@if(!$showAllEntries)
<div class="alert alert-info alert-dismissible fade show" role="alert">
    <i class="fas fa-info-circle me-2"></i>
    <strong>Current View:</strong> Showing only today's entries (after 12:00 AM Pakistan time). 
    <a href="{{ request()->fullUrlWithQuery(['show_all' => '1']) }}" class="alert-link">Click here to view all entries</a>
    or use the date filters below.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@else
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle me-2"></i>
    <strong>Current View:</strong> Showing all entries. 
    <a href="{{ url()->current() }}" class="alert-link">Click here to view today's entries only</a>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<!-- Advanced Filters -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-light">
        <h5 class="mb-0">
            <i class="fas fa-filter me-2"></i>Advanced Filters
            <button class="btn btn-sm btn-outline-primary ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#filtersCollapse">
                <i class="fas fa-chevron-down"></i>
            </button>
        </h5>
    </div>
    <div class="collapse show" id="filtersCollapse">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Company</label>
                    <select id="companyFilter" class="form-select">
                        <option value="">All Companies</option>
                        @foreach($entries->groupBy('company.name') as $companyName => $group)
                            <option value="{{ $companyName }}">{{ $companyName }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Created By</label>
                    <select id="creatorFilter" class="form-select">
                        <option value="">All Users</option>
                        @foreach($entries->groupBy('creator.name') as $creatorName => $group)
                            <option value="{{ $creatorName }}">{{ $creatorName }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Quick Date Range</label>
                    <select class="form-select" id="dateFilter">
                        <option value="">Default (Today's Entries)</option>
                        <option value="today" {{ request('dateFilter') == 'today' ? 'selected' : '' }}>Today Only</option>
                        <option value="week" {{ request('dateFilter') == 'week' ? 'selected' : '' }}>This Week</option>
                        <option value="month" {{ request('dateFilter') == 'month' ? 'selected' : '' }}>This Month</option>
                        <option value="custom" {{ request('dateFilter') == 'custom' ? 'selected' : '' }}>Custom Range</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Custom Date Range</label>
                    <div class="date-range-container">
                        <button type="button" class="btn btn-outline-secondary btn-sm w-100 mb-2" id="dateRangeToggle">
                            <i class="fas fa-calendar-alt me-2"></i>Select Date Range
                            <span id="dateRangeClearIndicator" class="ms-2 text-success" style="display: none;">
                                <i class="fas fa-check"></i>
                            </span>
                        </button>
                        <div class="date-range-inputs" id="dateRangeInputs" style="display: none;">
                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <label class="form-label small">From</label>
                                    <input type="date" class="form-control form-control-sm" id="dateFrom">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small">To</label>
                                    <input type="date" class="form-control form-control-sm" id="dateTo">
                                </div>
                            </div>
                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-outline-secondary btn-sm" id="clearDateRange">Clear</button>
                                <button type="button" class="btn btn-primary btn-sm" id="applyDateRange">Apply</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-3 mt-2">
                <div class="col-md-3">
                    <label class="form-label">Min Amount</label>
                    <input type="number" id="minAmount" class="form-control" placeholder="0.00" step="0.01">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Max Amount</label>
                    <input type="number" id="maxAmount" class="form-control" placeholder="999999.99" step="0.01">
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <button id="clearFilters" class="btn btn-outline-secondary me-2">
                        <i class="fas fa-times me-1"></i>Clear Filters
                    </button>
                    <button id="resetToDefault" class="btn btn-outline-primary me-2">
                        <i class="fas fa-home me-1"></i>Back to Default
                    </button>
                    <button id="exportData" class="btn btn-success">
                        <i class="fas fa-download me-1"></i>Export to Excel
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Data Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0">
            <i class="fas fa-table me-2"></i>Data Entries
        </h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="entriesTable">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Company</th>
                        <th>Name</th>
                        <th>Account Number</th>
                        <th>Amount</th>
                        <th>Phone</th>
                        <th>Created By</th>
                        <th>Date</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($entries as $entry)
                    <tr data-amount="{{ $entry->amount }}">
                        <td><span class="badge bg-primary">{{ $entry->id }}</span></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-building me-2 text-muted"></i>
                                {{ $entry->company->name }}
                            </div>
                        </td>
                        <td>
                            <div class="fw-medium">{{ $entry->name }}</div>
                        </td>
                        <td>
                            <code class="text-dark">{{ $entry->account_number }}</code>
                        </td>
                        <td>
                            <span class="fw-bold text-success">{{ number_format($entry->amount, 2) }}</span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-phone me-2 text-muted"></i>
                                {{ $entry->phone }}
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-user me-2 text-muted"></i>
                                {{ $entry->creator->name }}
                            </div>
                        </td>
                        <td>
                            <div class="small">
                                <div class="fw-medium">{{ $entry->created_at->format('M d, Y') }}</div>
                                <div class="text-muted">{{ $entry->created_at->format('h:i A') }}</div>
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-sm btn-outline-primary" title="View Details" onclick="viewEntry({{ $entry->id }})">
                                    <i class="fas fa-eye"></i>
                                </button>
                                @if(!auth()->user()->isViewer())
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Delete" onclick="deleteEntry({{ $entry->id }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <th colspan="4" class="text-end fw-bold">Total Amount:</th>
                        <th class="text-end">
                            <span class="fw-bold text-success fs-6" id="totalAmount">${{ number_format($entries->sum('amount'), 2) }}</span>
                        </th>
                        <th colspan="4"></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Entry Details Modal -->
<div class="modal fade" id="entryModal" tabindex="-1">
    <div class="modal-dialog modal-lg ">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-info-circle me-2"></i>Entry Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal">x</button>
            </div>
            <div class="modal-body" id="entryModalBody">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Initialize DataTable with advanced features
    let table = $('#entriesTable').DataTable({
        responsive: true,
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
             '<"row"<"col-sm-12"tr>>' +
             '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        order: [[0, 'desc']], // Order by ID descending (newest first)
        columnDefs: [
            {
                targets: [4], // Amount column
                className: 'text-end'
            },
            {
                targets: [8], // Actions column
                orderable: false,
                searchable: false
            }
        ],
        language: {
            search: '<i class="fas fa-search"></i>',
            searchPlaceholder: 'Search entries...',
            lengthMenu: 'Show _MENU_ entries per page',
            info: 'Showing _START_ to _END_ of _TOTAL_ entries',
            paginate: {
                first: '<i class="fas fa-angle-double-left"></i>',
                previous: '<i class="fas fa-angle-left"></i>',
                next: '<i class="fas fa-angle-right"></i>',
                last: '<i class="fas fa-angle-double-right"></i>'
            }
        }
    });

    // Custom filtering functions
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
        // Company filter
        let companyFilter = $('#companyFilter').val();
        if (companyFilter && data[1].indexOf(companyFilter) === -1) {
            return false;
        }

        // Creator filter
        let creatorFilter = $('#creatorFilter').val();
        if (creatorFilter && data[6].indexOf(creatorFilter) === -1) {
            return false;
        }

        // Date range filter
        let dateFrom = $('#dateFrom').val();
        let dateTo = $('#dateTo').val();
        if (dateFrom || dateTo) {
            let entryDate = new Date($(table.row(dataIndex).node()).find('td:eq(7) .fw-medium').text());
            
            if (dateFrom && entryDate < new Date(dateFrom)) {
                return false;
            }
            if (dateTo && entryDate > new Date(dateTo + ' 23:59:59')) {
                return false;
            }
        }

        // Amount range filter
        let minAmount = parseFloat($('#minAmount').val()) || 0;
        let maxAmount = parseFloat($('#maxAmount').val()) || Infinity;
        let amount = parseFloat(data[4].replace(/[$,]/g, ''));
        
        if (amount < minAmount || amount > maxAmount) {
            return false;
        }

        return true;
    });

    // FIXED: Update totals based on filtered data using data attributes
    function updateTotals() {
        let totalAmount = 0;
        
        // Use the data-amount attribute from visible rows
        table.rows({search: 'applied'}).every(function() {
            let rowNode = this.node();
            let amount = parseFloat($(rowNode).attr('data-amount')) || 0;
            totalAmount += amount;
        });
        
        console.log('Total calculated:', totalAmount); // Debug log
        
        // Update the footer total
        $('#totalAmount').text(totalAmount.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
        
        // Add animation effect
        $('#totalAmount').addClass('updated-total');
        setTimeout(() => {
            $('#totalAmount').removeClass('updated-total');
        }, 1000);
    }

    // Apply filters on change
    $('#companyFilter, #creatorFilter, #dateFrom, #dateTo, #minAmount, #maxAmount').on('change keyup', function() {
        table.draw();
        updateFilterBadge();
        setTimeout(updateTotals, 100); // Small delay to ensure filtering is complete
    });

    // Clear filters
    $('#clearFilters').on('click', function() {
        $('#companyFilter, #creatorFilter').val('');
        $('#dateFrom, #dateTo, #minAmount, #maxAmount').val('');
        table.search('').draw();
        updateFilterBadge();
        setTimeout(updateTotals, 100);
    });

    // Reset to default view (today's entries)
    $('#resetToDefault').on('click', function() {
        // Navigate back to the default dashboard view (no URL parameters)
        window.location.href = window.location.pathname;
    });

    // Update totals when table is redrawn (pagination, search, etc.)
    table.on('draw', function() {
        setTimeout(updateTotals, 100);
    });

    // Initial totals calculation
    setTimeout(updateTotals, 500);

    // Update filter badge
    function updateFilterBadge() {
        let activeFilters = 0;
        if ($('#companyFilter').val()) activeFilters++;
        if ($('#creatorFilter').val()) activeFilters++;
        if ($('#dateFrom').val()) activeFilters++;
        if ($('#dateTo').val()) activeFilters++;
        if ($('#minAmount').val()) activeFilters++;
        if ($('#maxAmount').val()) activeFilters++;

        let badge = $('.card-header h5 .badge');
        if (activeFilters > 0) {
            if (badge.length === 0) {
                $('.card-header h5').append(`<span class="badge bg-primary ms-2">${activeFilters} active</span>`);
            } else {
                badge.text(`${activeFilters} active`);
            }
        } else {
            badge.remove();
        }
    }

    // Export functionality
    $('#exportData').on('click', function() {
        // Get filtered data
        let filteredData = table.rows({search: 'applied'}).data().toArray();
        
        // Create CSV content
        let csvContent = 'ID,Company,Name,Account Number,Amount,Phone,Created By,Date\n';
        
        filteredData.forEach(row => {
            // Clean the data for CSV
            let cleanRow = [
                row[0].replace(/<[^>]*>/g, '').trim(), // ID
                row[1].replace(/<[^>]*>/g, '').trim(), // Company
                row[2].replace(/<[^>]*>/g, '').trim(), // Name
                row[3].replace(/<[^>]*>/g, '').trim(), // Account Number
                row[4].replace(/<[^>]*>/g, '').replace('$', '').trim(), // Amount
                row[5].replace(/<[^>]*>/g, '').trim(), // Phone
                row[6].replace(/<[^>]*>/g, '').trim(), // Created By
                row[7].replace(/<[^>]*>/g, '').trim()  // Date
            ];
            csvContent += cleanRow.map(field => `"${field}"`).join(',') + '\n';
        });
        
        // Download CSV
        let blob = new Blob([csvContent], { type: 'text/csv' });
        let url = window.URL.createObjectURL(blob);
        let a = document.createElement('a');
        a.href = url;
        a.download = `entries_${new Date().toISOString().slice(0, 10)}.csv`;
        a.click();
        window.URL.revokeObjectURL(url);
    });

    // Add some animations
    $('#entriesTable tbody tr').hover(
        function() {
            $(this).addClass('table-active');
        },
        function() {
            $(this).removeClass('table-active');
        }
    );

    // ===== DATE FILTER FUNCTIONALITY (EXACT COPY FROM HBL KONNECT) =====
    let customDateRange = null;

    // Enhanced Date Range Functionality
    $('#dateRangeToggle').click(function(e) {
        e.stopPropagation();
        $('#dateRangeInputs').toggle();
    });

    // Close date range picker when clicking outside
    $(document).click(function(e) {
        if (!$(e.target).closest('.date-range-container').length) {
            $('#dateRangeInputs').hide();
        }
    });

    // Apply custom date range
    $('#applyDateRange').click(function() {
        const fromDate = $('#dateFrom').val();
        const toDate = $('#dateTo').val();
        
        if (!fromDate || !toDate) {
            alert('Please select both from and to dates');
            return;
        }
        
        if (new Date(fromDate) > new Date(toDate)) {
            alert('From date cannot be later than to date');
            return;
        }
        
        customDateRange = { from: fromDate, to: toDate };
        updateDateRangeDisplay();
        $('#dateRangeInputs').hide();
        $('#dateFilter').val(''); // Clear quick filter
        
        // Navigate to server with custom date range parameters (SAME AS HBL KONNECT)
        setTimeout(() => {
            window.location.href = `?from_date=${fromDate}&to_date=${toDate}`;
        }, 300);
    });

    // Clear custom date range
    $('#clearDateRange').click(function() {
        clearCustomDateRange();
    });

    // Handle quick date filter change (EXACT COPY FROM HBL KONNECT)
    $('#dateFilter').on('change', function() {
        const value = $(this).val();
        console.log('Date filter dropdown changed to:', value);
        
        if (value === 'custom') {
            $('#dateRangeToggle').click();
        } else {
            clearCustomDateRange();
            // Directly navigate to URL with filter parameter (same as HBL Konnect)
            if (value) {
                setTimeout(() => {
                    window.location.href = `?dateFilter=${value}`;
                }, 300);
            } else {
                window.location.href = window.location.pathname;
            }
        }
    });

    function updateDateRangeDisplay() {
        if (customDateRange) {
            const fromFormatted = new Date(customDateRange.from).toLocaleDateString('en-GB');
            const toFormatted = new Date(customDateRange.to).toLocaleDateString('en-GB');
            $('#dateRangeClearIndicator').show();
            $('#dateRangeToggle').html(`
                <i class="fas fa-calendar-check me-2"></i>Date Range Active
                <span class="ms-2 text-success">
                    <i class="fas fa-check"></i>
                </span>
            `);
        }
    }

    function clearCustomDateRange() {
        customDateRange = null;
        $('#dateFrom, #dateTo').val('');
        $('#dateRangeClearIndicator').hide();
        $('#dateRangeToggle').html('<i class="fas fa-calendar-alt me-2"></i>Select Date Range');
        $('#dateRangeInputs').hide();
    }

    // Initialize date range display if URL parameters exist (SAME AS HBL KONNECT)
    const urlParams = new URLSearchParams(window.location.search);
    const fromDateParam = urlParams.get('from_date');
    const toDateParam = urlParams.get('to_date');
    
    if (fromDateParam && toDateParam) {
        customDateRange = { from: fromDateParam, to: toDateParam };
        updateDateRangeDisplay();
        console.log('Initialized custom date range from URL:', customDateRange);
    }

    // Simplified client-side filtering - only for non-date filters
    // Date filtering is handled by the backend
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
        // Company filter
        let companyFilter = $('#companyFilter').val();
        if (companyFilter && data[1].indexOf(companyFilter) === -1) {
            return false;
        }

        // Creator filter
        let creatorFilter = $('#creatorFilter').val();
        if (creatorFilter && data[6].indexOf(creatorFilter) === -1) {
            return false;
        }

        // Amount range filter
        let minAmount = parseFloat($('#minAmount').val()) || 0;
        let maxAmount = parseFloat($('#maxAmount').val()) || Infinity;
        let amount = parseFloat(data[4].replace(/[$,]/g, ''));
        
        if (amount < minAmount || amount > maxAmount) {
            return false;
        }

        // Custom date range filter (only when using the date picker)
        if (customDateRange) {
            let entryDateText = $(table.row(dataIndex).node()).find('td:eq(7) .fw-medium').text();
            let entryDate = new Date(entryDateText);
            
            if (!isNaN(entryDate.getTime())) {
                const fromDate = new Date(customDateRange.from);
                const toDate = new Date(customDateRange.to);
                toDate.setHours(23, 59, 59, 999); // End of day
                
                if (entryDate < fromDate || entryDate > toDate) {
                    return false;
                }
            }
        }

        return true;
    });
});

// View entry details
function viewEntry(entryId) {
    // Redirect to the dedicated entry details page
    window.location.href = `/entries/${entryId}`;
}

// Delete entry
function deleteEntry(entryId) {
    if (confirm('Are you sure you want to delete this entry? This action cannot be undone.')) {
        // Create and submit form
        let form = document.createElement('form');
        form.method = 'POST';
        form.action = `/entries/${entryId}`;
        
        let csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        
        let methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        
        form.appendChild(csrfInput);
        form.appendChild(methodInput);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<style>

    /* Modal z-index and backdrop styling - NO FLEX */
.modal {
    z-index: 9999 !important;
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    width: 100vw !important;
    height: 100vh !important;
    padding: 20px !important;
    overflow-y: auto !important;
    /* Remove any Bootstrap margin/padding */
    margin: 0 !important;
}
/* When modal is shown */
.modal.show {
    display: block !important;
}
.modal-backdrop {
    z-index: 9998 !important;
    background-color: rgba(0, 0, 0, 0.5) !important;
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    width: 100vw !important;
    height: 100vh !important;
}
.modal-dialog {
    z-index: 10000 !important;
    position: relative !important;
    /* Simple top margin approach */
    margin: 0 auto !important;
    margin-top: 130px !important;
    max-width: 500px !important;
    width: 90% !important;
    max-height: 90vh !important;
    transform: none !important;
}
/* Mobile specific fixes */
@media (max-width: 768px) {
    .modal {
        padding: 10px !important;
    }
    
    .modal-dialog {
        max-width: 95% !important;
        margin-top: 110px !important;
        transform: none !important;
    }
    
    .modal-content {
        max-height: calc(100vh - 40px) !important;
        overflow-y: auto !important;
    }
}
/* Extra small devices */
@media (max-width: 576px) {
    .modal-dialog {
        max-width: 98% !important;
        margin-top: 60px !important;
        transform: none !important;
    }
    
    .modal-content {
        max-height: calc(100vh - 20px) !important;
    }
}
/* Ensure modal shows properly when opened */
.modal.show {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
}
/* Fix for Bootstrap modal fade animation - DISABLE TRANSFORM */
.modal.fade .modal-dialog {
    transform: none !important;
    transition: opacity 0.15s linear !important;
}
.modal.fade:not(.show) .modal-dialog {
    transform: none !important;
    opacity: 0 !important;
}
.modal.fade.show .modal-dialog {
    transform: none !important;
    opacity: 1 !important;
}
/* Additional fix for viewport issues */
body.modal-open {
    overflow: hidden !important;
    padding-right: 0 !important;
}
/* Ensure proper scrolling on small screens */
.modal-body {
    max-height: 60vh;
    overflow-y: auto;
}
/* Custom DataTable styling */
.dataTables_wrapper .dataTables_length select,
.dataTables_wrapper .dataTables_filter input {
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    padding: 0.375rem 0.75rem;
}

.dataTables_wrapper .dataTables_filter {
    position: relative;
}

.dataTables_wrapper .dataTables_filter input {
    padding-left: 2.5rem;
}

.dataTables_wrapper .dataTables_filter label::before {
    content: '\f002';
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    position: absolute;
    left: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    z-index: 10;
}

/* Responsive improvements */
@media (max-width: 768px) {
    .card-body {
        padding: 0.75rem;
    }
    
    .btn-group {
        flex-direction: column;
    }
    
    .btn-group .btn {
        border-radius: 0.375rem !important;
        margin-bottom: 0.25rem;
    }
}

/* Animation for table rows */
#entriesTable tbody tr {
    transition: all 0.2s ease;
}

#entriesTable tbody tr:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

/* Statistics cards animation */
.card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15) !important;
}

/* Filter collapse animation */
#filtersCollapse {
    transition: all 0.3s ease;
}

/* Custom badge styling */
.badge {
    font-size: 0.75em;
}

/* Loading animation */
.dataTables_processing {
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.8), transparent);
    animation: loading 1.5s infinite;
}

@keyframes loading {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

/* Total amounts animation */
.updated-total {
    animation: totalUpdate 0.5s ease-in-out;
}

@keyframes totalUpdate {
    0% { 
        transform: scale(1);
        background-color: transparent;
    }
    50% { 
        transform: scale(1.1);
        background-color: rgba(40, 167, 69, 0.2);
        border-radius: 4px;
        padding: 2px 4px;
    }
    100% { 
        transform: scale(1);
        background-color: transparent;
    }
}

/* Footer styling */
tfoot th {
    background-color: #f8f9fa !important;
    border-top: 2px solid #dee2e6;
    font-weight: 600;
}

tfoot .text-success {
    color: #198754 !important;
}
</style>
@endsection