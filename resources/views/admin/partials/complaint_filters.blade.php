<div class="filter-section">
    <h3 class="panel-section-heading panel-section-heading--tight">Filter complaints</h3>
    <form method="get" action="{{ $formAction }}" class="filter-form">
        <div class="filter-row">
            <div class="filter-group filter-group--search">
                <label for="q">Search</label>
                <input
                    type="text"
                    id="q"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Search by title, ticket, or student ID"
                >
            </div>
        </div>
        <div class="filter-row">
            <div class="filter-group">
                <label for="status">Status</label>
                <select name="status" id="status">
                    <option value="">All status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In progress</option>
                    <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
                    <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>
            <div class="filter-group">
                <label for="category">Category</label>
                <select name="category" id="category">
                    <option value="">All categories</option>
                    <option value="facility" {{ request('category') === 'facility' ? 'selected' : '' }}>Facility</option>
                    <option value="academic" {{ request('category') === 'academic' ? 'selected' : '' }}>Academic</option>
                    <option value="security" {{ request('category') === 'security' ? 'selected' : '' }}>Security</option>
                    <option value="other" {{ request('category') === 'other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>
            <div class="filter-group">
                <label for="priority">Priority</label>
                <select name="priority" id="priority">
                    <option value="">All priorities</option>
                    <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>Low</option>
                    <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>High</option>
                </select>
            </div>
        </div>
        <div class="filter-actions">
            <button type="submit" class="filter-btn">Apply filters</button>
            @if (request()->filled('q') || request()->filled('status') || request()->filled('category') || request()->filled('priority'))
                <a href="{{ $formAction }}" class="btn-clear">Reset</a>
            @endif
        </div>
    </form>
</div>
