const fs = require('fs');

const filePath = 'c:/laragon/www/MicroFinance_MVC/resources/views/pages/FinanceLease/create.blade.php';
let content = fs.readFileSync(filePath, 'utf-8');

// 1. ADD CSS
const newCss = `
        /* ===== NEW HORIZONTAL STEPPER ===== */
        #stepper-container {
            display: flex;
            flex-direction: row;
            overflow-x: auto;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 0px;
            margin-bottom: 25px;
            gap: 0;
            scrollbar-width: thin;
        }

        .step-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
            min-width: fit-content;
            margin-bottom: -2px; /* overlap container border */
            position: relative;
        }

        .step-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .step-details {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }
        
        .step-subtitle {
            font-size: 0.70rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }
        
        .step-title {
            font-size: 0.95rem;
            font-weight: 600;
        }

        /* Gray: Not Filled (Default) */
        .step-card.step-default { color: #6c757d; }
        .step-card.step-default .step-icon { background: #f8f9fa; color: #6c757d; border: 1px solid #dee2e6; }
        
        /* Blue: Current Card */
        .step-card.active.step-default, .step-card.active { border-bottom-color: #0d6efd; color: #0d6efd; }
        .step-card.active.step-default .step-icon, .step-card.active .step-icon { background: #0d6efd; color: white; border-color: #0d6efd; }
        
        /* Orange: Filled but missing validation */
        .step-card.step-orange { color: #fd7e14; }
        .step-card.step-orange .step-icon { background: rgba(253, 126, 20, 0.1); color: #fd7e14; border: 1px solid #fd7e14; }
        
        /* Green: Validated successfully */
        .step-card.step-green { color: #198754; }
        .step-card.step-green .step-icon { background: rgba(25, 135, 84, 0.1); color: #198754; border: 1px solid #198754; }

        /* Top Action Bar Polish */
        #top-action-bar .card {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-left: 5px solid #144bb8 !important;
        }
`;

if (!content.includes('NEW HORIZONTAL STEPPER')) {
    content = content.replace('.sidebar-step-item {', newCss + '\\n        .sidebar-step-item {');
}

// 2. REPLACE TOP ACTION BAR
const topBarStart = content.indexOf('<div id="top-action-bar"');
const mainGridIndex = content.indexOf('<!-- Main Layout Grid -->');

if (topBarStart !== -1 && mainGridIndex !== -1 && !content.includes('top-validation-errors')) {
    const originalTopBarChunk = content.substring(topBarStart, mainGridIndex);
    const newTopActionBar = `<!-- Top Action Bar -->
        <div id="top-action-bar" class="mb-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-sm-6 d-flex align-items-center">
                            <h4 class="mb-0 fw-bold me-3 text-dark">Create Finance Lease</h4>
                            <span class="badge bg-white border border-secondary text-dark py-2 px-3 rounded-pill shadow-sm" style="font-size: 0.85rem;" id="loan_no_badge">Branch_NoProduct_CodeCustomer_NIC</span>
                        </div>
                        <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
                            <span id="draft-indicator" class="text-success small fw-medium me-3 d-none">
                                <i class="bi bi-cloud-check me-1"></i> Draft saved
                            </span>
                            <button type="reset" class="btn btn-outline-secondary rounded-pill px-4 fw-bold me-2" onclick="window.history.back()">
                                Cancel
                            </button>
                            <button type="button" class="btn btn-secondary rounded-pill px-4 fw-bold text-white me-2" onclick="saveDraft()">
                                <i class="bi bi-save me-1"></i> Save Draft
                            </button>
                            <button type="submit" form="loan-form" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                                <i class="bi bi-check2-circle me-1"></i> Submit Application
                            </button>
                        </div>
                    </div>
                    <!-- Validation Errors Container -->
                    <div id="top-validation-errors" class="alert alert-danger d-none mt-3 mb-0 d-flex align-items-center">
                        <i class="bi bi-exclamation-triangle-fill me-3 fs-4"></i>
                        <div>
                            <div class="fw-bold mb-1">Please fix the following validation errors:</div>
                            <ul class="mb-0 ps-3 error-list" style="font-size: 0.9rem;"></ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        `;
    content = content.replace(originalTopBarChunk, newTopActionBar);
}

