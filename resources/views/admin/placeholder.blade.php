@extends('layouts.admin')

@section('page-title', $title)

@section('content')
    <section class="admin-page-heading" aria-labelledby="admin-page-title">
        <div>
            <div class="admin-eyebrow">Store management</div>
            <h1 id="admin-page-title">{{ $title }}</h1>
            <p>{{ $description }}</p>
        </div>
    </section>

    <section class="admin-empty-card" aria-label="{{ $title }} page">
        <div class="admin-empty-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24">
                <rect x="3" y="3" width="18" height="18" rx="3" />
                <path d="M8 8h8M8 12h8M8 16h5" />
            </svg>
        </div>
        <h2>{{ $title }} is ready</h2>
        <p>This module is available at <code>/admin/{{ $slug }}</code>. Connect its records and actions here.</p>
    </section>
@endsection
