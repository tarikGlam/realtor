@extends('admin.layouts.master')
@section('title', 'Dashboard')

@section('content')

{{-- ── Page Header ─────────────────────────────────────── --}}
<div class="db-header">
    <div class="db-header-left">
        <div class="db-greeting" id="dbGreeting"></div>
        <h1 class="db-title">{{ __('Dashboard Overview') }}</h1>
        <p class="db-subtitle">
            <i class="fas fa-calendar-day"></i>
            <span id="dbDate"></span>
        </p>
    </div>
    <div class="db-header-right">
        <div class="db-live-clock" id="dbClock"></div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════
     ROW 1 — Primary Stats
═══════════════════════════════════════════════════════ --}}
<div class="db-stats-grid">

    {{-- Total Projects --}}
    <div class="db-stat-card db-blue" style="animation-delay:.05s">
        <div class="db-stat-icon-bg"><i class="fas fa-building"></i></div>
        <div class="db-stat-label">{{ __('Total Projects') }}</div>
        <div class="db-stat-value" data-target="{{ $totalProjects }}">0</div>
        <div class="db-stat-footer">
            <span class="db-pill db-pill-blue">
                <i class="fas fa-star"></i> {{ $featuredProjects }} {{ __('featured') }}
            </span>
        </div>
    </div>

    {{-- Ongoing --}}
    <div class="db-stat-card db-amber" style="animation-delay:.10s">
        <div class="db-stat-icon-bg"><i class="fas fa-hammer"></i></div>
        <div class="db-stat-label">{{ __('Ongoing') }}</div>
        <div class="db-stat-value" data-target="{{ $ongoingProjects }}">0</div>
        <div class="db-stat-footer">
            <span class="db-pill db-pill-amber">
                <i class="fas fa-clock"></i> {{ __('In progress') }}
            </span>
        </div>
    </div>

    {{-- Upcoming --}}
    <div class="db-stat-card db-violet" style="animation-delay:.15s">
        <div class="db-stat-icon-bg"><i class="fas fa-hourglass-start"></i></div>
        <div class="db-stat-label">{{ __('Upcoming') }}</div>
        <div class="db-stat-value" data-target="{{ $upcomingProjects }}">0</div>
        <div class="db-stat-footer">
            <span class="db-pill db-pill-violet">
                <i class="fas fa-calendar-plus"></i> {{ __('Planned') }}
            </span>
        </div>
    </div>

    {{-- Delivered --}}
    <div class="db-stat-card db-green" style="animation-delay:.20s">
        <div class="db-stat-icon-bg"><i class="fas fa-circle-check"></i></div>
        <div class="db-stat-label">{{ __('Delivered') }}</div>
        <div class="db-stat-value" data-target="{{ $deliveredProjects }}">0</div>
        <div class="db-stat-footer">
            <span class="db-pill db-pill-green">
                <i class="fas fa-check-double"></i> {{ __('Completed') }}
            </span>
        </div>
    </div>

</div>

{{-- ═══════════════════════════════════════════════════════
     ROW 2 — Secondary Stats
═══════════════════════════════════════════════════════ --}}
<div class="db-secondary-grid">

    {{-- Sliders --}}
    <div class="db-mini-card" style="animation-delay:.25s">
        <div class="db-mini-icon" style="background:#eff6ff;color:#3b82f6">
            <i class="fas fa-images"></i>
        </div>
        <div class="db-mini-body">
            <div class="db-mini-val" data-target="{{ $totalSliders }}">0</div>
            <div class="db-mini-label">{{ __('Sliders') }}</div>
        </div>
        <div class="db-mini-badge" style="background:rgba(16,185,129,.12);color:#059669">
            {{ $activeSliders }} {{ __('active') }}
        </div>
    </div>

    {{-- Stories --}}
    <div class="db-mini-card" style="animation-delay:.30s">
        <div class="db-mini-icon" style="background:#fdf4ff;color:#a855f7">
            <i class="fas fa-book-open"></i>
        </div>
        <div class="db-mini-body">
            <div class="db-mini-val" data-target="{{ $totalStories }}">0</div>
            <div class="db-mini-label">{{ __('Stories') }}</div>
        </div>
        <div class="db-mini-badge" style="background:rgba(168,85,247,.1);color:#7e22ce">
            Total posts
        </div>
    </div>

    {{-- Press & Media --}}
    <div class="db-mini-card" style="animation-delay:.35s">
        <div class="db-mini-icon" style="background:#fff7ed;color:#f97316">
            <i class="fas fa-newspaper"></i>
        </div>
        <div class="db-mini-body">
            <div class="db-mini-val" data-target="{{ $totalPress }}">0</div>
            <div class="db-mini-label">Press & Media</div>
        </div>
        <div class="db-mini-badge" style="background:rgba(249,115,22,.1);color:#c2410c">
            Published
        </div>
    </div>

    {{-- Gallery --}}
    <div class="db-mini-card" style="animation-delay:.40s">
        <div class="db-mini-icon" style="background:#f0fdf4;color:#10b981">
            <i class="fas fa-photo-film"></i>
        </div>
        <div class="db-mini-body">
            <div class="db-mini-val" data-target="{{ $totalGallery }}">0</div>
            <div class="db-mini-label">Gallery Images</div>
        </div>
        <div class="db-mini-badge" style="background:rgba(16,185,129,.12);color:#059669">
            {{ $activeGallery }} visible
        </div>
    </div>

    {{-- Amenities --}}
    <div class="db-mini-card" style="animation-delay:.45s">
        <div class="db-mini-icon" style="background:#fef2f2;color:#ef4444">
            <i class="fas fa-star"></i>
        </div>
        <div class="db-mini-body">
            <div class="db-mini-val" data-target="{{ $totalAmenities }}">0</div>
            <div class="db-mini-label">Amenities</div>
        </div>
        <div class="db-mini-badge" style="background:rgba(239,68,68,.1);color:#b91c1c">
            Features
        </div>
    </div>

