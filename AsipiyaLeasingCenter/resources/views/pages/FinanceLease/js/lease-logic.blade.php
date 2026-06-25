<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Inject Data from Blade
        window.productsData = @json($products ?? []);
        window.collectionDays = @json($collectionDays ?? []);
        window.maxInstalmentDays = @json($maxInstalmentDays ?? []);
        window.maximumLoansForCustomer = @json($maximumLoansForCustomer ?? 1);
        window.introducersData = @json($introducers ?? []);
        window.banksData = @json($banks ?? []);

        // Step Sequence for Footer Navigation
        const stepSequence = [
            'content-customer',
            'content-introducers',
            'content-vehicle',
            'content-insurance',
            'content-product',
            'content-guarantor',
            'content-pdc',
            'content-cheque',
            'content-docs'
        ];

        const stepTitles = [
            'About Customer',
            'Introducers',
            'Vehicle Asset',
            'Insurance',
            'Lease Details',
            'Guarantors',
            'PDC Security',
            'Cheque Define',
            'CR & Docs'
        ];

        // ── Navigation Logic ─────────────────────────────────────────────────────
        window.openStep = function (stepId) {
            // Hide all sections
            document.querySelectorAll('.step-content-section').forEach(section => {
                section.classList.remove('active');
            });
            // Show target section
            const targetSection = document.getElementById(stepId);
            if (targetSection) targetSection.classList.add('active');

            // Update sidebar/header steps
            document.querySelectorAll('.step-card').forEach(card => {
                card.classList.remove('active');
                if (card.dataset.step === stepId || card.getAttribute('onclick')?.includes(stepId)) {
                    card.classList.add('active');
                }
            });

            // Update Footer
            if (typeof window.updateNavigationFooter === 'function') {
                window.updateNavigationFooter(stepId);
            }

            // Specific logic for certain steps
            if (stepId === 'content-docs' && typeof window.populateCrDocsAction === 'function') {
                window.populateCrDocsAction();
            }

            // Sync top stepper if on drafts page or modal
            const stepperItem = document.querySelector(`.stepper-item[onclick*="${stepId}"]`);
            if (stepperItem) {
                document.querySelectorAll('.stepper-item').forEach(el => el.classList.remove('active'));
                stepperItem.classList.add('active');
            }
        };

        window.updateNavigationFooter = function (targetId) {
            const currentIndex = stepSequence.indexOf(targetId);
            const prevBtn = document.getElementById('footer-prev-btn');
            const nextBtn = document.getElementById('footer-next-btn');
            const indicator = document.getElementById('footer-step-indicator');

            if (currentIndex === -1 || !prevBtn || !nextBtn) return;

            if (indicator) indicator.innerText = `Step ${currentIndex + 1} of ${stepSequence.length}: ${stepTitles[currentIndex]}`;

            prevBtn.style.setProperty('display', currentIndex === 0 ? 'none' : 'block', 'important');

            if (currentIndex === stepSequence.length - 1) {
                nextBtn.innerHTML = 'Submit Application <i class="bi bi-check2-circle ms-2"></i>';
            } else {
                nextBtn.innerHTML = 'Save & Next <i class="bi bi-arrow-right ms-2"></i>';
            }
        };

        window.handleFooterNext = function () {
            const activeSection = document.querySelector('.step-content-section.active');
            if (!activeSection) return;

            const currentIndex = stepSequence.indexOf(activeSection.id);
            if (currentIndex === stepSequence.length - 1) {
                const submitBtn = document.querySelector('button[form="loan-form"][type="submit"]');
                if (submitBtn) submitBtn.click();
                else document.getElementById('loan-form').submit();
            } else if (currentIndex >= 0) {
                window.openStep(stepSequence[currentIndex + 1]);
            }
        };

        window.handleFooterPrev = function () {
            const activeSection = document.querySelector('.step-content-section.active');
            if (!activeSection) return;

            const currentIndex = stepSequence.indexOf(activeSection.id);
            if (currentIndex > 0) {
                window.openStep(stepSequence[currentIndex - 1]);
            }
        };

        // ── Validation Handlers ──────────────────────────────────────────────────
        window.handleValidationErrors = function (xhr, stepId = null) {
            const response = xhr.responseJSON;
            const errors = response?.errors || {};
            
            // Clear existing errors
            $('.invalid-feedback').remove();
            $('.is-invalid').removeClass('is-invalid');

            Object.keys(errors).forEach(key => {
                const input = $(`[name="${key}"]`);
                if (input.length) {
                    input.addClass('is-invalid');
                    input.after(`<div class="invalid-feedback">${errors[key][0]}</div>`);
                }
            });

            if (stepId) {
                const stepCard = document.querySelector(`.step-card[onclick*="${stepId}"]`);
                if (stepCard) stepCard.classList.add('step-orange');
            }
        };

        window.handleValidationSuccess = function (response, stepId) {
            const stepCard = document.querySelector(`.step-card[onclick*="${stepId}"]`);
            if (stepCard) {
                stepCard.classList.remove('step-orange');
                stepCard.classList.add('step-green');
            }
            showDraftIndicator();
        };

        // ── AJAX Save Handlers ───────────────────────────────────────────────────
        window.saveCustomerData = function (formData) {
            const leasingId = $('#customer_leasing_id').val();
            if (leasingId && !formData.has('id')) {
                formData.append('id', leasingId);
            }

            $.ajax({
                url: "{{ route('finance-lease.save-customer') }}",
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function (response) {
                    if (response.success) {
                        if (!document.getElementById('customer_leasing_id')) {
                            $('<input>').attr({
                                type: 'hidden',
                                id: 'customer_leasing_id',
                                name: 'customer_leasing_id',
                                value: response.id
                            }).appendTo('#loan-form');
                        } else {
                            $('#customer_leasing_id').val(response.id);
                        }
                        $('#pdc_customer_leasing_loan_no').val(response.loan_no);
                        window.handleValidationSuccess(response, 'content-customer');

                        const newUrl = response.url;
                        if (newUrl && window.location.href !== newUrl && !window.location.href.includes('drafts')) {
                            window.history.pushState({ path: newUrl }, '', newUrl);
                        }
                    }
                },
                error: function (xhr) {
                    window.handleValidationErrors(xhr, 'content-customer');
                }
            });
            return formData;
        };

        window.saveGuarantorData = function (form) {
            const customerLeasingId = $('#customer_leasing_id').val();
            if (!customerLeasingId) return;

            const activeTab = document.querySelector('#guarantor-tabs .nav-link.active');
            if (!activeTab) return;

            const match = activeTab.id.match(/g(\d+)-tab/);
            if (!match) return;
            const guarantorId = match[1];

            const gFormData = new FormData();
            gFormData.append('customer_leasing_id', customerLeasingId);
            gFormData.append('guarantor_index', guarantorId);

            const customerId = $(`[name="guarantors[${guarantorId}][customer_id]"]`).val();
            const type = $(`[name="guarantors[${guarantorId}][type]"]`).val();

            if (!customerId) return;

            gFormData.append('customer_id', customerId);
            gFormData.append('type', type);

            $.ajax({
                url: "{{ route('finance-lease.save-guarantor') }}",
                method: "POST",
                data: gFormData,
                processData: false,
                contentType: false,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function (response) {
                    if (response.success) {
                        window.handleValidationSuccess(response, 'content-guarantor');
                    }
                },
                error: function (xhr) {
                    window.handleValidationErrors(xhr, 'content-guarantor');
                }
            });
        };

        window.saveIntroducerData = function (formData) {
            const customerLeasingId = $('#customer_leasing_id').val();
            if (customerLeasingId) {
                if (!formData.has('customer_leasing_id')) formData.append('customer_leasing_id', customerLeasingId);
                $.ajax({
                    url: "{{ route('finance-lease.save-introducer') }}",
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function (response) {
                        if (response.success) window.handleValidationSuccess(response, 'content-introducers');
                    },
                    error: function (xhr) {
                        window.handleValidationErrors(xhr, 'content-introducers');
                    }
                });
            }
            return formData;
        };

        window.saveVehicleData = function (formData) {
            const customerLeasingId = $('#customer_leasing_id').val();
            if (customerLeasingId) {
                if (!formData.has('customer_leasing_id')) formData.append('customer_leasing_id', customerLeasingId);
                $.ajax({
                    url: "{{ route('finance-lease.save-vehicle') }}",
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function (response) {
                        if (response.success) window.handleValidationSuccess(response, 'content-vehicle');
                    },
                    error: function (xhr) {
                        window.handleValidationErrors(xhr, 'content-vehicle');
                    }
                });
            }
            return formData;
        };

        window.saveInsuranceData = function (formData) {
            const customerLeasingId = $('#customer_leasing_id').val();
            if (customerLeasingId) {
                if (!formData.has('customer_leasing_id')) formData.append('customer_leasing_id', customerLeasingId);
                $.ajax({
                    url: "{{ route('finance-lease.save-insurance') }}",
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function (response) {
                        if (response.success) window.handleValidationSuccess(response, 'content-insurance');
                    },
                    error: function (xhr) {
                        window.handleValidationErrors(xhr, 'content-insurance');
                    }
                });
            }
            return formData;
        };

        window.saveProductData = function (formData) {
            const customerLeasingId = $('#customer_leasing_id').val();
            if (customerLeasingId) {
                if (!formData.has('customer_leasing_id')) formData.append('customer_leasing_id', customerLeasingId);
                $.ajax({
                    url: "{{ route('finance-lease.save-product') }}",
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function (response) {
                        if (response.success) window.handleValidationSuccess(response, 'content-product');
                    },
                    error: function (xhr) {
                        window.handleValidationErrors(xhr, 'content-product');
                    }
                });
            }
            return formData;
        };

        window.savePdcSecurityData = function (formData) {
            const customerLeasingId = $('#customer_leasing_id').val();
            if (customerLeasingId) {
                if (!formData.has('customer_leasing_id')) formData.append('customer_leasing_id', customerLeasingId);
                $.ajax({
                    url: "{{ route('finance-lease.save-pdc') }}",
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function (response) {
                        if (response.success) window.handleValidationSuccess(response, 'content-pdc');
                    },
                    error: function (xhr) {
                        window.handleValidationErrors(xhr, 'content-pdc');
                    }
                });
            }
            return formData;
        };

        window.saveChequeData = function (formData) {
            const customerLeasingId = $('#customer_leasing_id').val();
            if (!customerLeasingId) return formData;

            const items = [];
            document.querySelectorAll('#cheque-rows-body tr').forEach(row => {
                const item = {};
                row.querySelectorAll('[data-field]').forEach(inp => {
                    item[inp.getAttribute('data-field')] = inp.value || null;
                });
                items.push(item);
            });

            const payload = {
                customer_leasing_id: customerLeasingId,
                title: document.getElementById('cheque_title')?.value || null,
                total_amount: document.getElementById('cheque_total_amount')?.value || null,
                balance_amount: document.getElementById('cheque_balance_amount')?.value || null,
                items: items,
                _token: $('meta[name="csrf-token"]').attr('content'),
            };

            $.ajax({
                url: "{{ route('finance-lease.save-cheque') }}",
                method: "POST",
                data: JSON.stringify(payload),
                contentType: "application/json",
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function (response) {
                    if (response.success) window.handleValidationSuccess(response, 'content-cheque');
                },
                error: function (xhr) {
                    window.handleValidationErrors(xhr, 'content-cheque');
                }
            });
            return formData;
        };

        window.saveCrDocsData = function (formData) {
            const customerLeasingId = $('#customer_leasing_id').val();
            if (!customerLeasingId) return formData;

            if (!formData.has('customer_leasing_id')) formData.append('customer_leasing_id', customerLeasingId);

            if (!formData.has('cr_document_metadata')) {
                const metadata = {
                    duplicate_key: $('#docs_duplicate_key').val()
                };
                formData.append('cr_document_metadata', JSON.stringify(metadata));
            }

            const fileInput = document.getElementById('cr_upload_input');
            if (fileInput && fileInput.files.length > 0 && !formData.has('cr_document_url')) {
                formData.append('cr_document_url', fileInput.files[0]);
            }

            $.ajax({
                url: "{{ route('finance-lease.save-crdocs') }}",
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function (response) {
                    if (response.success) window.handleValidationSuccess(response, 'content-docs');
                },
                error: function (xhr) {
                    window.handleValidationErrors(xhr, 'content-docs');
                }
            });
            return formData;
        };

        // ── Helper UI Functions ──────────────────────────────────────────────────
        function showDraftIndicator() {
            const indicators = ['#draft-indicator', '#draft-indicator-bottom'];
            indicators.forEach(id => {
                const el = document.querySelector(id);
                if (el) {
                    el.classList.remove('d-none');
                    const now = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                    el.innerHTML = `<i class="bi bi-cloud-check me-1"></i> Draft saved at ${now}`;
                }
            });

            setTimeout(() => {
                indicators.forEach(id => {
                    const el = document.querySelector(id);
                    if (el) el.classList.add('d-none');
                });
            }, 3000);
        }

        window.saveDraft = function () {
            const form = document.getElementById('loan-form');
            if (!form) return;

            const activeSection = document.querySelector('.step-content-section.active');
            if (!activeSection) return;

            const activeTabId = activeSection.id;
            let formData = new FormData(form);

            switch (activeTabId) {
                case 'content-customer': formData = saveCustomerData(formData); break;
                case 'content-guarantor': saveGuarantorData(form); break;
                case 'content-introducers': formData = saveIntroducerData(formData); break;
                case 'content-vehicle': formData = saveVehicleData(formData); break;
                case 'content-insurance': formData = saveInsuranceData(formData); break;
                case 'content-product': formData = saveProductData(formData); break;
                case 'content-pdc': formData = savePdcSecurityData(formData); break;
                case 'content-cheque': formData = saveChequeData(formData); break;
                case 'content-docs': formData = saveCrDocsData(formData); break;
            }
        };

        // ── Initialization Logic ─────────────────────────────────────────────────
        // Initialize common Select2s
        $('.select2').each(function () {
            $(this).select2({
                placeholder: $(this).data('placeholder'),
                allowClear: true,
                width: '100%',
                dropdownParent: $(this).closest('.modal').length ? $(this).closest('.modal') : null
            });
        });

        // Initialize Flatpickr
        if (typeof flatpickr !== "undefined") {
            flatpickr(".datepicker", { dateFormat: "Y-m-d", allowInput: true });
            flatpickr(".year-picker", { dateFormat: "Y", allowInput: true, altInput: true, altFormat: "Y" });
        }

        // --- Cheque Row Helpers ---
        let chequeRowCount = 0;
        window.addChequeRow = function (item = null) {
            chequeRowCount++;
            const tbody = document.getElementById('cheque-rows-body');
            const emptyNote = document.getElementById('cheque-rows-empty');
            if (emptyNote) emptyNote.classList.add('d-none');

            const tr = document.createElement('tr');
            tr.setAttribute('data-cheque-row', chequeRowCount);

            let bankOptions = '<option value="">Select Bank</option>';
            if (window.banksData && Array.isArray(window.banksData)) {
                window.banksData.forEach(bank => {
                    const code = bank.code;
                    const name = bank.name;
                    const selected = (item && item.bank_name == code) ? 'selected' : '';
                    bankOptions += `<option value="${code}" ${selected}>${name} (${code})</option>`;
                });
            }

            const instructionOptions = ['A/C Payee only', 'A/C payee crossing canceled only', 'cash cheque', 'not negotiable', 'out dated cheques', 'open cheque', 'post dated cheque']
                .map(opt => {
                    const selected = (item && item.instructions == opt) ? 'selected' : '';
                    return `<option value="${opt}" ${selected}>${opt}</option>`;
                }).join('');

            tr.innerHTML = `
                <td class="text-center fw-bold text-muted small">${chequeRowCount}</td>
                <td><input type="text" class="form-control form-control-sm" name="items[${chequeRowCount - 1}][payee_name]" data-field="payee_name" value="${item ? (item.payee_name || '') : ''}"></td>
                <td><input type="text" class="form-control form-control-sm" name="items[${chequeRowCount - 1}][nic_br_no]" data-field="nic_br_no" value="${item ? (item.nic_br_no || '') : ''}"></td>
                <td><select class="form-select form-select-sm" name="items[${chequeRowCount - 1}][instructions]" data-field="instructions">${instructionOptions}</select></td>
                <td><input type="number" step="0.01" class="form-control form-control-sm cheque-payment-amount" name="items[${chequeRowCount - 1}][payment_amount]" data-field="payment_amount" oninput="recomputeChequeTotal()" value="${item ? (item.payment_amount || '') : ''}"></td>
                <td><select class="form-select form-select-sm select2-bank" name="items[${chequeRowCount - 1}][bank_name]" data-field="bank_name" onchange="loadBranches(this)">${bankOptions}</select></td>
                <td><select class="form-select form-select-sm select2-branch" name="items[${chequeRowCount - 1}][branch_name]" data-field="branch_name"><option value="">Select Branch</option></select></td>
                <td><input type="text" class="form-control form-control-sm" name="items[${chequeRowCount - 1}][account_number]" data-field="account_number" value="${item ? (item.account_number || '') : ''}"></td>
                <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteChequeRow(this)"><i class="bi bi-trash"></i></button></td>
            `;
            tbody.appendChild(tr);

            if (item && item.bank_name) {
                window.loadBranchesForDraft(tr.querySelector('.select2-bank'), item.branch_name);
            }
        };

        window.loadBranches = function (bankSelect) {
            const bankCode = bankSelect.value;
            const branchSelect = $(bankSelect).closest('tr').find('.select2-branch');
            branchSelect.empty().append('<option value="">Loading...</option>');
            if (!bankCode) return;
            $.ajax({
                url: `/lk-live/banks/${bankCode}/branches`,
                method: 'GET',
                success: function (response) {
                    branchSelect.empty().append('<option value="">Select Branch</option>');
                    if (response.results) {
                        response.results.forEach(branch => branchSelect.append(new Option(branch.text, branch.id)));
                    }
                }
            });
        };

        window.loadBranchesForDraft = function (bankSelect, selectedBranchCode) {
            const bankCode = bankSelect.value;
            const branchSelect = $(bankSelect).closest('tr').find('.select2-branch');
            if (!bankCode) return;
            $.ajax({
                url: `/lk-live/banks/${bankCode}/branches`,
                method: 'GET',
                success: function (response) {
                    branchSelect.empty().append('<option value="">Select Branch</option>');
                    if (response.results) {
                        response.results.forEach(branch => {
                            const selected = (branch.id == selectedBranchCode) ? 'selected' : '';
                            branchSelect.append(`<option value="${branch.id}" ${selected}>${branch.text}</option>`);
                        });
                    }
                }
            });
        };

        window.recomputeChequeTotal = function () {
            let total = 0;
            document.querySelectorAll('.cheque-payment-amount').forEach(inp => total += parseFloat(inp.value) || 0);
            const facilityAmount = parseFloat($('#cheque_facility_amount').val().replace(/,/g, '')) || 0;
            const balance = facilityAmount - total;
            document.getElementById('cheque_total_amount').value = total.toFixed(2);
            const balanceField = document.getElementById('cheque_balance_amount');
            if (balanceField) {
                balanceField.value = balance.toFixed(2);
                balance < 0 ? balanceField.classList.add('text-danger') : balanceField.classList.remove('text-danger');
            }
        };

        // ── Main Submission Logic ────────────────────────────────────────────────
        const loanForm = document.getElementById('loan-form');
        if (loanForm) {
            $(loanForm).on('submit', function (e) {
                e.preventDefault();
                const $form = $(this);
                const submitBtn = $form.find('button[type="submit"]');
                const originalBtnHtml = submitBtn.html();

                submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Submitting...');

                const formData = new FormData(this);
                if (!formData.has('customer_leasing_id')) formData.append('customer_leasing_id', $('#customer_leasing_id').val());

                $.ajax({
                    url: $form.attr('action'),
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function (response) {
                        if (response.success) {
                            Swal.fire({ icon: 'success', title: 'Submitted', text: response.message })
                            .then(() => window.location.href = "{{ route('finance-leases.drafts') }}");
                        } else {
                            Swal.fire('Error', response.message, 'error');
                            submitBtn.prop('disabled', false).html(originalBtnHtml);
                        }
                    },
                    error: function (xhr) {
                        submitBtn.prop('disabled', false).html(originalBtnHtml);
                        window.handleValidationErrors(xhr);
                        Swal.fire('Validation Error', 'Check the form for errors.', 'warning');
                    }
                });
            });
        }

        // Sync values between Asset and Product tabs
        const _syncInputs = () => {
            const pairs = [
                ['input[name="market_value"]', '#product_market_value'],
                ['input[name="forced_sale_value"]', '#product_forced_sale_value']
            ];
            pairs.forEach(([src, dest]) => {
                $(src).on('input', function() { $(dest).val($(this).val()); });
            });
        };
        _syncInputs();

        // ── Form Calculation Logic ───────────────────────────────────────────────
        window.runLeasingCalculation = function () {
            const data = {
                market_value: $('input[name="market_value"]').val(),
                ltv: $('input[name="ltv"]').val(),
                interest_rate: $('input[name="interest_rate"]').val(),
                period: $('select[name="period"]').val(),
                product_id: $('select[name="product_id"]').val(),
                product_item_id: $('select[name="product_item_id"]').val(),
                disbursement_charges: $('#lc_disbursement_total').text(),
                first_inst_charges: $('#lc_first_inst_total').text(),
                per_inst_charges: $('#lc_per_inst_total').text(),
                _token: $('meta[name="csrf-token"]').attr('content')
            };

            if (!data.market_value || !data.ltv || !data.interest_rate || !data.period) return;

            $.ajax({
                url: "{{ route('finance-lease.calculate-summary') }}",
                method: 'GET',
                data: data,
                success: function (res) {
                    $('#summary_capital').text(res.facility_amount + ' LKR');
                    $('#summary_interest').text(res.interest + ' LKR');
                    $('#summary_subtotal').text(res.total_payable + ' LKR');
                    $('#summary_installment').text(res.installment + ' LKR');
                    $('input[name="facility_amount"]').val(res.facility_amount.replace(/,/g, ''));
                }
            });
        };

        $(document).on('input change', 'input[name="market_value"], input[name="ltv"], input[name="interest_rate"], select[name="period"]', runLeasingCalculation);

    });
</script>
