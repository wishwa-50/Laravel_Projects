<!-- Select2 Core Customization -->
<style>
    /* Main Selection Box */
    .select2-container--default .select2-selection--single,
    .select2-container--default .select2-selection--multiple {
        border: 1px solid var(--asipiya-slate-200, #e2e8f0) !important;
        border-radius: 10px !important;
        min-height: 42px !important;
        display: flex !important;
        align-items: center !important;
        transition: all 0.2s ease !important;
        background-color: #fff !important;
        padding-left: 8px !important;
    }

    .select2-container--default.select2-container--focus .select2-selection--single,
    .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: var(--asipiya-primary, #4f46e5) !important;
        box-shadow: 0 0 0 4px var(--asipiya-primary-soft, rgba(79, 70, 229, 0.1)) !important;
    }

    /* Multi-select Pills/Tags (Modern Aesthetic) */
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: var(--asipiya-primary, #4f46e5) !important;
        border: none !important;
        color: #fff !important;
        border-radius: 6px !important;
        padding: 4px 12px 4px 34px !important;
        /* Adjusted padding for better look with left-side icon */
        margin-top: 6px !important;
        margin-bottom: 6px !important;
        position: relative !important;
        font-weight: 500 !important;
        font-size: 0.85rem !important;
    }

    /* Remove button on the pill */
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: rgba(255, 255, 255, 0.8) !important;
        margin-right: 0 !important;
        border-right: none !important;
        position: absolute !important;
        left: 8px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        font-size: 1.1rem !important;
        line-height: 1 !important;
        background: transparent !important;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
        color: #fff !important;
        background: transparent !important;
    }

    /* Dropdown Styles */
    .select2-dropdown {
        border: 1px solid var(--asipiya-slate-200, #e2e8f0) !important;
        border-radius: 12px !important;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
        overflow: hidden !important;
        margin-top: 3px !important;
    }

    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: var(--asipiya-primary, #4f46e5) !important;
    }

    .select2-results__option {
        padding: 10px 15px !important;
        font-size: 0.9rem !important;
    }

    /* Placeholder */
    .select2-container--default .select2-selection--single .select2-selection__placeholder,
    .select2-container--default .select2-selection--multiple .select2-search__field::placeholder {
        color: var(--asipiya-slate-400, #94a3b8) !important;
        font-size: 0.9rem !important;
    }

    /* Arrow Icon for Single Select */
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
        right: 8px !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow b {
        border-color: var(--asipiya-slate-400, #94a3b8) transparent transparent transparent !important;
    }
</style>