</div>

{{-- ═══════════════════════════════════════════════════════
     ROW 3 — Charts + Calendar
═══════════════════════════════════════════════════════ --}}
<div class="db-row3">

    {{-- Monthly Projects Bar Chart --}}
    <div class="db-card" style="animation-delay:.5s">
        <div class="db-card-header">
            <div>
                <div class="db-card-title">
                    <i class="fas fa-chart-column" style="color:#3b82f6"></i>
                    New Projects — Last 6 Months
                </div>
                <div class="db-card-sub">Monthly project additions</div>
            </div>
        </div>
        <canvas id="barChart" height="120"></canvas>
    </div>

    {{-- Project Type Donut --}}
    <div class="db-card" style="animation-delay:.55s">
        <div class="db-card-header">
            <div>
                <div class="db-card-title">
                    <i class="fas fa-chart-pie" style="color:#10b981"></i>
                    Project Types
                </div>
                <div class="db-card-sub">Commercial · Residential · Mixed</div>
            </div>
        </div>
        <div class="db-donut-wrap">
            <canvas id="donutChart"></canvas>
            <div class="db-donut-center">
                <span class="db-donut-big">{{ $totalProjects }}</span>
                <span class="db-donut-sm">Total</span>
            </div>
        </div>
        <div class="db-donut-legend">
            <div class="db-leg"><span class="db-leg-dot" style="background:#3b82f6"></span>Commercial <b>{{ $commercialCount }}</b></div>
            <div class="db-leg"><span class="db-leg-dot" style="background:#10b981"></span>Residential <b>{{ $residentialCount }}</b></div>
            <div class="db-leg"><span class="db-leg-dot" style="background:#f59e0b"></span>Mixed <b>{{ $mixedCount }}</b></div>
        </div>
    </div>

    {{-- Project Status Donut --}}
    <div class="db-card" style="animation-delay:.60s">
        <div class="db-card-header">
            <div>
                <div class="db-card-title">
                    <i class="fas fa-circle-half-stroke" style="color:#f59e0b"></i>
                    Project Status
                </div>
                <div class="db-card-sub">Ongoing · Upcoming · Delivered</div>
            </div>
        </div>
        <div class="db-donut-wrap">
            <canvas id="statusDonut"></canvas>
            <div class="db-donut-center">
                <span class="db-donut-big">{{ $totalProjects }}</span>
                <span class="db-donut-sm">Projects</span>
            </div>
        </div>
        <div class="db-donut-legend">
            <div class="db-leg"><span class="db-leg-dot" style="background:#f59e0b"></span>Ongoing <b>{{ $ongoingProjects }}</b></div>
            <div class="db-leg"><span class="db-leg-dot" style="background:#8b5cf6"></span>Upcoming <b>{{ $upcomingProjects }}</b></div>
            <div class="db-leg"><span class="db-leg-dot" style="background:#10b981"></span>Delivered <b>{{ $deliveredProjects }}</b></div>
        </div>
    </div>

    {{-- Calendar --}}
    <div class="db-card db-calendar-card" style="animation-delay:.65s">
        <div class="db-card-header">
            <div>
                <div class="db-card-title">
                    <i class="fas fa-calendar-days" style="color:#8b5cf6"></i>
                    Calendar
                </div>
                <div class="db-card-sub" id="calLabel"></div>
            </div>
            <div class="db-cal-nav">
                <button class="db-cal-btn" id="calPrev"><i class="fas fa-chevron-left"></i></button>
                <button class="db-cal-btn" id="calToday">Today</button>
                <button class="db-cal-btn" id="calNext"><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
        <div class="db-cal-grid" id="dbCal"></div>
    </div>

