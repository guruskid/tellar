<style>
    /* Shared transaction status/results styling */
    .status-results-header {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }

    .status-results-header h2 {
        margin-bottom: 0.2rem;
    }

    .status-results-scroll {
        max-height: 68vh;
        overflow-y: auto;
        overscroll-behavior: contain;
        padding-right: 0.35rem;
        scrollbar-width: thin;
        scrollbar-color: #c8d6e6 transparent;
    }

    .status-results-scroll::-webkit-scrollbar,
    .status-live-list::-webkit-scrollbar {
        width: 8px;
    }

    .status-results-scroll::-webkit-scrollbar-thumb,
    .status-live-list::-webkit-scrollbar-thumb {
        border-radius: 999px;
        background: #c8d6e6;
    }

    .status-results-scroll::-webkit-scrollbar-track,
    .status-live-list::-webkit-scrollbar-track {
        background: transparent;
    }

    .status-tx-card {
        margin-bottom: 0.85rem;
        padding: 1.1rem 1.25rem;
        border: 1px solid #e3eaf2;
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 6px 20px rgba(20, 42, 75, 0.045);
    }

    .status-tx-card:last-child {
        margin-bottom: 0;
    }

    .status-tx-card-head {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        justify-content: space-between;
        gap: 0.85rem;
    }

    .status-tx-title {
        margin-bottom: 0.2rem;
        color: #1d304b;
        font-size: 1.02rem;
        font-weight: 700;
    }

    .status-tx-id {
        color: #687a90;
        font-size: 0.82rem;
        word-break: break-all;
    }

    .status-tx-amount {
        color: #162d4d;
        font-size: 1.15rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-tx-date {
        color: #7b8a9e;
        font-size: 0.78rem;
    }

    .status-tx-meta {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
        gap: 0.85rem 1.25rem;
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid #edf1f6;
    }

    .status-tx-meta dt {
        margin-bottom: 0.15rem;
        color: #7b8a9e;
        font-size: 0.73rem;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .status-tx-meta dd {
        margin-bottom: 0;
        color: #263b57;
        font-size: 0.86rem;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .status-tx-timeline {
        position: relative;
        margin: 1rem 0 0;
        padding: 1rem 0 0 1.15rem;
        border-top: 1px solid #edf1f6;
        list-style: none;
    }

    .status-tx-timeline::before {
        position: absolute;
        top: 1.35rem;
        bottom: 0.6rem;
        left: 0.24rem;
        width: 1px;
        background: #dce5ef;
        content: "";
    }

    .status-tx-timeline-item {
        position: relative;
        padding-bottom: 0.85rem;
    }

    .status-tx-timeline-item:last-child {
        padding-bottom: 0;
    }

    .status-tx-timeline-dot {
        position: absolute;
        top: 0.26rem;
        left: -1.15rem;
        width: 0.55rem;
        height: 0.55rem;
        border: 2px solid #fff;
        border-radius: 50%;
        background: #4381c0;
        box-shadow: 0 0 0 1px #4381c0;
    }

    .status-tx-timeline-title {
        color: #223a58;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .status-tx-timeline-text {
        color: #6c7c90;
        font-size: 0.8rem;
    }

    /* Public live feed */
    .status-live-list {
        max-height: 21rem;
        overflow-y: auto;
        overscroll-behavior: contain;
        padding-right: 0.35rem;
        scroll-behavior: smooth;
        scrollbar-width: thin;
        scrollbar-color: #c8d6e6 transparent;
    }

    .status-live-list:focus-visible {
        outline: 2px solid rgba(38, 114, 189, 0.4);
        outline-offset: 3px;
    }

    .status-live-item {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.65rem 1rem;
        padding: 0.75rem 0.25rem;
        border-bottom: 1px solid #edf1f6;
    }

    .status-live-item:last-child {
        border-bottom: 0;
    }

    .status-live-dot {
        width: 0.6rem;
        height: 0.6rem;
        flex: 0 0 auto;
        border-radius: 50%;
        background: #4381c0;
        box-shadow: 0 0 0 4px rgba(67, 129, 192, 0.12);
    }

    .status-live-main {
        min-width: 0;
        flex: 1 1 220px;
    }

    .status-live-title {
        color: #223a58;
        font-size: 0.9rem;
        font-weight: 650;
    }

    .status-live-id {
        color: #7b8a9e;
        font-size: 0.76rem;
        word-break: break-all;
    }

    .status-live-amount {
        color: #223a58;
        font-size: 0.9rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-empty {
        padding: 2.75rem 1rem;
        text-align: center;
    }

    .status-empty-icon {
        display: grid;
        width: 3.25rem;
        height: 3.25rem;
        margin: 0 auto 0.9rem;
        place-items: center;
        border-radius: 0.9rem;
        background: #f0f5fa;
        color: #8092a8;
        font-size: 1.25rem;
    }

    .status-empty h3 {
        color: #223a58;
        font-size: 1rem;
        font-weight: 700;
    }

    .status-empty p {
        margin-bottom: 0;
        color: #74849a;
        font-size: 0.86rem;
    }

    @media (max-width: 575.98px) {
        .status-tx-card {
            padding: 1rem;
        }

        .status-results-scroll {
            max-height: none;
            padding-right: 0;
        }

        .status-live-list {
            max-height: 18rem;
        }
    }

    @media print {
        .status-results-scroll,
        .status-live-list {
            max-height: none !important;
            overflow: visible !important;
        }

        .status-tx-card {
            break-inside: avoid;
        }
    }
</style>
