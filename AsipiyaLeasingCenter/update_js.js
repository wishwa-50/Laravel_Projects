const fs = require('fs');

const filePath = 'c:/laragon/www/MicroFinance_MVC/resources/views/pages/FinanceLease/create.blade.php';
let content = fs.readFileSync(filePath, 'utf-8');

// 1. Add validation response handler functions
const validationFunctions = `
            // --- VALIDATION UI HANDLERS ---
            window.handleValidationErrors = function(xhr, stepId) {
                const stepCard = document.getElementById(stepId);
                if (stepCard) {
                    stepCard.classList.remove('step-default', 'step-green', 'active');
                    stepCard.classList.add('step-orange');
                    
                    const iconBox = stepCard.querySelector('.step-icon');
                    if (iconBox) iconBox.innerHTML = '<i class="bi bi-exclamation-triangle fw-bold"></i>';
                    
                    // Put active back if we are still on this step, though typically active handles it
                    if (document.querySelector('.step-content-section.active').id === stepId.replace('step-', 'content-')) {
                        stepCard.classList.add('active');
                    }
                }
                
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors || {};
                    const errorList = document.querySelector('#top-validation-errors .error-list');
                    const errorAlert = document.getElementById('top-validation-errors');
                    
                    if (errorList) {
                        errorList.innerHTML = '';
                        Object.keys(errors).forEach(key => {
                            errors[key].forEach(msg => {
                                errorList.innerHTML += '<li>' + msg + '</li>';
                            });
                        });
                        errorAlert.classList.remove('d-none');
                    }
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    const errorList = document.querySelector('#top-validation-errors .error-list');
                    const errorAlert = document.getElementById('top-validation-errors');
                    if (errorList) {
                        errorList.innerHTML = '<li>' + xhr.responseJSON.message + '</li>';
                        errorAlert.classList.remove('d-none');
                    }
                }
            };
            
            window.handleValidationSuccess = function(response, stepId) {
                const stepCard = document.getElementById(stepId);
                if (stepCard) {
                    stepCard.classList.remove('step-default', 'step-orange', 'active');
                    stepCard.classList.add('step-green');
                    
                    const iconBox = stepCard.querySelector('.step-icon');
                    if (iconBox) iconBox.innerHTML = '<i class="bi bi-check-lg fs-5 fw-bold"></i>';

                    if (document.querySelector('.step-content-section.active').id === stepId.replace('step-', 'content-')) {
                        stepCard.classList.add('active');
                    }
                }
                
                const errorAlert = document.getElementById('top-validation-errors');
                if (errorAlert) {
                    errorAlert.classList.add('d-none');
                }
                if (typeof showDraftIndicator === 'function') {
                    showDraftIndicator();
                }
            };

            // Remove active classes cleanly when switching steps
            const originalOpenStep = window.openStep;
            window.openStep = function (targetId, el) {
                document.querySelectorAll('.step-card').forEach(card => {
                    card.classList.remove('active');
                });
                
                if (el) {
                    el.classList.add('active');
                }
                
                // Hide all content sections
                document.querySelectorAll('.step-content-section').forEach(section => {
                    section.classList.remove('active');
                });
                
                const targetSection = document.getElementById(targetId);
                if (targetSection) {
                    targetSection.classList.add('active');
                    if (targetId === 'content-cheque' && typeof populateChequeApplicationReference === 'function') populateChequeApplicationReference();
                    if (targetId === 'content-docs' && typeof populateCrDocsAction === 'function') populateCrDocsAction();
                }
                
                // Auto save draft of previous section by simply calling saveDraft
                window.saveDraft();
            };
`;

content = content.replace('// --- Card-Specific Save Handlers ---', validationFunctions + '\\n            // --- Card-Specific Save Handlers ---');