// 3. REPLACE STEPPER HTML
const rowStart = content.indexOf('<div class="row mt-4">');
const mainContentStart = content.indexOf('<div class="col-md-9 mb-4">');

if (rowStart !== -1 && mainContentStart !== -1 && !content.includes('Horizontal Stepper')) {
    const chunkToReplace = content.substring(rowStart, mainContentStart + '<div class="col-md-9 mb-4">'.length);
    const newStepper = `<div class="row mt-2">
                <div class="col-12">
                    <!-- Horizontal Stepper -->
                    <div id="stepper-container" class="mb-4">
                        <div class="step-card active step-default" data-target="#content-customer" onclick="openStep('content-customer', this)" id="step-customer">
                            <div class="step-icon">1</div>
                            <div class="step-details">
                                <div class="step-subtitle">Step 1</div>
                                <div class="step-title">About Customer</div>
                            </div>
                        </div>

                        <div class="step-card step-default" data-target="#content-introducers" onclick="openStep('content-introducers', this)" id="step-introducers">
                            <div class="step-icon">2</div>
                            <div class="step-details">
                                <div class="step-subtitle">Step 2</div>
                                <div class="step-title">Introducers</div>
                            </div>
                        </div>

                        <div class="step-card step-default" data-target="#content-vehicle" onclick="openStep('content-vehicle', this)" id="step-vehicle">
                            <div class="step-icon">3</div>
                            <div class="step-details">
                                <div class="step-subtitle">Step 3</div>
                                <div class="step-title">Vehicle Asset</div>
                            </div>
                        </div>

                        <div class="step-card step-default" data-target="#content-insurance" onclick="openStep('content-insurance', this)" id="step-insurance">
                            <div class="step-icon">4</div>
                            <div class="step-details">
                                <div class="step-subtitle">Step 4</div>
                                <div class="step-title">Insurance</div>
                            </div>
                        </div>

                        <div class="step-card step-default" data-target="#content-product" onclick="openStep('content-product', this)" id="step-product">
                            <div class="step-icon">5</div>
                            <div class="step-details">
                                <div class="step-subtitle">Step 5</div>
                                <div class="step-title">Lease Details</div>
                            </div>
                        </div>

                        <div class="step-card step-default" data-target="#content-guarantor" onclick="openStep('content-guarantor', this)" id="step-guarantor">
                            <div class="step-icon">6</div>
                            <div class="step-details">
                                <div class="step-subtitle">Step 6</div>
                                <div class="step-title">Guarantors</div>
                            </div>
                        </div>

                        <div class="step-card step-default" data-target="#content-pdc" onclick="openStep('content-pdc', this)" id="step-pdc">
                            <div class="step-icon">7</div>
                            <div class="step-details">
                                <div class="step-subtitle">Step 7</div>
                                <div class="step-title">PDC Security</div>
                            </div>
                        </div>

                        <div class="step-card step-default" data-target="#content-cheque" onclick="openStep('content-cheque', this)" id="step-cheque">
                            <div class="step-icon">8</div>
                            <div class="step-details">
                                <div class="step-subtitle">Step 8</div>
                                <div class="step-title">Cheque Define</div>
                            </div>
                        </div>

                        <div class="step-card step-default" data-target="#content-docs" onclick="openStep('content-docs', this)" id="step-docs">
                            <div class="step-icon">9</div>
                            <div class="step-details">
                                <div class="step-subtitle">Step 9</div>
                                <div class="step-title">CR & Docs</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Form Content -->
                <div class="col-12 mb-4">`;
    content = content.replace(chunkToReplace, newStepper);
}

fs.writeFileSync(filePath, content);
console.log("Updated HTML successfully.");
