<style>
    /* Layout for filter grid (colors / cards live in panel-ui.css) */
    .filter-form {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    .filter-row {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }
    .filter-group {
        flex: 1;
        min-width: 150px;
    }
    .filter-group--search {
        min-width: 280px;
    }
    .filter-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: 600;
    }
    .filter-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.6rem;
        align-items: center;
    }
    /* Status/priority badge colors: css/shared/complaint-badges.css */
    .ticket-number {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-weight: 600;
        font-size: 0.9em;
        letter-spacing: 0.02em;
    }
    .table-pagination-wrap {
        margin-top: 1rem;
        display: flex;
        justify-content: flex-end;
    }
    .table-pagination-wrap nav {
        display: inline-flex;
    }
    .table-pagination-wrap .pagination {
        margin: 0;
        gap: 0.35rem;
    }
    .table-pagination-wrap .page-link {
        border-radius: 8px !important;
        border: 1px solid #dbe3ef !important;
        color: #1e3a8a;
        font-weight: 600;
        min-width: 2.2rem;
        text-align: center;
        transition: all 0.2s ease;
    }
    .table-pagination-wrap .page-item.active .page-link {
        background: #1e3a8a;
        border-color: #1e3a8a;
        color: #fff;
    }
    .table-pagination-wrap .page-link:hover {
        background: #eff6ff;
        border-color: #93c5fd;
    }
</style>