const replacers = [
    {
        funcName: 'saveCustomerData',
        stepId: 'step-customer',
        match: /success: function \\(response\\) \\{([\\s\\S]*?)showDraftIndicator\\(\\);([\\s\\S]*?)\\}/,
        replacement: "success: function (response) { $1 window.handleValidationSuccess(response, 'step-customer'); $2 },\\n                    error: function(xhr) { window.handleValidationErrors(xhr, 'step-customer'); }"
    },
    {
        funcName: 'saveGuarantorData',
        stepId: 'step-guarantor',
        match: /success: function \\(response\\) \\{([\\s\\S]*?)if \\(typeof showDraftIndicator[\\s\\S]*?\\}\\}(.*?)/,
        replacement: "success: function (response) { $1 window.handleValidationSuccess(response, 'step-guarantor'); }$2"
    },
    {
        funcName: 'saveIntroducerData',
        stepId: 'step-introducers',
        match: /success: function \\(response\\) \\{[\\s]*if \\(response\\.success\\)\\s*showDraftIndicator\\(\\);[\\s]*\\}/,
        replacement: "success: function (response) { if (response.success) window.handleValidationSuccess(response, 'step-introducers'); },\\n                        error: function(xhr) { window.handleValidationErrors(xhr, 'step-introducers'); }"
    },
    {
        funcName: 'saveVehicleData',
        stepId: 'step-vehicle',
        match: /success: function \\(response\\) \\{[\\s]*if \\(response\\.success\\)\\s*showDraftIndicator\\(\\);[\\s]*\\}/,
        replacement: "success: function (response) { if (response.success) window.handleValidationSuccess(response, 'step-vehicle'); },\\n                        error: function(xhr) { window.handleValidationErrors(xhr, 'step-vehicle'); }"
    },
    {
        funcName: 'saveInsuranceData',
        stepId: 'step-insurance',
        match: /success: function \\(response\\) \\{[\\s]*if \\(response\\.success\\)\\s*showDraftIndicator\\(\\);[\\s]*\\}/,
        replacement: "success: function (response) { if (response.success) window.handleValidationSuccess(response, 'step-insurance'); },\\n                        error: function(xhr) { window.handleValidationErrors(xhr, 'step-insurance'); }"
    },
    {
        funcName: 'saveProductData',
        stepId: 'step-product',
        match: /success: function \\(response\\) \\{[\\s]*if \\(response\\.success\\)\\s*showDraftIndicator\\(\\);[\\s]*\\}/,
        replacement: "success: function (response) { if (response.success) window.handleValidationSuccess(response, 'step-product'); },\\n                        error: function(xhr) { window.handleValidationErrors(xhr, 'step-product'); }"
    },
    {
        funcName: 'savePdcSecurityData',
        stepId: 'step-pdc',
        match: /success: function \\(response\\) \\{[\\s]*if \\(response\\.success\\)\\s*showDraftIndicator\\(\\);[\\s]*\\}/,
        replacement: "success: function (response) { if (response.success) window.handleValidationSuccess(response, 'step-pdc'); },\\n                        error: function(xhr) { window.handleValidationErrors(xhr, 'step-pdc'); }"
    },
    {
        funcName: 'saveChequeData',
        stepId: 'step-cheque',
        match: /success: function \\(response\\) \\{[\\s]*if \\(response\\.success\\)\\s*showDraftIndicator\\(\\);[\\s]*\\},/,
        replacement: "success: function (response) { if (response.success) window.handleValidationSuccess(response, 'step-cheque'); },"
    },
    {
        funcName: 'saveCrDocsData',
        stepId: 'step-docs',
        match: /success: function \\(response\\) \\{[\\s]*if \\(response\\.success\\)\\s*showDraftIndicator\\(\\);[\\s]*\\}/,
        replacement: "success: function (response) { if (response.success) window.handleValidationSuccess(response, 'step-docs'); },\\n                        error: function(xhr) { window.handleValidationErrors(xhr, 'step-docs'); }"
    }
];

// Let's replace each ajax body carefully based on chunks.
for (const rep of replacers) {
    const startIndex = content.indexOf('window.' + rep.funcName + ' = function');
    if (startIndex !== -1) {
        let nextFuncIndex = content.indexOf('window.save', startIndex + 50);
        if (nextFuncIndex === -1) nextFuncIndex = content.indexOf('// ---', startIndex + 50);
        if (nextFuncIndex === -1) nextFuncIndex = startIndex + 2000;
        
        let chunk = content.substring(startIndex, nextFuncIndex);
        
        chunk = chunk.replace(rep.match, rep.replacement);
        
        if (rep.funcName === 'saveChequeData') {
           chunk = chunk.replace(/error: function \\(xhr\\) \\{[\\s\\S]*?console\\.error[\\s\\S]*?\\}/, "error: function (xhr) { console.error('Cheque save error:', xhr.responseJSON); window.handleValidationErrors(xhr, 'step-cheque'); }");
        }
        
        if (rep.funcName === 'saveGuarantorData') {
            chunk = chunk.replace(/error: function \\(xhr\\) \\{[\\s\\S]*?console\\.error[\\s\\S]*?\\}/, "error: function (xhr) { console.error('Failed to save guarantor data:', xhr.responseText); window.handleValidationErrors(xhr, 'step-guarantor'); }");
        }

        content = content.substring(0, startIndex) + chunk + content.substring(nextFuncIndex);
    }
}

fs.writeFileSync(filePath, content);
console.log("Updated HTTP requests in JS.");