</div>

{{-- ═══════════════════════════════════════════════════════
     ROW 4 — Recent Projects Table
═══════════════════════════════════════════════════════ --}}
<div class="db-card db-table-card" style="animation-delay:.7s">
    <div class="db-card-header">
        <div>
            <div class="db-card-title">
                <i class="fas fa-list-check" style="color:#3b82f6"></i>
                Recent Projects
            </div>
            <div class="db-card-sub">Last 5 added projects</div>
        </div>
        <div class="db-search-wrap">
            <i class="fas fa-magnifying-glass"></i>
            <input type="text" id="projSearch" placeholder="Search..." class="db-search-input">
        </div>
    </div>
    <div class="db-tbl-wrap">
        <table class="db-tbl" id="projTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Location</th>
                    <th>{{ __('Status') }}</th>
                    <th>Featured</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentProjects as $i => $project)
                <tr>
                    <td class="db-tbl-num">{{ $i + 1 }}</td>
                    <td>
                        <div class="db-tbl-title-wrap">
                            @if($project->featured_image && file_exists(public_path($project->featured_image)))
                                <img src="{{ asset($project->featured_image) }}" class="db-tbl-thumb" alt="">
                            @else
                                <div class="db-tbl-thumb db-tbl-thumb-placeholder">
                                    <i class="fas fa-building"></i>
                                </div>
                            @endif
                            <span class="db-tbl-name">{{ $project->title }}</span>
                        </div>
                    </td>
                    <td>
                        <span class="db-type-pill db-type-{{ strtolower($project->type ?? 'mixed') }}">
                            {{ ucfirst($project->type ?? '—') }}
                        </span>
                    </td>
                    <td>
                        @if($project->location)
                            <span class="db-loc">
                                <i class="fas fa-location-dot"></i> {{ $project->location }}
                            </span>
                        @else
                            <span style="color:#d1d5db">—</span>
                        @endif
                    </td>
                    <td>
                        @php
                            $sCls = match(strtolower($project->status ?? '')) {
                                'ongoing'   => 'db-st-amber',
                                'upcoming'  => 'db-st-violet',
                                'delivered' => 'db-st-green',
                                default     => 'db-st-gray',
                            };
                        @endphp
                        <span class="db-status-badge {{ $sCls }}">
                            {{ ucfirst($project->status ?? '—') }}
                        </span>
                    </td>
                    <td>
                        @if($project->is_featured)
                            <span class="db-feat-yes"><i class="fas fa-star"></i> Yes</span>
                        @else
                            <span class="db-feat-no">No</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('projects.edit', $project->id) }}"
                           class="db-act-btn db-act-edit" title="Edit">
                            <i class="fas fa-pen-to-square"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="db-tbl-empty">
                        <i class="fas fa-inbox"></i> No projects yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="db-tbl-footer">
        <span class="db-tbl-info" id="projInfo">
            {{ __('Showing') }} {{ $recentProjects->count() }} {{ __('of') }} {{ $totalProjects }} {{ __('projects') }}
        </span>
        <a href="{{ route('projects.index') }}" class="db-view-all">
            View All <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════
     ROW 5 — Recent Stories
═══════════════════════════════════════════════════════ --}}
<div class="db-card" style="animation-delay:.75s;margin-top:1.25rem;">
    <div class="db-card-header">
        <div>
            <div class="db-card-title">
                <i class="fas fa-book-open" style="color:#a855f7"></i> Recent Stories
            </div>
            <div class="db-card-sub">Latest {{ __('published') }} stories</div>
        </div>
        <a href="{{ route('stories.index') }}" class="db-view-all">
            View All <i class="fas fa-arrow-right"></i>
        </a>
    </div>
    <div class="db-stories-grid">
        @forelse($recentStories as $story)
        <div class="db-story-item">
            @if($story->image && file_exists(public_path($story->image)))
                <img src="{{ asset($story->image) }}" alt="{{ $story->title }}" class="db-story-img">
            @else
                <div class="db-story-img db-story-placeholder">
                    <i class="fas fa-book-open"></i>
                </div>
            @endif
            <div class="db-story-body">
                @if($story->category)
                    <span class="db-story-cat">{{ $story->category->name }}</span>
                @endif
                <div class="db-story-title">{{ Str::limit($story->title, 45) }}</div>
                <div class="db-story-date">
                    <i class="fas fa-clock"></i>
                    {{ $story->created_at->diffForHumans() }}
                </div>
            </div>
        </div>
        @empty
        <div class="db-empty-stories">
            <i class="fas fa-inbox"></i> No stories yet.
        </div>
        @endforelse
    </div>
