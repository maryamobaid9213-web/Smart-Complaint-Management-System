@extends('layouts.app-sidebar')

@section('title', 'Help')

@push('styles')
<style>
    .help-page { max-width: 42rem;
    margin: 0 auto;
    padding: 1rem 1.5rem; }
    .help-page h2 {
        margin: 1.75rem 0 0.5rem;
        font-size: 1.05rem;
        font-weight: 600;
        color: inherit;
    }
    .help-page h2:first-child { margin-top: 0; }
    .help-page p, .help-page ul { margin: 0 0 0.65rem; line-height: 1.55; font-size: 0.95rem; }
    .help-page ul { padding-left: 1.25rem; }
    .help-page li { margin-bottom: 0.35rem; }
    .help-page a { font-weight: 500; }
</style>
@endpush

@section('content')
    <article class="help-page">
        <h2>How to submit a complaint</h2>
        <p>Sign in, open <strong>File Complaint</strong> from the sidebar, fill in the title, description, category, and priority, then submit. You can attach an optional photo if it helps explain the issue.</p>

        <h2>Complaint rules</h2>
        <ul>
            <li>Be accurate and respectful. No harassment or false reports.</li>
            <li>One issue per complaint when possible so staff can track and resolve it clearly.</li>
            <li>Do not share passwords or sensitive personal data in the description.</li>
            <li>You can edit or delete complaints that are still <strong>pending</strong> under <strong>My Complaints</strong>. Resolved items stay on file for reference.</li>
        </ul>

        <h2>Response time</h2>
        <p>Complaints are reviewed in the order received. Simple issues are often addressed within a few business days; complex cases may take longer. Check <strong>My Complaints</strong> for status updates.</p>

        <h2>Contact admin</h2>
        <p>For account problems or urgent campus matters, contact your administrator or student affairs office. Use the details your institution provides (email, phone, or front desk).</p>
    </article>
@endsection
