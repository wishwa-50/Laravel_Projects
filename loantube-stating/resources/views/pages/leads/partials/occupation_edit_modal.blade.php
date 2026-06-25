<!-- Edit Occupation Modal -->
<div class="modal fade" id="occupationEditModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content shadow-lg border-0 rounded-4">
            <div class="modal-header border-bottom px-4 py-3">
                <h5 class="modal-title fw-bold text-dark">Edit Professional Context</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" id="edit_occu_index">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="edit_occu_type" class="form-label-modern-v2">Engagement Type</label>
                        <select id="edit_occu_type" class="form-select-modern w-100">
                            <option value="Job">Job / Employment</option>
                            <option value="Own Business">Business Ownership</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="edit_occu_designation" class="form-label-modern-v2">Position / Designation</label>
                        <input type="text" id="edit_occu_designation" class="form-control-modern w-100"
                            placeholder="e.g. Project Manager">
                    </div>
                    <div class="col-md-6">
                        <label for="edit_occu_income" class="form-label-modern-v2">Net Monthly Income</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted"
                                style="border-color: #d1d5db; padding: 0.625rem 0.875rem;">Rs.</span>
                            <input type="number" step="0.01" id="edit_occu_income"
                                class="form-control-modern border-start-0 w-100"
                                style="flex: 1; border-top-left-radius: 0; border-bottom-left-radius: 0;"
                                placeholder="0.00">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label-modern-v2">Start Date</label>
                        <input type="text" id="edit_occu_from" class="form-control-modern flatpickr-input w-100"
                            placeholder="Commencement">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label-modern-v2">End Date</label>
                        <input type="text" id="edit_occu_to" class="form-control-modern flatpickr-input w-100"
                            placeholder="Present">
                    </div>

                    <!-- Business Specific Fields -->
                    <div class="col-12 edit-business-only" style="display: none;">
                        <div class="row g-3 border-top pt-3">
                            <div class="col-md-4">
                                <label class="form-label-modern-v2">Business Registration</label>
                                <input type="text" id="edit_occu_br_no" class="form-control-modern w-100"
                                    placeholder="BR Number">
                            </div>
                            <div class="col-md-4">
                                <label for="edit_business_category_id" class="form-label-modern-v2">Business
                                    Category</label>
                                <select id="edit_business_category_id" class="form-select-modern w-100">
                                    <option value="">Select Category</option>
                                    @foreach($businessCategories ?? [] as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 d-flex align-items-center pt-4">
                                <div class="form-check d-flex align-items-center gap-2 mb-0">
                                    <input class="form-check-input mt-0" type="checkbox"
                                        id="edit_occu_owns_bank_account" value="1"
                                        style="width: 1.25rem; height: 1.25rem;">
                                    <label class="form-check-label form-label-modern-v2 m-0"
                                        for="edit_occu_owns_bank_account">Owns Bank A/C</label>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label-modern-v2">Business Premises Address</label>
                                <input type="text" id="edit_bus_address_line_1" class="form-control-modern w-100"
                                    placeholder="Business Address">
                            </div>

                            <div class="col-md-6">
                                <label for="edit_bus_province" class="form-label-modern-v2">Province</label>
                                <select id="edit_bus_province" class="form-select-modern">
                                    <option value="">Select Province</option>
                                    @if(isset($provinces) && count($provinces) > 0)
                                        @foreach($provinces as $p)
                                            <option value="{{ $p['id'] }}">{{ $p['name_en'] }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_bus_city" class="form-label-modern-v2">City</label>
                                <select id="edit_bus_city" class="form-select-modern">
                                    <option value="">Select City / Town</option>
                                    @if(isset($cities) && count($cities) > 0)
                                        @foreach($cities as $city)
                                            <option value="{{ $city['id'] }}">{{ $city['name_en'] }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label-modern-v2">Business Contact No</label>
                                <input type="text" id="edit_occu_contact_no" class="form-control-modern w-100"
                                    placeholder="Contact Number">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label-modern-v2">Business Email</label>
                                <input type="email" id="edit_occu_email" class="form-control-modern w-100"
                                    placeholder="Email Address">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label-modern-v2">Started Year</label>
                                <input type="number" id="edit_occu_business_started_year"
                                    class="form-control-modern w-100" placeholder="YYYY">
                            </div>

                            <div class="col-12 mt-3 border-top pt-3">
                                <label
                                    class="form-label-modern-v2 d-flex justify-content-between align-items-center mb-2">
                                    <span>Map Coordinates (Latitude & Longitude)</span>
                                    <div class="d-flex gap-2">
                                        <button type="button"
                                            class="btn btn-sm btn-modern-light py-1 px-3 d-flex align-items-center gap-2"
                                            style="font-size: 0.75rem" id="btn_get_current_loc_edit_bus">
                                            <i class="bi bi-geo-alt text-primary"></i> Current Location
                                        </button>
                                    </div>
                                </label>
                                <div id="location_map_edit_bus"
                                    style="height: 200px; width: 100%; border-radius: 12px; border: 1px solid #e5e7eb; margin-bottom: 20px; overflow: hidden;">
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label-modern-v2">Latitude</label>
                                        <input type="text" id="edit_bus_latitude" class="form-control-modern bg-light"
                                            placeholder="e.g. 6.9271">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label-modern-v2">Longitude</label>
                                        <input type="text" id="edit_bus_longitude" class="form-control-modern bg-light"
                                            placeholder="e.g. 79.8612">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top px-4 py-3">
                <button type="button" class="btn btn-modern-light px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-modern-primary px-4" id="saveEditOccupationBtn">Save
                    Changes</button>
            </div>
        </div>
    </div>
</div>