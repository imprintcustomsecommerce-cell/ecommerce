@extends('admin.app')

@section('title','Reports')
@section('subtitle','Business and inventory overview')

@section('content')

<div class="reports-page">

    <div class="report-hero">
        <div>
            <span>Inventory Summary</span>
            <h2>Reports Overview</h2>
            <p>Track products, featured drops, collaborations, and category performance.</p>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">👕</div>
            <div>
                <p>Total Products</p>
                <h3>{{ $totalProducts }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">⭐</div>
            <div>
                <p>Featured Products</p>
                <h3>{{ $featuredProducts }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">🤝</div>
            <div>
                <p>Collaborations</p>
                <h3>{{ $totalCollaborations }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">🔥</div>
            <div>
                <p>Limited Drops</p>
                <h3>{{ $limitedCollaborations }}</h3>
            </div>
        </div>
    </div>

    <div class="reports-grid">
        <div class="panel">
            <div class="panel-header">
                <div>
                    <h3>Products by Category</h3>
                    <p>Product distribution based on assigned categories</p>
                </div>
            </div>

            @if($categories->count())
                <div class="category-list">
                    @foreach($categories as $row)
                        @php
                            $percent = $totalProducts > 0 ? round(($row->total / $totalProducts) * 100) : 0;
                        @endphp

                        <div class="category-item">
                            <div class="category-info">
                                <strong>{{ $row->category }}</strong>
                                <span>{{ $row->total }} item/s</span>
                            </div>

                            <div class="progress-wrap">
                                <div class="progress-bar" style="width: {{ $percent }}%;"></div>
                            </div>

                            <span class="percent">{{ $percent }}%</span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty">No category data yet</div>
            @endif
        </div>

        <div class="panel">
            <div class="panel-header">
                <div>
                    <h3>Insights</h3>
                    <p>Quick business notes</p>
                </div>
            </div>

            <div class="insight-list">
                <div class="insight-item">
                    <span class="dot"></span>
                    <p>You currently have <strong>{{ $totalProducts }}</strong> products listed.</p>
                </div>

                <div class="insight-item">
                    <span class="dot"></span>
                    <p><strong>{{ $featuredProducts }}</strong> products are marked as featured.</p>
                </div>

                <div class="insight-item">
                    <span class="dot"></span>
                    <p>You have <strong>{{ $totalCollaborations }}</strong> collaboration items.</p>
                </div>

                <div class="insight-item">
                    <span class="dot"></span>
                    <p><strong>{{ $limitedCollaborations }}</strong> collaborations are limited drops.</p>
                </div>
            </div>
        </div>
    </div>

</div>

<style>
.reports-page {
    display: grid;
    gap: 24px;
}

.report-hero {
    background: linear-gradient(135deg, #111827, #1f2937);
    color: #fff;
    border-radius: 22px;
    padding: 28px;
    overflow: hidden;
    position: relative;
}

.report-hero::after {
    content: "";
    position: absolute;
    width: 220px;
    height: 220px;
    right: -70px;
    top: -70px;
    background: rgba(165,124,76,0.25);
    border-radius: 50%;
}

.report-hero span {
    color: #d2a15f;
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 2px;
    font-weight: 800;
}

.report-hero h2 {
    margin-top: 10px;
    font-size: 1.8rem;
}

.report-hero p {
    color: #cbd5e1;
    margin-top: 8px;
    max-width: 620px;
    line-height: 1.6;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
}

.stat-card {
    background: #fff;
    border: 1px solid #eceff3;
    border-radius: 18px;
    padding: 22px;
    display: flex;
    align-items: center;
    gap: 16px;
    box-shadow: 0 8px 24px rgba(15,17,23,0.06);
    transition: 0.2s ease;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 14px 30px rgba(15,17,23,0.1);
}

.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 16px;
    background: #f5efe7;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
}

.stat-card p {
    color: #6b7280;
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    font-weight: 800;
    margin-bottom: 8px;
}

.stat-card h3 {
    color: #111827;
    font-size: 2rem;
    line-height: 1;
}

.reports-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 22px;
}

.panel {
    background: #fff;
    border: 1px solid #eceff3;
    border-radius: 18px;
    padding: 24px;
    box-shadow: 0 8px 24px rgba(15,17,23,0.06);
}

.panel-header {
    margin-bottom: 22px;
}

.panel-header h3 {
    font-size: 1.1rem;
    color: #111827;
    margin-bottom: 5px;
}

.panel-header p {
    color: #6b7280;
    font-size: 0.86rem;
}

.category-list {
    display: grid;
    gap: 18px;
}

.category-item {
    display: grid;
    grid-template-columns: 160px 1fr 48px;
    align-items: center;
    gap: 14px;
}

.category-info strong {
    display: block;
    color: #111827;
    font-size: 0.92rem;
}

.category-info span {
    color: #6b7280;
    font-size: 0.78rem;
}

.progress-wrap {
    width: 100%;
    height: 10px;
    background: #f3f4f6;
    border-radius: 999px;
    overflow: hidden;
}

.progress-bar {
    height: 100%;
    background: linear-gradient(90deg, #a57c4c, #d2a15f);
    border-radius: 999px;
}

.percent {
    color: #374151;
    font-size: 0.82rem;
    font-weight: 800;
    text-align: right;
}

.insight-list {
    display: grid;
    gap: 14px;
}

.insight-item {
    display: flex;
    gap: 12px;
    align-items: flex-start;
    background: #f9fafb;
    border: 1px solid #eceff3;
    padding: 14px;
    border-radius: 14px;
}

.insight-item p {
    color: #374151;
    line-height: 1.5;
    font-size: 0.9rem;
}

.insight-item strong {
    color: #a57c4c;
}

.dot {
    width: 10px;
    height: 10px;
    background: #a57c4c;
    border-radius: 50%;
    margin-top: 6px;
    flex-shrink: 0;
}

.empty {
    padding: 50px;
    text-align: center;
    color: #9ca3af;
    border: 1px dashed #d1d5db;
    border-radius: 16px;
}

@media(max-width: 1100px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .reports-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 650px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }

    .category-item {
        grid-template-columns: 1fr;
        gap: 8px;
    }

    .percent {
        text-align: left;
    }

    .report-hero {
        padding: 24px;
    }
}
</style>

@endsection