</div>


{{-- ============================================================
     STYLES
============================================================ --}}
<style>
/* ── Root Variables ─────────────────────────────────── */
:root {
    --db-r: 14px;
    --db-sh: 0 2px 14px rgba(0,0,0,.06);
    --db-sh2: 0 10px 35px rgba(0,0,0,.10);
    --db-surf: var(--surface, #fff);
    --db-border: var(--border, #e5e7eb);
    --db-text: var(--text-primary, #111827);
    --db-muted: var(--text-secondary, #6b7280);
    --db-bg: var(--bg, #f3f4f6);
}

/* ── Fade-in animation ──────────────────────────────── */
@keyframes dbFadeUp {
    from { opacity:0; transform:translateY(18px); }
    to   { opacity:1; transform:translateY(0);    }
}
.db-stat-card, .db-mini-card, .db-card {
    animation: dbFadeUp .45s ease both;
}

/* ── Page Header ────────────────────────────────────── */
.db-header {
    display: flex; justify-content: space-between;
    align-items: flex-end; margin-bottom: 1.75rem;
    flex-wrap: wrap; gap: 1rem;
}
.db-greeting {
    font-size: 0.78rem; font-weight: 800;
    text-transform: uppercase; letter-spacing: 1.5px;
    color: #3b82f6; margin-bottom: 0.2rem;
}
.db-title  { font-size: 1.65rem; font-weight: 900; color: var(--db-text); margin: 0 0 0.2rem; }
.db-subtitle {
    font-size: 0.83rem; color: var(--db-muted);
    display: flex; align-items: center; gap: 0.4rem; margin: 0;
}
.db-live-clock {
    font-size: 1.4rem; font-weight: 800; color: var(--db-text);
    letter-spacing: 1px; padding: 0.5rem 1.1rem;
    background: var(--db-surf); border: 2px solid var(--db-border);
    border-radius: 12px; box-shadow: var(--db-sh);
    font-variant-numeric: tabular-nums;
}

/* ── Primary Stats Grid ─────────────────────────────── */
.db-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1.1rem; margin-bottom: 1.1rem;
}
.db-stat-card {
    position: relative; overflow: hidden;
    border-radius: var(--db-r); padding: 1.5rem 1.5rem 1.2rem;
    border: 1px solid transparent;
    transition: transform .25s, box-shadow .25s;
    cursor: default;
}
.db-stat-card:hover { transform: translateY(-5px); box-shadow: var(--db-sh2); }

.db-blue   { background: linear-gradient(145deg,#eff6ff,#dbeafe); border-color:#bfdbfe; }
.db-amber  { background: linear-gradient(145deg,#fffbeb,#fef3c7); border-color:#fde68a; }
.db-violet { background: linear-gradient(145deg,#faf5ff,#ede9fe); border-color:#ddd6fe; }
.db-green  { background: linear-gradient(145deg,#ecfdf5,#d1fae5); border-color:#a7f3d0; }

.db-stat-icon-bg {
    position: absolute; top: 1.1rem; right: 1.2rem;
    font-size: 2.2rem; opacity: .12;
}
.db-blue  .db-stat-icon-bg { color: #1d4ed8; }
.db-amber .db-stat-icon-bg { color: #92400e; }
.db-violet .db-stat-icon-bg { color: #5b21b6; }
.db-green .db-stat-icon-bg { color: #065f46; }

.db-stat-label {
    font-size: 0.72rem; font-weight: 800; text-transform: uppercase;
    letter-spacing: 1px; color: var(--db-muted); margin-bottom: 0.45rem;
}
.db-stat-value {
    font-size: 2.5rem; font-weight: 900; line-height: 1; margin-bottom: 0.75rem;
}
.db-blue  .db-stat-value { color: #1d4ed8; }
.db-amber .db-stat-value { color: #92400e; }
.db-violet .db-stat-value { color: #5b21b6; }
.db-green .db-stat-value { color: #065f46; }

.db-pill {
    display: inline-flex; align-items: center; gap: 0.3rem;
    padding: 0.25rem 0.7rem; border-radius: 20px;
    font-size: 0.72rem; font-weight: 700;
}
.db-pill-blue   { background: rgba(59,130,246,.14); color: #1d4ed8; }
.db-pill-amber  { background: rgba(245,158,11,.15); color: #92400e; }
.db-pill-violet { background: rgba(139,92,246,.14); color: #5b21b6; }
.db-pill-green  { background: rgba(16,185,129,.15); color: #065f46; }

/* ── Secondary Mini Cards ───────────────────────────── */
.db-secondary-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 1.1rem; margin-bottom: 1.25rem;
}
.db-mini-card {
    background: var(--db-surf); border: 1px solid var(--db-border);
    border-radius: var(--db-r); padding: 1.1rem 1.2rem;
    display: flex; align-items: center; gap: 0.9rem;
    box-shadow: var(--db-sh);
    transition: transform .25s, box-shadow .25s;
}
.db-mini-card:hover { transform: translateY(-4px); box-shadow: var(--db-sh2); }
.db-mini-icon {
    width: 44px; height: 44px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.15rem; flex-shrink: 0;
}
.db-mini-body { flex: 1; min-width: 0; }
.db-mini-val {
    font-size: 1.55rem; font-weight: 900;
    color: var(--db-text); line-height: 1;
}
.db-mini-label {
    font-size: 0.72rem; font-weight: 700;
    color: var(--db-muted); text-transform: uppercase;
    letter-spacing: 0.7px; margin-top: 0.15rem;
}
.db-mini-badge {
    font-size: 0.7rem; font-weight: 700;
    padding: 0.2rem 0.55rem; border-radius: 20px;
    white-space: nowrap; flex-shrink: 0;
}

/* ── Row 3: Charts + Calendar ───────────────────────── */
.db-row3 {
    display: grid;
    grid-template-columns: 1.6fr 1fr 1fr 1fr;
    gap: 1.1rem; margin-bottom: 1.25rem;
    align-items: start;
}

/* ── Card Base ──────────────────────────────────────── */
.db-card {
    background: var(--db-surf);
    border: 1px solid var(--db-border);
    border-radius: var(--db-r);
    box-shadow: var(--db-sh);
    padding: 1.4rem;
    transition: box-shadow .25s;
}
.db-card:hover { box-shadow: var(--db-sh2); }
.db-card-header {
    display: flex; justify-content: space-between;
    align-items: flex-start; margin-bottom: 1.1rem;
    gap: 0.75rem; flex-wrap: wrap;
}
.db-card-title {
    font-size: 0.92rem; font-weight: 800; color: var(--db-text);
    display: flex; align-items: center; gap: 0.5rem;
}
.db-card-sub { font-size: 0.76rem; color: var(--db-muted); margin-top: 0.15rem; }

/* ── Donut ──────────────────────────────────────────── */
.db-donut-wrap {
    position: relative;
    display: flex; justify-content: center;
    margin-bottom: 0.85rem;
}
.db-donut-center {
    position: absolute; top: 50%; left: 50%;
    transform: translate(-50%, -50%);
    text-align: center; pointer-events: none;
}
.db-donut-big { display: block; font-size: 1.45rem; font-weight: 900; color: var(--db-text); line-height: 1; }
.db-donut-sm  { font-size: 0.65rem; color: var(--db-muted); font-weight: 700; text-transform: uppercase; }
.db-donut-legend { display: flex; flex-direction: column; gap: 0.5rem; margin-top: 0.3rem; }
.db-leg {
    display: flex; align-items: center; gap: 0.5rem;
    font-size: 0.8rem; color: var(--db-muted);
}
.db-leg b { margin-left: auto; color: var(--db-text); font-weight: 800; }
.db-leg-dot { width: 9px; height: 9px; border-radius: 50%; flex-shrink: 0; }

/* ── Calendar ───────────────────────────────────────── */
.db-calendar-card { }
.db-cal-nav { display: flex; gap: 0.3rem; align-items: center; }
.db-cal-btn {
    padding: 0.28rem 0.6rem; border: 1.5px solid var(--db-border);
    border-radius: 7px; background: transparent;
    font-size: 0.72rem; cursor: pointer; color: var(--db-muted);
    font-weight: 700; transition: all .18s;
}
.db-cal-btn:hover { background: #3b82f6; color: #fff; border-color: #3b82f6; }
.db-cal-grid {
    display: grid; grid-template-columns: repeat(7, 1fr); gap: 3px;
}
.db-cal-dow {
    text-align: center; font-size: 0.65rem; font-weight: 800;
    color: var(--db-muted); text-transform: uppercase; padding: 0.25rem 0;
}
.db-cal-day {
    aspect-ratio: 1; display: flex; align-items: center; justify-content: center;
    font-size: 0.75rem; font-weight: 600; border-radius: 7px;
    cursor: pointer; color: var(--db-text); transition: all .15s; position: relative;
}
.db-cal-day:hover    { background: #dbeafe; color: #1d4ed8; }
.db-cal-day.db-other { color: #d1d5db; }
.db-cal-day.db-today {
    background: linear-gradient(135deg,#3b82f6,#2563eb);
    color: #fff; font-weight: 900;
    box-shadow: 0 3px 10px rgba(59,130,246,.4);
}

/* ── Table ──────────────────────────────────────────── */
.db-tbl-wrap { overflow-x: auto; }
.db-tbl {
    width: 100%; border-collapse: separate;
    border-spacing: 0; font-size: 0.875rem;
}
.db-tbl thead tr th {
    padding: 0.7rem 1rem; text-align: left;
    font-size: 0.7rem; font-weight: 800; text-transform: uppercase;
    letter-spacing: 0.8px; color: var(--db-muted);
    border-bottom: 2px solid var(--db-border); white-space: nowrap;
}
.db-tbl tbody tr td {
    padding: 0.85rem 1rem; color: var(--db-text);
    border-bottom: 1px solid var(--db-border);
    vertical-align: middle;
}
.db-tbl tbody tr:last-child td { border-bottom: none; }
.db-tbl tbody tr { transition: background .15s; }
.db-tbl tbody tr:hover td { background: #f0f7ff; }

.db-tbl-num { font-weight: 700; color: var(--db-muted); width: 40px; }
.db-tbl-title-wrap { display: flex; align-items: center; gap: 0.7rem; }
.db-tbl-thumb {
    width: 42px; height: 36px; border-radius: 7px;
    object-fit: cover; border: 1px solid var(--db-border);
    flex-shrink: 0;
}
.db-tbl-thumb-placeholder {
    background: #f1f5f9; display: flex;
    align-items: center; justify-content: center;
    color: #94a3b8; font-size: 0.95rem;
}
.db-tbl-name { font-weight: 700; color: var(--db-text); }

/* Type pill */
.db-type-pill {
    display: inline-block; padding: 0.22rem 0.65rem;
    border-radius: 20px; font-size: 0.72rem; font-weight: 700;
    text-transform: capitalize;
}
.db-type-commercial { background: #eff6ff; color: #1d4ed8; }
.db-type-residential { background: #f0fdf4; color: #065f46; }
.db-type-mixed       { background: #fffbeb; color: #92400e; }

/* Status badge */
.db-status-badge {
    display: inline-flex; align-items: center; gap: 0.3rem;
    padding: 0.25rem 0.7rem; border-radius: 20px;
    font-size: 0.72rem; font-weight: 800;
}
.db-status-badge::before {
    content: ''; width: 6px; height: 6px;
    border-radius: 50%; display: inline-block;
}
.db-st-amber  { background: rgba(245,158,11,.12); color: #92400e; }
.db-st-amber::before  { background: #f59e0b; }
.db-st-violet { background: rgba(139,92,246,.12); color: #5b21b6; }
.db-st-violet::before { background: #8b5cf6; }
.db-st-green  { background: rgba(16,185,129,.12); color: #065f46; }
.db-st-green::before  { background: #10b981; }
.db-st-gray   { background: rgba(107,114,128,.1); color: #374151; }
.db-st-gray::before   { background: #9ca3af; }

.db-loc { font-size: 0.82rem; color: var(--db-muted); }
.db-loc i { color: #94a3b8; margin-right: 0.2rem; font-size: 0.72rem; }
.db-feat-yes { font-size: 0.78rem; font-weight: 700; color: #d97706; }
.db-feat-yes i { color: #f59e0b; }
.db-feat-no  { font-size: 0.78rem; color: #d1d5db; font-weight: 600; }

.db-act-btn {
    display: inline-flex; align-items: center; justify-content: center;
    width: 30px; height: 30px; border-radius: 7px;
    font-size: 0.82rem; text-decoration: none; transition: all .18s;
}
.db-act-edit { background: #eff6ff; color: #1d4ed8; }
.db-act-edit:hover { background: #dbeafe; transform: scale(1.1); color: #1d4ed8; }

.db-tbl-empty {
    text-align: center; padding: 3rem; color: var(--db-muted);
    font-size: 0.9rem;
}
.db-tbl-empty i { margin-right: 0.5rem; }

.db-tbl-footer {
    display: flex; align-items: center; justify-content: space-between;
    padding: 0.85rem 1.4rem; border-top: 1px solid var(--db-border);
    flex-wrap: wrap; gap: 0.5rem;
}
.db-tbl-info { font-size: 0.78rem; color: var(--db-muted); }
.db-view-all {
    font-size: 0.8rem; font-weight: 700; color: #3b82f6;
    text-decoration: none; display: flex; align-items: center; gap: 0.35rem;
    transition: gap .2s;
}
.db-view-all:hover { gap: 0.6rem; color: #1d4ed8; text-decoration: none; }

/* ── Search ─────────────────────────────────────────── */
.db-search-wrap { position: relative; display: flex; align-items: center; }
.db-search-wrap i { position: absolute; left: 0.75rem; color: var(--db-muted); font-size: 0.82rem; }
.db-search-input {
    padding: 0.48rem 0.9rem 0.48rem 2.1rem;
    border: 2px solid var(--db-border); border-radius: 9px;
    font-size: 0.83rem; background: var(--db-bg);
    color: var(--db-text); outline: none; width: 180px;
    transition: border-color .2s, width .3s;
}
.db-search-input:focus { border-color: #3b82f6; width: 220px; background: #fff; }

/* ── Recent Stories ─────────────────────────────────── */
.db-stories-grid {
    display: grid; grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
}
.db-story-item {
    border: 1px solid var(--db-border); border-radius: 10px;
    overflow: hidden; transition: transform .25s, box-shadow .25s;
}
.db-story-item:hover { transform: translateY(-4px); box-shadow: var(--db-sh2); }
.db-story-img {
    width: 100%; height: 130px; object-fit: cover; display: block;
}
.db-story-placeholder {
    height: 130px; background: #f1f5f9;
    display: flex; align-items: center; justify-content: center;
    color: #94a3b8; font-size: 2rem;
}
.db-story-body { padding: 0.85rem; }
.db-story-cat {
    display: inline-block; font-size: 0.68rem; font-weight: 800;
    text-transform: uppercase; letter-spacing: 0.7px;
    background: rgba(168,85,247,.12); color: #7e22ce;
    padding: 0.18rem 0.55rem; border-radius: 20px; margin-bottom: 0.4rem;
}
.db-story-title {
    font-size: 0.85rem; font-weight: 700; color: var(--db-text);
    line-height: 1.4; margin-bottom: 0.4rem;
}
.db-story-date { font-size: 0.72rem; color: var(--db-muted); }
.db-story-date i { margin-right: 0.25rem; }
.db-empty-stories { grid-column: 1/-1; text-align: center; padding: 2rem; color: var(--db-muted); }

/* ── Responsive ─────────────────────────────────────── */
@media (max-width: 1280px) {
    .db-row3 { grid-template-columns: 1fr 1fr; }
    .db-secondary-grid { grid-template-columns: repeat(3, 1fr); }
}
@media (max-width: 1024px) {
    .db-stats-grid { grid-template-columns: repeat(2, 1fr); }
    .db-stories-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 768px) {
    .db-stats-grid, .db-secondary-grid { grid-template-columns: 1fr 1fr; }
    .db-row3 { grid-template-columns: 1fr; }
    .db-stories-grid { grid-template-columns: 1fr 1fr; }
    .db-header { flex-direction: column; align-items: flex-start; }
}
@media (max-width: 480px) {
    .db-stats-grid, .db-secondary-grid { grid-template-columns: 1fr; }
    .db-stories-grid { grid-template-columns: 1fr; }
}
</style>


{{-- ============================================================
     SCRIPTS
============================================================ --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<script>
/* ── Greeting + Date + Clock ─────────────────────────── */
(function tick() {
    const now = new Date();
    const h = now.getHours();
    document.getElementById('dbGreeting').textContent =
        h < 12 ? 'Good Morning ☀️' : h < 17 ? 'Good Afternoon 🌤' : 'Good Evening 🌙';

    const DAYS = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
    const MONTHS = ['January','February','March','April','May','June','July','August','September','October','November','December'];
    document.getElementById('dbDate').textContent =
        DAYS[now.getDay()] + ', ' + now.getDate() + ' ' + MONTHS[now.getMonth()] + ' ' + now.getFullYear();

    const pad = n => String(n).padStart(2,'0');
    document.getElementById('dbClock').textContent =
        pad(now.getHours()) + ':' + pad(now.getMinutes()) + ':' + pad(now.getSeconds());

    setTimeout(tick, 1000);
})();

/* ── Animated counter ────────────────────────────────── */
document.querySelectorAll('[data-target]').forEach(el => {
    const target = parseInt(el.dataset.target) || 0;
    if (target === 0) { el.textContent = '0'; return; }
    let val = 0;
    const step = Math.max(1, Math.ceil(target / 55));
    const t = setInterval(() => {
        val += step;
        if (val >= target) { el.textContent = target.toLocaleString(); clearInterval(t); }
        else el.textContent = val.toLocaleString();
    }, 20);
});

/* ── Bar Chart (monthly projects) ────────────────────── */
@php
    $barLabels = $monthlyProjects->pluck('month')->toJson();
    $barData   = $monthlyProjects->pluck('count')->toJson();
@endphp
new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: {!! $barLabels !!},
        datasets: [{
            label: 'New Projects',
            data: {!! $barData !!},
            backgroundColor: ctx => {
                const g = ctx.chart.ctx.createLinearGradient(0,0,0,180);
                g.addColorStop(0,'#3b82f6');
                g.addColorStop(1,'#93c5fd55');
                return g;
            },
            borderRadius: 7,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: c => ' ' + c.parsed.y + ' projects' } }
        },
        scales: {
            x: { grid: { display: false }, ticks: { color: '#9ca3af', font: { size: 11 } } },
            y: { grid: { color: '#f0f0f0' }, ticks: { color: '#9ca3af', font: { size: 11 }, precision: 0 } }
        }
    }
});

/* ── Type Donut ──────────────────────────────────────── */
new Chart(document.getElementById('donutChart'), {
    type: 'doughnut',
    data: {
        labels: ['Commercial', 'Residential', 'Mixed'],
        datasets: [{
            data: [{{ $commercialCount }}, {{ $residentialCount }}, {{ $mixedCount }}],
            backgroundColor: ['#3b82f6','#10b981','#f59e0b'],
            hoverBackgroundColor: ['#2563eb','#059669','#d97706'],
            borderWidth: 3, borderColor: '#fff', hoverOffset: 6
        }]
    },
    options: {
        cutout: '68%',
        plugins: { legend: { display: false } }
    }
});

/* ── Status Donut ────────────────────────────────────── */
new Chart(document.getElementById('statusDonut'), {
    type: 'doughnut',
    data: {
        labels: ['Ongoing', 'Upcoming', 'Delivered'],
        datasets: [{
            data: [{{ $ongoingProjects }}, {{ $upcomingProjects }}, {{ $deliveredProjects }}],
            backgroundColor: ['#f59e0b','#8b5cf6','#10b981'],
            hoverBackgroundColor: ['#d97706','#7c3aed','#059669'],
            borderWidth: 3, borderColor: '#fff', hoverOffset: 6
        }]
    },
    options: {
        cutout: '68%',
        plugins: { legend: { display: false } }
    }
});

/* ── Calendar ────────────────────────────────────────── */
const DAYS_S   = ['Su','Mo','Tu','We','Th','Fr','Sa'];
const MONTHS_C = ['January','February','March','April','May','June',
                  'July','August','September','October','November','December'];
let calDate = new Date();

function buildCal() {
    const y = calDate.getFullYear(), m = calDate.getMonth();
    const today = new Date();
    document.getElementById('calLabel').textContent = MONTHS_C[m] + ' ' + y;

    const firstDay   = new Date(y, m, 1).getDay();
    const daysInMonth = new Date(y, m+1, 0).getDate();
    const prevDays    = new Date(y, m, 0).getDate();

    let html = DAYS_S.map(d => `<div class="db-cal-dow">${d}</div>`).join('');

    for (let i = 0; i < firstDay; i++)
        html += `<div class="db-cal-day db-other">${prevDays - firstDay + 1 + i}</div>`;

    for (let d = 1; d <= daysInMonth; d++) {
        const isToday = d === today.getDate() && m === today.getMonth() && y === today.getFullYear();
        html += `<div class="db-cal-day${isToday?' db-today':''}">${d}</div>`;
    }

    const trailing = (firstDay + daysInMonth) % 7;
    if (trailing) for (let i = 1; i <= 7 - trailing; i++)
        html += `<div class="db-cal-day db-other">${i}</div>`;

    document.getElementById('dbCal').innerHTML = html;
}
buildCal();
document.getElementById('calPrev').onclick  = () => { calDate.setMonth(calDate.getMonth()-1); buildCal(); };
document.getElementById('calNext').onclick  = () => { calDate.setMonth(calDate.getMonth()+1); buildCal(); };
document.getElementById('calToday').onclick = () => { calDate = new Date(); buildCal(); };

/* ── Table Search ────────────────────────────────────── */
document.getElementById('projSearch').addEventListener('input', function () {
    const q = this.value.toLowerCase();
    let v = 0;
    document.querySelectorAll('#projTable tbody tr').forEach(row => {
        const m = row.textContent.toLowerCase().includes(q);
        row.style.display = m ? '' : 'none';
        if (m) v++;
    });
    document.getElementById('projInfo').textContent = `{{ __('Showing') }} ${v} {{ __('of') }} {{ $totalProjects }} {{ __('projects') }}`;
});
</script>
@endpush

@endsection
