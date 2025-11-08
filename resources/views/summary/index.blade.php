@extends('layouts.app')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <h2>Dashboard Overview</h2>
        <div class="date-badge">
            <i class="fas fa-calendar-alt"></i>
            <span>{{ date('F d, Y') }}</span>
        </div>
    </div>

    <div class="stats-grid">
        <!-- Total Entries Card -->
        <div class="stat-card entries-card">
            <div class="stat-icon">
                <div class="icon-wrapper primary-gradient">
                    <i class="fas fa-list-alt"></i>
                </div>
            </div>
            <div class="stat-content">
                <div class="stat-value">{{ number_format($totalEntries) }}</div>
                <div class="stat-label">Total Entries</div>
                <div class="stat-progress">
                    <div class="progress-line primary-gradient"></div>
                </div>
            </div>
        </div>

        <!-- Total Amount Card -->
        <div class="stat-card amount-card">
            <div class="stat-icon">
                <div class="icon-wrapper success-gradient">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
            <div class="stat-content">
                <div class="stat-value">PKR {{ number_format($totalAmount, 2) }}</div>
                <div class="stat-label">Total Amount</div>
                <div class="stat-progress">
                    <div class="progress-line success-gradient"></div>
                </div>
            </div>
        </div>

        <!-- Rider Amount Card -->
        <div class="stat-card rider-card">
            <div class="stat-icon">
                <div class="icon-wrapper warning-gradient">
                    <i class="fas fa-motorcycle"></i>
                </div>
            </div>
            <div class="stat-content">
                <div class="stat-value">PKR {{ number_format($totalRiderAmount, 2) }}</div>
                <div class="stat-label">Rider Amount</div>
                <div class="stat-progress">
                    <div class="progress-line warning-gradient"></div>
                </div>
            </div>
        </div>

        <!-- Companies Card - Superadmin Only -->
        @if($user->isSuperAdmin())
        <div class="stat-card companies-card">
            <div class="stat-icon">
                <div class="icon-wrapper info-gradient">
                    <i class="fas fa-building"></i>
                </div>
            </div>
            <div class="stat-content">
                <div class="stat-value">{{ number_format($totalCompanies) }}</div>
                <div class="stat-label">Companies</div>
                <div class="stat-progress">
                    <div class="progress-line info-gradient"></div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<style>
:root {
    --primary-color: #4361ee;
    --primary-light: #4895ef;
    --success-color: #2ec4b6;
    --success-light: #3dd5c4;
    --warning-color: #ff9f1c;
    --warning-light: #ffbf69;
    --info-color: #3a86ff;
    --info-light: #4da3ff;
    --card-bg: #ffffff;
    --text-primary: #2b2d42;
    --text-secondary: #8d99ae;
    --border-radius: 16px;
    --box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
}

.dashboard-container {
    padding: 2rem;
    max-width: 1400px;
    margin: 0 auto;
}

.dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
}

.dashboard-header h2 {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--text-primary);
    margin: 0;
    background: linear-gradient(90deg, var(--primary-color), var(--info-color));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.date-badge {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    border-radius: 50px;
    box-shadow: var(--box-shadow);
    font-size: 0.875rem;
    color: var(--text-primary);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
}

.stat-card {
    position: relative;
    background: var(--card-bg);
    border-radius: var(--border-radius);
    box-shadow: var(--box-shadow);
    padding: 1.5rem;
    overflow: hidden;
    transition: var(--transition);
    display: flex;
    align-items: flex-start;
    gap: 1.25rem;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    animation: shimmer 2s infinite;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
}

.stat-icon {
    flex-shrink: 0;
}

.icon-wrapper {
    width: 60px;
    height: 60px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.primary-gradient {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
}

.success-gradient {
    background: linear-gradient(135deg, var(--success-color), var(--success-light));
}

.warning-gradient {
    background: linear-gradient(135deg, var(--warning-color), var(--warning-light));
}

.info-gradient {
    background: linear-gradient(135deg, var(--info-color), var(--info-light));
}

.stat-content {
    flex-grow: 1;
}

.stat-value {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 0.25rem;
}

.stat-label {
    color: var(--text-secondary);
    font-size: 0.875rem;
    margin-bottom: 1rem;
}

.stat-progress {
    height: 6px;
    background: rgba(0, 0, 0, 0.05);
    border-radius: 3px;
    overflow: hidden;
}

.progress-line {
    height: 100%;
    width: 85%;
    border-radius: 3px;
}

@keyframes shimmer {
    0% {
        transform: translateX(-100%);
    }
    100% {
        transform: translateX(100%);
    }
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .dashboard-container {
        padding: 1rem;
    }
    
    .dashboard-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .stat-card {
        padding: 1.25rem;
    }
    
    .icon-wrapper {
        width: 50px;
        height: 50px;
        font-size: 1.25rem;
    }
    
    .stat-value {
        font-size: 1.5rem;
    }
}

/* Dark mode support */
@media (prefers-color-scheme: dark) {
    :root {
        --card-bg: #1f2937;
        --text-primary: #f3f4f6;
        --text-secondary: #9ca3af;
        --box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }
    
    .date-badge {
        background: rgba(31, 41, 55, 0.8);
    }
}
</style>
@endsection
