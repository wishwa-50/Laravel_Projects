<style>
    /* ===== OVERRIDE GLOBAL THEME PRIMARY (#4489e4) WITH BRAND BLUE (#144bb8) ===== */
    :root {
        --tz-primary: #144bb8 !important;
        --tz-link-color: #144bb8 !important;
    }

    html {
        scroll-behavior: auto !important;
    }

    .card {
        border-radius: 0px !important;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
    }

    /* Section highlight style */
    .section-card-active {
        border-color: #144bb8 !important;
        box-shadow: 0 0 0 3px rgba(20, 75, 184, 0.1) !important;
    }

    /* Force all primary-class elements to brand blue */
    .text-primary {
        color: #144bb8 !important;
    }

    .bg-primary {
        background-color: #144bb8 !important;
    }

    .bg-primary.bg-opacity-10 {
        background-color: rgba(20, 75, 184, 0.1) !important;
    }

    .border-primary {
        border-color: #144bb8 !important;
    }

    .btn-primary {
        background-color: #144bb8 !important;
        border-color: #144bb8 !important;
        color: #fff !important;
    }

    .btn-primary:hover {
        background-color: #0f3991 !important;
        border-color: #0f3991 !important;
    }

    .btn-outline-primary {
        color: #144bb8 !important;
        border-color: #144bb8 !important;
    }

    .btn-outline-primary:hover {
        background-color: #144bb8 !important;
        color: #fff !important;
    }

    /* CUSTOM GUARANTOR DESIGN STYLING */
    .guarantor-tab-pill {
        background: #f8f9fa;
        color: #6c757d;
        border: 2px solid #e2e8f0 !important;
        font-size: 0.9rem;
        transition: all 0.2s ease;
    }

    .guarantor-tab-pill.active {
        background: #fff !important;
        color: #144bb8 !important;
        border-color: #144bb8 !important;
        box-shadow: 0 4px 12px rgba(20, 75, 184, 0.1);
    }

    .required-dot {
        position: absolute;
        top: -4px;
        right: -2px;
        width: 8px;
        height: 8px;
        background-color: #dc3545;
        border: 2px solid #fff;
        border-radius: 50%;
    }

    .badge-eligible {
        background-color: rgba(40, 167, 69, 0.1);
        color: #28a745;
        border: 1px solid #28a745;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .info-label {
        color: #6c757d;
        font-weight: 500;
        font-size: 0.85rem;
    }

    .info-value {
        color: #212529;
        font-weight: 700;
        font-size: 0.85rem;
    }

    .shadow-premium {
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05) !important;
    }

    .progress-bar.bg-primary {
        background-color: #144bb8 !important;
    }

    /* ===== HORIZONTAL STEPS ===== */
    /* ===== HORIZONTAL STEPS CSS OVERRIDES ===== */
    #stepper-container {
        display: flex;
        flex-direction: row;
        width: 100%;
    }

    .step-card {
        display: flex;
        flex: 1;
        flex-direction: column;
        align-items: flex-start;
        justify-content: center;
        padding: 10px 14px;
        cursor: pointer;
        transition: all 0.2s ease;
        border-bottom: 5px solid transparent;
        border-right: 1px solid #dee2e6;
        margin-bottom: -1px;
        min-width: 0;
        line-height: 1.3;
    }

    .step-card:last-child {
        border-right: none;
    }

    .step-label {
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 2px;
        text-align: left;
        width: 100%;
    }

    .step-title {
        font-size: 0.8rem;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        width: 100%;
    }

    /* Default / Gray State */
    .step-card.step-default {
        color: #8e9aaf;
    }

    .step-card.step-default .step-label {
        color: #adb5bd;
    }

    /* Active / Blue State */
    .step-card.active {
        border-bottom-color: #0d6efd;
        color: #0d6efd;
        background-color: rgba(13, 110, 253, 0.02);
    }

    .step-card.active .step-label {
        color: #0d6efd;
    }

    /* Partial / Orange State */
    .step-card.step-orange {
        border-bottom: 4px solid #fd7e14;
        color: #fd7e14;
    }

    .step-card.step-orange .step-label {
        color: #fd7e14;
        alpha: 0.8;
    }

    /* Complete / Green State */
    .step-card.step-green {
        border-bottom: 4px solid #198754;
        color: #198754;
    }

    .step-card.step-green .step-label {
        color: #198754;
        alpha: 0.8;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: normal !important;
        padding-left: 0.75rem;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: calc(2.6rem + 2px) !important;
        right: 0.5rem;
    }

    /* ===== FORM POLISH ===== */
    .form-select-lg {
        font-size: 0.9rem;
        padding: 0.5rem 0.75rem;
    }

    /* ===== CARDS ===== */
    .card.rounded-4 {
        border-radius: 1rem !important;
    }

    /* ===== DOCUMENTS SECTION SCROLLABLE ===== */
    .doc-content-scroll {
        max-height: 400px;
        overflow-y: auto;
        overflow-x: hidden;
        padding-right: 5px;
    }

    .doc-content-scroll::-webkit-scrollbar {
        width: 6px;
    }

    .doc-content-scroll::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .doc-content-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e0;
        border-radius: 10px;
    }

    .doc-content-scroll::-webkit-scrollbar-thumb:hover {
        background: #a0aec0;
    }

    .doc-empty-state {
        border: 2px dashed #e2e8f0;
        background: #f8fafc;
        border-radius: 1.5rem;
        padding: 3rem 1.5rem;
        text-align: center;
        transition: all 0.3s ease;
    }

    .preview-box {
        border: 2px dashed #e2e8f0;
        background: #fff;
        border-radius: 1rem;
        padding: 2rem;
        min-height: 300px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    .eligibility-strip {
        width: 100%;
        padding: 10px;
        border-radius: 12px;
        background: #ecfdf5;
        color: #047857;
        font-weight: 600;
        border: 1px solid #a7f3d0;
    }

    /* Sidebar Stepper styles */
    .step-card {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        padding: 1rem 1.2rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        margin-bottom: 0.5rem;
        position: relative;
    }

    .step-card:hover {
        background: #f1f3f5;
    }

    .step-card.active {
        background: #ffffff;
        border: 2px solid #144bb8;
        box-shadow: 0 4px 12px rgba(20, 75, 184, 0.1);
    }

    .step-icon {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: #ffffff;
        border: 1px solid #e9ecef;
        color: #adb5bd;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1.2rem;
        transition: all 0.3s ease;
    }

    .step-card.active .step-icon {
        background: #144bb8;
        color: #ffffff;
        border-color: #144bb8;
    }

    .step-title {
        font-weight: 800;
        color: #6c757d;
        margin-bottom: 0;
        font-size: 1.1rem;
        line-height: 1.2;
    }

    .step-card.active .step-title {
        color: #212529;
    }

    .step-subtitle {
        font-size: 0.65rem;
        font-weight: 800;
        color: #adb5bd;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 0.2rem;
    }

    .step-card.active .step-subtitle {
        color: #144bb8;
    }

    .step-content-section {
        display: none;
        animation: fadeIn 0.4s ease;
    }

    .step-content-section.active {
        display: block;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Sticky Navigation Footer */
    #sticky-navigation-footer {
        box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.08) !important;
    }
</style>
