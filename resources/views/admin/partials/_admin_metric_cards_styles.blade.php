<style>
    /* Shared metric cards: dashboard (.admin-overview__cards) + reports (.admin-reports__grid) */
    .admin-overview__cards {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1rem;
        margin-bottom: 1.25rem;
        align-items: stretch;
    }

    .admin-reports__grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 1rem;
        margin: 0 0 1.25rem;
        align-items: stretch;
    }

    .admin-card {
        position: relative;
        border-radius: 14px;
        background: #ffffff;
        border: 2px solid transparent;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.07);
        padding: 1.15rem 1.2rem;
        min-height: 5.75rem;
        display: flex;
        gap: 0.95rem;
        align-items: center;
        box-sizing: border-box;
        transition:
            transform 0.3s ease,
            box-shadow 0.3s ease,
            border-color 0.3s ease;
    }

    .admin-card--total { border-color: rgba(13, 71, 161, 0.45); }
    .admin-card--pending { border-color: rgba(217, 119, 6, 0.5); }
    .admin-card--resolved { border-color: rgba(21, 128, 61, 0.45); }
    .admin-card--high { border-color: rgba(220, 38, 38, 0.45); }
    .admin-card--in-progress { border-color: rgba(21, 101, 192, 0.5); }
    .admin-card--closed { border-color: rgba(71, 85, 105, 0.45); }

    .admin-card:hover {
        transform: translateY(-5px);
    }

    .admin-card--total:hover {
        border-color: #0d47a1;
        box-shadow:
            0 18px 40px rgba(15, 23, 42, 0.12),
            0 0 0 1px rgba(13, 71, 161, 0.12),
            0 0 28px rgba(13, 71, 161, 0.22);
    }

    .admin-card--pending:hover {
        border-color: #d97706;
        box-shadow:
            0 18px 40px rgba(15, 23, 42, 0.12),
            0 0 0 1px rgba(217, 119, 6, 0.15),
            0 0 28px rgba(217, 119, 6, 0.25);
    }

    .admin-card--resolved:hover {
        border-color: #15803d;
        box-shadow:
            0 18px 40px rgba(15, 23, 42, 0.12),
            0 0 0 1px rgba(21, 128, 61, 0.12),
            0 0 28px rgba(21, 128, 61, 0.22);
    }

    .admin-card--high:hover {
        border-color: #dc2626;
        box-shadow:
            0 18px 40px rgba(15, 23, 42, 0.12),
            0 0 0 1px rgba(220, 38, 38, 0.12),
            0 0 28px rgba(220, 38, 38, 0.22);
    }

    .admin-card--in-progress:hover {
        border-color: #1565c0;
        box-shadow:
            0 18px 40px rgba(15, 23, 42, 0.12),
            0 0 0 1px rgba(21, 101, 192, 0.15),
            0 0 28px rgba(13, 71, 161, 0.2);
    }

    .admin-card--closed:hover {
        border-color: #475569;
        box-shadow:
            0 18px 40px rgba(15, 23, 42, 0.12),
            0 0 0 1px rgba(71, 85, 105, 0.15),
            0 0 24px rgba(71, 85, 105, 0.2);
    }

    .admin-card__icon {
        width: 2.75rem;
        height: 2.75rem;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
        color: #fff;
        flex-shrink: 0;
    }

    .admin-card__icon--total { background: #0d47a1; }
    .admin-card__icon--pending { background: #d97706; }
    .admin-card__icon--resolved { background: #15803d; }
    .admin-card__icon--high { background: #dc2626; }
    .admin-card__icon--in-progress { background: #1565c0; }
    .admin-card__icon--closed { background: #475569; }

    .admin-card__label {
        margin: 0;
        font-size: 0.78rem;
        font-weight: 600;
        color: #64748b;
        line-height: 1.25;
    }

    .admin-card__value {
        margin: 0.2rem 0 0;
        font-size: 1.8rem;
        line-height: 1;
        font-weight: 700;
        color: #0f172a;
    }

    html.theme-dark .admin-card,
    html[data-theme="dark"] .admin-card {
        background: #111827;
    }

    html.theme-dark .admin-card--total,
    html[data-theme="dark"] .admin-card--total {
        border-color: rgba(96, 165, 250, 0.45);
    }

    html.theme-dark .admin-card--pending,
    html[data-theme="dark"] .admin-card--pending {
        border-color: rgba(251, 191, 36, 0.45);
    }

    html.theme-dark .admin-card--resolved,
    html[data-theme="dark"] .admin-card--resolved {
        border-color: rgba(74, 222, 128, 0.4);
    }

    html.theme-dark .admin-card--high,
    html[data-theme="dark"] .admin-card--high {
        border-color: rgba(248, 113, 113, 0.45);
    }

    html.theme-dark .admin-card--in-progress,
    html[data-theme="dark"] .admin-card--in-progress {
        border-color: rgba(96, 165, 250, 0.45);
    }

    html.theme-dark .admin-card--closed,
    html[data-theme="dark"] .admin-card--closed {
        border-color: rgba(148, 163, 184, 0.45);
    }

    html.theme-dark .admin-card__value,
    html[data-theme="dark"] .admin-card__value {
        color: #f9fafb;
    }

    html.theme-dark .admin-card__label,
    html[data-theme="dark"] .admin-card__label {
        color: #9ca3af;
    }

    @media (max-width: 1120px) {
        .admin-overview__cards {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .admin-reports__grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .admin-reports__grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .admin-overview__cards,
        .admin-reports__grid {
            grid-template-columns: 1fr;
        }
    }
</style>
