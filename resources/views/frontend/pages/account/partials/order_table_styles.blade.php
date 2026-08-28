<style>
    .account-orders-table th:last-child,
    .account-orders-table td:last-child {
        text-align: right;
    }

    .account-orders-table .status-badge {
        display: inline-flex;
        align-items: center;
        min-width: 88px;
        justify-content: center;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }

    .account-orders-table .status-badge.badge-success {
        background: #e8f8ef;
        color: #16834b;
    }

    .account-orders-table .status-badge.badge-info {
        background: #e8f4ff;
        color: #1769aa;
    }

    .account-orders-table .status-badge.badge-warning {
        background: #fff7df;
        color: #9a6700;
    }

    .account-orders-table .status-badge.badge-danger {
        background: #fff0f0;
        color: #c53030;
    }

    .account-orders-table .status-badge.badge-primary {
        background: #f0ecff;
        color: #5b35d5;
    }

    .account-orders-table .action-dropdown {
        position: relative;
        display: inline-block;
    }

    .account-orders-table .action-icon-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        padding: 0;
        border: 1px solid var(--borderColor1);
        border-radius: 8px;
        background: var(--whiteColor) !important;
        color: var(--headingColor);
        font-size: 15px;
        cursor: pointer;
        transition: 0.2s ease;
    }

    .account-orders-table .action-icon-btn:hover,
    .account-orders-table .action-icon-btn:focus {
        border-color: #5b35d5;
        background: var(--whitegrey1) !important;
        color: #5b35d5;
        box-shadow: 0 0 0 3px rgba(91, 53, 213, 0.1);
    }

    .account-orders-table .action-dropdown .dropdown-menu {
        display: none;
        min-width: 210px;
        margin-top: 8px;
        padding: 8px;
        border: 1px solid var(--borderColor);
        border-radius: 8px;
        background: var(--whiteColor);
        box-shadow: 0 10px 30px rgba(25, 35, 55, 0.12);
    }

    .account-orders-table .action-dropdown .dropdown-menu.show {
        display: block;
    }

    .account-orders-table .action-dropdown .dropdown-menu > li {
        display: block !important;
        width: 100%;
        margin: 0;
        padding: 0;
    }

    .account-orders-table .action-dropdown .dropdown-item {
        display: flex;
        align-items: center;
        width: 100%;
        padding: 9px 10px;
        border-radius: 6px;
        color: var(--headingColor);
        font-size: 13px;
        font-weight: 500;
    }

    .account-orders-table .action-dropdown .dropdown-item:hover {
        background: var(--whitegrey1);
        color: #5b35d5;
    }

    .is_dark .account-orders-table .action-dropdown .dropdown-menu {
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
    }
</style>
