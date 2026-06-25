@extends('layouts.master')
@section('title')
    Yard Process
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Leasing
        @endslot
        @slot('li_2')
            Operation
        @endslot
        @slot('title')
            Yard Process
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="yardProcessModal">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="yardProcessTitle">Add Facility to Yard</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('leasing.yard_process.store') }}"
                        enctype="multipart/form-data">
                        @csrf
                        <div id="transfer_holder">
                            <fieldset>
                                <legend class="text-center">Release Details</legend>
                                <hr>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="message-text" class="col-form-label">Release Reason <span
                                                    class="text-danger">*</span>:</label>
                                            <select name="release_status" id="release_status"
                                                class="form-control js-select2">
                                                <option value=""> Search Or Choose</option>
                                                <option value="settle_pending"> Settled</option>
                                                <option value="transfer_pending"> Transfer To Another</option>
                                                <option value="auction_pending"> Auction</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6" id="auction_company_holder">
                                        <div class="form-group">
                                            <label for="message-text" class="col-form-label">Auction Company <span
                                                    class="text-danger">*</span>:</label>
                                            <select name="auction_company_id" id="auction_company" class="form-control ">
                                                <option value=""> Search Or Choose</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6" id="auction_mobile_holder">
                                        <div class="form-group">
                                            <label for="message-text" class="col-form-label">Auction Company Phone<span class="text-danger">*</span>:</label>
                                            <input type="text" class="form-control" id="auction_mobile" name="auction_phone" placeholder="Auction Mobile" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6" id="auction_address_holder">
                                        <div class="form-group">
                                            <label for="message-text" class="col-form-label">Auction Functioning Address
                                                <span class="text-danger">*</span> :</label>
                                            <textarea name="auction_address" class="form-control" id="auction_address"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6" id="auction_location_holder">
                                        <div class="form-group">
                                            <label for="message-text" class="col-form-label">Auction Functioning Location
                                                <span class="text-danger">*</span> :</label>
                                            <textarea name="auction_location" class="form-control" id="auction_location" maxlength="500"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                        <fieldset>
                            <legend class="text-center">Facility & Yard Details</legend>
                            <hr>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Facility Code <span
                                                class="text-danger">*</span>:</label>
                                        <input type="text" class="form-control" name="facility_code" id="facility_code"
                                            placeholder="Facility Code">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Vehicle Registered No. <span
                                                class="text-danger">*</span>:</label>
                                        <input type="text" class="form-control" name="registered_no" id="registered_no"
                                            placeholder="Vehicle Registered No." readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Customer Code <span
                                                class="text-danger">*</span>:</label>
                                        <input type="text" class="form-control" name="customer_code" id="customer_code"
                                            placeholder="Customer Code " readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Customer <span
                                                class="text-danger">*</span>:</label>
                                        <input type="text" class="form-control" name="customer" id="customer"
                                            placeholder="Customer Name " readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Customer NIC. <span
                                                class="text-danger">*</span>:</label>
                                        <input type="text" class="form-control" name="customer_nic" id="customer_nic"
                                            placeholder="Customer NIC." readonly>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Chassis No. <span
                                                class="text-danger">*</span>:</label>
                                        <input type="text" class="form-control" name="chassis_no" id="chassis_no"
                                            placeholder="Chassis No." readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="yard_id" class="col-form-label">Yard <span
                                                class="text-danger">*</span>
                                            :</label>
                                        <select name="yard_id" id="yard_id" class="form-control js-select2">
                                            <option value="">Choose</option>
                                            @foreach ($yards ?? [] as $yard)
                                                <option value="{{ $yard->id }}">{{ $yard->name ?? '-' }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </fieldset>
                        <fieldset>
                            <legend class="text-center">Vehicle Check List</legend>
                            <hr>
                            <div class="row">
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="key">
                                        Vehicle Key <span class="text-danger">*</span>:
                                    </label>
                                    <div class="">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[key]"
                                                id="key_yes" value="1">
                                            <label class="form-check-label" for="key_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[key]"
                                                id="key_no" value="0" checked>
                                            <label class="form-check-label" for="key_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="key_remark"
                                            name="checklist[key_remark]" placeholder="Remark">
                                    </div>
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="insurance">
                                        Vehicle Insurance <span class="text-danger">*</span>:
                                    </label>
                                    <div class="">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[insurance]"
                                                id="insurance_yes" value="1">
                                            <label class="form-check-label" for="insurance_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[insurance]"
                                                id="insurance_no" value="0" checked>
                                            <label class="form-check-label" for="insurance_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="insurance_remark"
                                            name="checklist[insurance_remark]" placeholder="Remark">
                                    </div>
                                </div>
                            </div>
                            <legend class="h6 mt-3">Electronic Lights</legend>
                            <hr>
                            <div class="row">
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="hood_lamp_yes">
                                        Hood Lamp <span class="text-danger">*</span>:
                                    </label>
                                    <div class="">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[hood_lamp]"
                                                id="hood_lamp_yes" value="1">
                                            <label class="form-check-label" for="hood_lamp_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[hood_lamp]"
                                                id="hood_lamp_no" value="0" checked>
                                            <label class="form-check-label" for="hood_lamp_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="hood_lamp_remark"
                                            name="checklist[hood_lamp_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="side_lamps_yes">
                                        Side Lamp <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[side_lamps]"
                                                id="side_lamps_yes" value="1">
                                            <label class="form-check-label" for="side_lamps_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[side_lamps]"
                                                id="side_lamps_no" value="0" checked>
                                            <label class="form-check-label" for="side_lamps_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="side_lamps_remark"
                                            name="checklist[side_lamps_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="indicator_lamps_yes">
                                        Indicators Lamps <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[indicator_lamps]" id="indicator_lamps_yes"
                                                value="1">
                                            <label class="form-check-label" for="indicator_lamps_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[indicator_lamps]" id="indicator_lamps_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="indicator_lamps_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="indicator_lamps_remark"
                                            name="checklist[indicator_lamps_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="tail_lamp_yes">
                                        Tail lamp <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[tail_lamp]"
                                                id="tail_lamp_yes" value="1">
                                            <label class="form-check-label" for="tail_lamp_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[tail_lamp]"
                                                id="tail_lamp_no" value="0" checked>
                                            <label class="form-check-label" for="tail_lamp_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="tail_lamp_remark"
                                            name="checklist[tail_lamp_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="parking_signals_yes">
                                        Parking Signal Lamps <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[parking_signals]" id="parking_signals_yes"
                                                value="1">
                                            <label class="form-check-label" for="parking_signals_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[parking_signals]" id="parking_signals_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="parking_signals_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="parking_signals_remark"
                                            name="checklist[parking_signals_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="number_plate_light_yes">
                                        Number Plate Light <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[number_plate_light]" id="number_plate_light_yes"
                                                value="1">
                                            <label class="form-check-label" for="number_plate_light_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[number_plate_light]" id="number_plate_light_no"
                                                value="0" checked>
                                            <label class="form-check-label"
                                                for="number_plate_light_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="number_plate_light_remark"
                                            name="checklist[number_plate_light_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="dashboard_lights_yes">
                                        Dashboard Lights <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[dashboard_lights]" id="dashboard_lights_yes"
                                                value="1">
                                            <label class="form-check-label" for="dashboard_lights_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[dashboard_lights]" id="dashboard_lights_no"
                                                value="0" checked>
                                            <label class="form-check-label" for="dashboard_lights_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="dashboard_lights_remark"
                                            name="checklist[dashboard_lights_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="fog_lamps_yes">
                                        Fog Lamps <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[fog_lamps]"
                                                id="fog_lamps_yes" value="1">
                                            <label class="form-check-label" for="fog_lamps_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[fog_lamps]"
                                                id="fog_lamps_no" value="0" checked>
                                            <label class="form-check-label" for="fog_lamps_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="fog_lamps_remark"
                                            name="checklist[fog_lamps_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="head_lamps_yes">
                                        Head Lamps <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[head_lamps]"
                                                id="head_lamps_yes" value="1">
                                            <label class="form-check-label" for="head_lamps_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[head_lamps]"
                                                id="head_lamps_no" value="0" checked>
                                            <label class="form-check-label" for="head_lamps_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="head_lamps_remark"
                                            name="checklist[head_lamps_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="extra_brake_lights_yes">
                                        Extra Brake Lights <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[extra_brake_lights]" id="extra_brake_lights_yes"
                                                value="1">
                                            <label class="form-check-label" for="extra_brake_lights_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[extra_brake_lights]" id="extra_brake_lights_no"
                                                value="0" checked>
                                            <label class="form-check-label"
                                                for="extra_brake_lights_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="extra_brake_lights_remark"
                                            name="checklist[extra_brake_lights_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="other_lamps_yes">
                                        Other Lamps <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[other_lamps]"
                                                id="other_lamps_yes" value="1">
                                            <label class="form-check-label" for="other_lamps_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[other_lamps]"
                                                id="other_lamps_no" value="0" checked>
                                            <label class="form-check-label" for="other_lamps_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="other_lamps_remark"
                                            name="checklist[other_lamps_remark]" placeholder="Remark">
                                    </div>
                                </div>

                            </div>

                            <legend class="h6 mt-4">Electronic Devices</legend>
                            <hr>
                            <div class="row">
                                {{-- <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="hood_lamp_yes">
                                        Hood Lamp Availability <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[hood_lamp]"
                                                id="hood_lamp_yes" value="1">
                                            <label class="form-check-label" for="hood_lamp_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[hood_lamp]"
                                                id="hood_lamp_no" value="0" checked>
                                            <label class="form-check-label" for="hood_lamp_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="hood_lamp_remark"
                                            name="checklist[hood_lamp_remark]" placeholder="Remark">
                                    </div>
                                </div> --}}

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="horn_yes">
                                        Horn (Air/ Electronic) <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[horn]"
                                                id="horn_yes" value="1">
                                            <label class="form-check-label" for="horn_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[horn]"
                                                id="horn_no" value="0" checked>
                                            <label class="form-check-label" for="horn_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="horn_remark"
                                            name="checklist[horn_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="radio_gasset_yes">
                                        Radio / Gasset <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[radio_gasset]"
                                                id="radio_gasset_yes" value="1">
                                            <label class="form-check-label" for="radio_gasset_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[radio_gasset]"
                                                id="radio_gasset_no" value="0" checked>
                                            <label class="form-check-label" for="radio_gasset_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="radio_gasset_remark"
                                            name="checklist[radio_gasset_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="cd_player_yes">
                                        CD Player <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[cd_player]"
                                                id="cd_player_yes" value="1">
                                            <label class="form-check-label" for="cd_player_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[cd_player]"
                                                id="cd_player_no" value="0" checked>
                                            <label class="form-check-label" for="cd_player_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="cd_player_remark"
                                            name="checklist[cd_player_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="cd_changer_yes">
                                        CD Changer <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[cd_changer]"
                                                id="cd_changer_yes" value="1">
                                            <label class="form-check-label" for="cd_changer_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[cd_changer]"
                                                id="cd_changer_no" value="0" checked>
                                            <label class="form-check-label" for="cd_changer_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="cd_changer_remark"
                                            name="checklist[cd_changer_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="tv_yes">
                                        Vehicle TV <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[tv]"
                                                id="tv_yes" value="1">
                                            <label class="form-check-label" for="tv_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[tv]"
                                                id="tv_no" value="0" checked>
                                            <label class="form-check-label" for="tv_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="tv_remark"
                                            name="checklist[tv_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="sub_woofer_yes">
                                        Sub Woofer <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[sub_woofer]"
                                                id="sub_woofer_yes" value="1">
                                            <label class="form-check-label" for="sub_woofer_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[sub_woofer]"
                                                id="sub_woofer_no" value="0" checked>
                                            <label class="form-check-label" for="sub_woofer_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="sub_woofer_remark"
                                            name="checklist[sub_woofer_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                {{-- reverse => rivers (nilanka create wrong name! on migrations not me. so i have to use it) --}}
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="rivers_camera_yes">
                                        Reverse Camera <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[rivers_camera]" id="rivers_camera_yes" value="1">
                                            <label class="form-check-label" for="rivers_camera_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[rivers_camera]" id="rivers_camera_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="rivers_camera_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="rivers_camera_remark"
                                            name="checklist[rivers_camera_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="power_antenna_yes">
                                        Power Antenna <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[power_antenna]" id="power_antenna_yes" value="1">
                                            <label class="form-check-label" for="power_antenna_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[power_antenna]" id="power_antenna_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="power_antenna_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="power_antenna_remark"
                                            name="checklist[power_antenna_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="speakers_yes">
                                        Speaker System <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[speakers]"
                                                id="speakers_yes" value="1">
                                            <label class="form-check-label" for="speakers_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[speakers]"
                                                id="speakers_no" value="0" checked>
                                            <label class="form-check-label" for="speakers_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="speakers_remark"
                                            name="checklist[speakers_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="ac_unit_yes">
                                        Steering (Single / Double) <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[ac_unit]"
                                                id="ac_unit_yes" value="1">
                                            <label class="form-check-label" for="ac_unit_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[ac_unit]"
                                                id="ac_unit_no" value="0" checked>
                                            <label class="form-check-label" for="ac_unit_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="ac_unit_remark"
                                            name="checklist[ac_unit_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="cigarette_lighter_yes">
                                        Cigarette Lighter <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[cigarette_lighter]" id="cigarette_lighter_yes"
                                                value="1">
                                            <label class="form-check-label" for="cigarette_lighter_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[cigarette_lighter]" id="cigarette_lighter_no"
                                                value="0" checked>
                                            <label class="form-check-label" for="cigarette_lighter_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="cigarette_lighter_remark"
                                            name="checklist[cigarette_lighter_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="battery_yes">
                                        Battery <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[battery]"
                                                id="battery_yes" value="1">
                                            <label class="form-check-label" for="battery_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[battery]"
                                                id="battery_no" value="0" checked>
                                            <label class="form-check-label" for="battery_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="battery_remark"
                                            name="checklist[battery_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="clock_yes">
                                        Clock <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[clock]"
                                                id="clock_yes" value="1">
                                            <label class="form-check-label" for="clock_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[clock]"
                                                id="clock_no" value="0" checked>
                                            <label class="form-check-label" for="clock_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="clock_remark"
                                            name="checklist[clock_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="cool_boxes_yes">
                                        Cool Boxes <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[cool_boxes]"
                                                id="cool_boxes_yes" value="1">
                                            <label class="form-check-label" for="cool_boxes_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[cool_boxes]"
                                                id="cool_boxes_no" value="0" checked>
                                            <label class="form-check-label" for="cool_boxes_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="cool_boxes_remark"
                                            name="checklist[cool_boxes_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="alternator_yes">
                                        Alternator <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[alternator]"
                                                id="alternator_yes" value="1">
                                            <label class="form-check-label" for="alternator_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[alternator]"
                                                id="alternator_no" value="0" checked>
                                            <label class="form-check-label" for="alternator_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="alternator_remark"
                                            name="checklist[alternator_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="starter_motor_yes">
                                        Starter Motor <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[starter_motor]" id="starter_motor_yes" value="1">
                                            <label class="form-check-label" for="starter_motor_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[starter_motor]" id="starter_motor_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="starter_motor_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="starter_motor_remark"
                                            name="checklist[starter_motor_remark]" placeholder="Remark">
                                    </div>
                                </div>

                            </div>

                            <legend class="h6 mt-4">Wheels</legend>
                            <hr>
                            <div class="row">
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="front_leftside_wheel_yes">
                                        Front Left-Side Wheel <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[front_leftside_wheel]" id="front_leftside_wheel_yes"
                                                value="1">
                                            <label class="form-check-label"
                                                for="front_leftside_wheel_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[front_leftside_wheel]" id="front_leftside_wheel_no"
                                                value="0" checked>
                                            <label class="form-check-label"
                                                for="front_leftside_wheel_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="front_leftside_wheel_remark"
                                            name="checklist[front_leftside_wheel_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="front_rightside_wheel_yes">
                                        Front Right-Side Wheel <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[front_rightside_wheel]" id="front_rightside_wheel_yes"
                                                value="1">
                                            <label class="form-check-label"
                                                for="front_rightside_wheel_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[front_rightside_wheel]" id="front_rightside_wheel_no"
                                                value="0" checked>
                                            <label class="form-check-label"
                                                for="front_rightside_wheel_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="front_rightside_wheel_remark"
                                            name="checklist[front_rightside_wheel_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="rear_leftside_wheel_yes">
                                        Rear Left-Side Wheel <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[rear_leftside_wheel]" id="rear_leftside_wheel_yes"
                                                value="1">
                                            <label class="form-check-label"
                                                for="rear_leftside_wheel_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[rear_leftside_wheel]" id="rear_leftside_wheel_no"
                                                value="0" checked>
                                            <label class="form-check-label"
                                                for="rear_leftside_wheel_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="rear_leftside_wheel_remark"
                                            name="checklist[rear_leftside_wheel_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="rear_rightside_wheel_yes">
                                        Rear Right-Side Wheel <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[rear_rightside_wheel]" id="rear_rightside_wheel_yes"
                                                value="1">
                                            <label class="form-check-label"
                                                for="rear_rightside_wheel_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[rear_rightside_wheel]" id="rear_rightside_wheel_no"
                                                value="0" checked>
                                            <label class="form-check-label"
                                                for="rear_rightside_wheel_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="rear_rightside_wheel_remark"
                                            name="checklist[rear_rightside_wheel_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                {{-- spare wheel => spear wheel (nilanka create wrong name! on migrations not me. so i have to use it) --}}
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="spear_wheel_yes">
                                        Spare Wheel <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[spear_wheel]" id="spear_wheel_yes" value="1">
                                            <label class="form-check-label" for="spear_wheel_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[spear_wheel]" id="spear_wheel_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="spear_wheel_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="spear_wheel_remark"
                                            name="checklist[spear_wheel_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="alloy_wheels_and_caps_yes">
                                        Alloy Wheels / Caps <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[alloy_wheels_and_caps]" id="alloy_wheels_and_caps_yes"
                                                value="1">
                                            <label class="form-check-label"
                                                for="alloy_wheels_and_caps_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[alloy_wheels_and_caps]" id="alloy_wheels_and_caps_no"
                                                value="0" checked>
                                            <label class="form-check-label"
                                                for="alloy_wheels_and_caps_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="alloy_wheels_and_caps_remark"
                                            name="checklist[alloy_wheels_and_caps_remark]" placeholder="Remark">
                                    </div>
                                </div>

                            </div>

                            <legend class="h6 mt-4">Tools</legend>
                            <hr>
                            <div class="row">
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="jacks_handles_yes">
                                        Jacks / Handles <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[jacks_handles]" id="jacks_handles_yes" value="1">
                                            <label class="form-check-label" for="jacks_handles_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[jacks_handles]" id="jacks_handles_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="jacks_handles_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="jacks_handles_remark"
                                            name="checklist[jacks_handles_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="wheel_brush_yes">
                                        Wheel Brush <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[wheel_brush]" id="wheel_brush_yes" value="1">
                                            <label class="form-check-label" for="wheel_brush_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[wheel_brush]" id="wheel_brush_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="wheel_brush_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="wheel_brush_remark"
                                            name="checklist[wheel_brush_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="screwdrivers_yes">
                                        Screwdrivers <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[screwdrivers]" id="screwdrivers_yes" value="1">
                                            <label class="form-check-label" for="screwdrivers_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[screwdrivers]" id="screwdrivers_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="screwdrivers_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="screwdrivers_remark"
                                            name="checklist[screwdrivers_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="plug_box_spanner_yes">
                                        Plug Box Spanner <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[plug_box_spanner]" id="plug_box_spanner_yes"
                                                value="1">
                                            <label class="form-check-label" for="plug_box_spanner_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[plug_box_spanner]" id="plug_box_spanner_no"
                                                value="0" checked>
                                            <label class="form-check-label"
                                                for="plug_box_spanner_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="plug_box_spanner_remark"
                                            name="checklist[plug_box_spanner_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="mifters_yes">
                                        Mifters <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[mifters]"
                                                id="mifters_yes" value="1">
                                            <label class="form-check-label" for="mifters_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[mifters]"
                                                id="mifters_no" value="0" checked>
                                            <label class="form-check-label" for="mifters_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="mifters_remark"
                                            name="checklist[mifters_remark]" placeholder="Remark">
                                    </div>
                                </div>

                            </div>
                            <legend class="h6 mt-4">Fittings</legend>
                            <hr>
                            <div class="row">
                                <!-- Wiper Motor -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="wiper_motor">
                                        Wiper Motor <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[wiper_motor]" id="wiper_motor_yes" value="1">
                                            <label class="form-check-label" for="wiper_motor_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[wiper_motor]" id="wiper_motor_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="wiper_motor_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="wiper_motor_remark"
                                            name="checklist[wiper_motor_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Front Wiper -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="front_wiper">
                                        Front Wiper <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[front_wiper]" id="front_wiper_yes" value="1">
                                            <label class="form-check-label" for="front_wiper_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[front_wiper]" id="front_wiper_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="front_wiper_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="front_wiper_remark"
                                            name="checklist[front_wiper_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Rear Wiper -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="rear_wiper">
                                        Rear Wiper <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[rear_wiper]" id="rear_wiper_yes" value="1">
                                            <label class="form-check-label" for="rear_wiper_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[rear_wiper]" id="rear_wiper_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="rear_wiper_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="rear_wiper_remark"
                                            name="checklist[rear_wiper_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Wiper Washer Nozzle -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="wiper_washer_nozzle">
                                        Wiper Washer Nozzle <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[wiper_washer_nozzle]" id="wiper_washer_nozzle_yes"
                                                value="1">
                                            <label class="form-check-label"
                                                for="wiper_washer_nozzle_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[wiper_washer_nozzle]" id="wiper_washer_nozzle_no"
                                                value="0" checked>
                                            <label class="form-check-label"
                                                for="wiper_washer_nozzle_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="wiper_washer_nozzle_remark"
                                            name="checklist[wiper_washer_nozzle_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Number Plates -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="number_plates">
                                        Number Plates <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[number_plates]" id="number_plates_yes" value="1">
                                            <label class="form-check-label" for="number_plates_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[number_plates]" id="number_plates_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="number_plates_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="number_plates_remark"
                                            name="checklist[number_plates_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Sun Visor -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="sun_visor">
                                        Sun Visor <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[sun_visor]"
                                                id="sun_visor_yes" value="1">
                                            <label class="form-check-label" for="sun_visor_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[sun_visor]"
                                                id="sun_visor_no" value="0" checked>
                                            <label class="form-check-label" for="sun_visor_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="sun_visor_remark"
                                            name="checklist[sun_visor_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Fuel Caps -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="fuel_caps">
                                        Fuel Caps <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[fuel_caps]"
                                                id="fuel_caps_yes" value="1">
                                            <label class="form-check-label" for="fuel_caps_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[fuel_caps]"
                                                id="fuel_caps_no" value="0" checked>
                                            <label class="form-check-label" for="fuel_caps_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="fuel_caps_remark"
                                            name="checklist[fuel_caps_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Brake Oil Cap -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="brake_oil_cap">
                                        Brake Oil Cap <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[brake_oil_cap]" id="brake_oil_cap_yes" value="1">
                                            <label class="form-check-label" for="brake_oil_cap_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[brake_oil_cap]" id="brake_oil_cap_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="brake_oil_cap_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="brake_oil_cap_remark"
                                            name="checklist[brake_oil_cap_remark]" placeholder="Remark">
                                    </div>
                                </div>
                                <!-- Gear Knob -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="gear_knob">
                                        Gear Knob <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[gear_knob]"
                                                id="gear_knob_yes" value="1">
                                            <label class="form-check-label" for="gear_knob_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[gear_knob]"
                                                id="gear_knob_no" value="0" checked>
                                            <label class="form-check-label" for="gear_knob_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="gear_knob_remark"
                                            name="checklist[gear_knob_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Radiator Cap -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="radiator_cap">
                                        Radiator Cap <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[radiator_cap]" id="radiator_cap_yes" value="1">
                                            <label class="form-check-label" for="radiator_cap_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[radiator_cap]" id="radiator_cap_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="radiator_cap_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="radiator_cap_remark"
                                            name="checklist[radiator_cap_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Oil Cap -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="oil_cap">
                                        Oil Cap <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[oil_cap]"
                                                id="oil_cap_yes" value="1">
                                            <label class="form-check-label" for="oil_cap_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[oil_cap]"
                                                id="oil_cap_no" value="0" checked>
                                            <label class="form-check-label" for="oil_cap_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="oil_cap_remark"
                                            name="checklist[oil_cap_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Ashtray -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="ashtray">
                                        Ashtray <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[ashtray]"
                                                id="ashtray_yes" value="1">
                                            <label class="form-check-label" for="ashtray_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[ashtray]"
                                                id="ashtray_no" value="0" checked>
                                            <label class="form-check-label" for="ashtray_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="ashtray_remark"
                                            name="checklist[ashtray_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Hub Caps -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="hub_caps">
                                        Hub Caps <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[hub_caps]"
                                                id="hub_caps_yes" value="1">
                                            <label class="form-check-label" for="hub_caps_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[hub_caps]"
                                                id="hub_caps_no" value="0" checked>
                                            <label class="form-check-label" for="hub_caps_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="hub_caps_remark"
                                            name="checklist[hub_caps_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Fire Extinguishers -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="fire_extinguishers">
                                        Fire Extinguishers <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[fire_extinguishers]" id="fire_extinguishers_yes"
                                                value="1">
                                            <label class="form-check-label"
                                                for="fire_extinguishers_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[fire_extinguishers]" id="fire_extinguishers_no"
                                                value="0" checked>
                                            <label class="form-check-label"
                                                for="fire_extinguishers_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="fire_extinguishers_remark"
                                            name="checklist[fire_extinguishers_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Side Mirror -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="side_mirror">
                                        Side Mirror <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[side_mirror]" id="side_mirror_yes" value="1">
                                            <label class="form-check-label" for="side_mirror_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[side_mirror]" id="side_mirror_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="side_mirror_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="side_mirror_remark"
                                            name="checklist[side_mirror_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Aerial -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="aerial">
                                        Aerial <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[aerial]"
                                                id="aerial_yes" value="1">
                                            <label class="form-check-label" for="aerial_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[aerial]"
                                                id="aerial_no" value="0" checked>
                                            <label class="form-check-label" for="aerial_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="aerial_remark"
                                            name="checklist[aerial_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Door Handles -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="door_handles">
                                        Door Handles <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[door_handles]" id="door_handles_yes" value="1">
                                            <label class="form-check-label" for="door_handles_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[door_handles]" id="door_handles_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="door_handles_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="door_handles_remark"
                                            name="checklist[door_handles_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Door Visor Right -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="door_visor_right">
                                        Door Visor Right <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[door_visor_right]" id="door_visor_right_yes"
                                                value="1">
                                            <label class="form-check-label" for="door_visor_right_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[door_visor_right]" id="door_visor_right_no"
                                                value="0" checked>
                                            <label class="form-check-label"
                                                for="door_visor_right_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="door_visor_right_remark"
                                            name="checklist[door_visor_right_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Door Visor Left -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="door_visor_left">
                                        Door Visor Left <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[door_visor_left]" id="door_visor_left_yes"
                                                value="1">
                                            <label class="form-check-label" for="door_visor_left_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[door_visor_left]" id="door_visor_left_no"
                                                value="0" checked>
                                            <label class="form-check-label" for="door_visor_left_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="door_visor_left_remark"
                                            name="checklist[door_visor_left_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Mud Covers -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="mud_covers">
                                        Mud Covers <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[mud_covers]" id="mud_covers_yes" value="1">
                                            <label class="form-check-label" for="mud_covers_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[mud_covers]" id="mud_covers_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="mud_covers_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="mud_covers_remark"
                                            name="checklist[mud_covers_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Tire Spoilers -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="tire_spoilers">
                                        Tire Spoilers <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[tire_spoilers]" id="tire_spoilers_yes" value="1">
                                            <label class="form-check-label" for="tire_spoilers_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[tire_spoilers]" id="tire_spoilers_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="tire_spoilers_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="tire_spoilers_remark"
                                            name="checklist[tire_spoilers_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Roller Bar -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="roller_bar">
                                        Roller Bar <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[roller_bar]" id="roller_bar_yes" value="1">
                                            <label class="form-check-label" for="roller_bar_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[roller_bar]" id="roller_bar_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="roller_bar_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="roller_bar_remark"
                                            name="checklist[roller_bar_remark]" placeholder="Remark">
                                    </div>
                                </div>
                                <!-- Hood Light Wiper -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="hood_light_wiper">
                                        Hood Light Wiper <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[hood_light_wiper]" id="hood_light_wiper_yes"
                                                value="1">
                                            <label class="form-check-label" for="hood_light_wiper_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[hood_light_wiper]" id="hood_light_wiper_no"
                                                value="0" checked>
                                            <label class="form-check-label"
                                                for="hood_light_wiper_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="hood_light_wiper_remark"
                                            name="checklist[hood_light_wiper_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Front Buffer -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="front_buffer">
                                        Front Buffer <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[front_buffer]" id="front_buffer_yes" value="1">
                                            <label class="form-check-label" for="front_buffer_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[front_buffer]" id="front_buffer_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="front_buffer_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="front_buffer_remark"
                                            name="checklist[front_buffer_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Rear Buffer -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="rear_buffer">
                                        Rear Buffer <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[rear_buffer]" id="rear_buffer_yes" value="1">
                                            <label class="form-check-label" for="rear_buffer_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[rear_buffer]" id="rear_buffer_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="rear_buffer_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="rear_buffer_remark"
                                            name="checklist[rear_buffer_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Room Mirror -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="room_mirror">
                                        Room Mirror <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[room_mirror]" id="room_mirror_yes" value="1">
                                            <label class="form-check-label" for="room_mirror_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[room_mirror]" id="room_mirror_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="room_mirror_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="room_mirror_remark"
                                            name="checklist[room_mirror_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Seats -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="seats">
                                        Seats <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[seats]"
                                                id="seats_yes" value="1">
                                            <label class="form-check-label" for="seats_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[seats]"
                                                id="seats_no" value="0" checked>
                                            <label class="form-check-label" for="seats_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="seats_remark"
                                            name="checklist[seats_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Headrests -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="headrests">
                                        Headrests <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[headrests]"
                                                id="headrests_yes" value="1">
                                            <label class="form-check-label" for="headrests_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[headrests]"
                                                id="headrests_no" value="0" checked>
                                            <label class="form-check-label" for="headrests_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="headrests_remark"
                                            name="checklist[headrests_remark]" placeholder="Remark">
                                    </div>
                                </div>
                                <!-- Carpets -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="carpets">
                                        Carpets <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[carpets]"
                                                id="carpets_yes" value="1">
                                            <label class="form-check-label" for="carpets_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[carpets]"
                                                id="carpets_no" value="0" checked>
                                            <label class="form-check-label" for="carpets_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="carpets_remark"
                                            name="checklist[carpets_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Hood Racks -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="hood_racks">
                                        Hood Racks <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[hood_racks]" id="hood_racks_yes" value="1">
                                            <label class="form-check-label" for="hood_racks_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[hood_racks]" id="hood_racks_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="hood_racks_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="hood_racks_remark"
                                            name="checklist[hood_racks_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Ladders -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="ladders">
                                        Ladders <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[ladders]"
                                                id="ladders_yes" value="1">
                                            <label class="form-check-label" for="ladders_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="checklist[ladders]"
                                                id="ladders_no" value="0" checked>
                                            <label class="form-check-label" for="ladders_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="ladders_remark"
                                            name="checklist[ladders_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Safe Belts -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="safe_belts">
                                        Safe Belts <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[safe_belts]" id="safe_belts_yes" value="1">
                                            <label class="form-check-label" for="safe_belts_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[safe_belts]" id="safe_belts_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="safe_belts_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="safe_belts_remark"
                                            name="checklist[safe_belts_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Door Locks -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="door_locks">
                                        Door Locks <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[door_locks]" id="door_locks_yes" value="1">
                                            <label class="form-check-label" for="door_locks_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[door_locks]" id="door_locks_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="door_locks_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="door_locks_remark"
                                            name="checklist[door_locks_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Windscreen Front -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="windscreen_front">
                                        Windscreen Front <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[windscreen_front]" id="windscreen_front_yes"
                                                value="1">
                                            <label class="form-check-label" for="windscreen_front_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[windscreen_front]" id="windscreen_front_no"
                                                value="0" checked>
                                            <label class="form-check-label"
                                                for="windscreen_front_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="windscreen_front_remark"
                                            name="checklist[windscreen_front_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Windscreen Back -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="windscreen_back">
                                        Windscreen Back <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[windscreen_back]" id="windscreen_back_yes"
                                                value="1">
                                            <label class="form-check-label" for="windscreen_back_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[windscreen_back]" id="windscreen_back_no"
                                                value="0" checked>
                                            <label class="form-check-label" for="windscreen_back_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="windscreen_back_remark"
                                            name="checklist[windscreen_back_remark]" placeholder="Remark">
                                    </div>
                                </div>
                            </div>
                            <legend class="h6 mt-4">Additional for tractors</legend>
                            <hr>
                            <div class="row">
                                <!-- Tractor Rotary -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="tractor_rotary">
                                        Tractor Rotary <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[tractor_rotary]" id="tractor_rotary_yes"
                                                value="1">
                                            <label class="form-check-label" for="tractor_rotary_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[tractor_rotary]" id="tractor_rotary_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="tractor_rotary_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="tractor_rotary_remark"
                                            name="checklist[tractor_rotary_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Tractor Mud Wheel -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="tractor_mud_wheel">
                                        Tractor Mud Wheel <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[tractor_mud_wheel]" id="tractor_mud_wheel_yes"
                                                value="1">
                                            <label class="form-check-label"
                                                for="tractor_mud_wheel_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[tractor_mud_wheel]" id="tractor_mud_wheel_no"
                                                value="0" checked>
                                            <label class="form-check-label"
                                                for="tractor_mud_wheel_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="tractor_mud_wheel_remark"
                                            name="checklist[tractor_mud_wheel_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Tractor Rear Wheel -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="tractor_rear_wheel">
                                        Tractor Rear Wheel <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[tractor_rear_wheel]" id="tractor_rear_wheel_yes"
                                                value="1">
                                            <label class="form-check-label"
                                                for="tractor_rear_wheel_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[tractor_rear_wheel]" id="tractor_rear_wheel_no"
                                                value="0" checked>
                                            <label class="form-check-label"
                                                for="tractor_rear_wheel_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="tractor_rear_wheel_remark"
                                            name="checklist[tractor_rear_wheel_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Tractor Rear Seat -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="tractor_rear_seat">
                                        Tractor Rear Seat <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[tractor_rear_seat]" id="tractor_rear_seat_yes"
                                                value="1">
                                            <label class="form-check-label"
                                                for="tractor_rear_seat_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[tractor_rear_seat]" id="tractor_rear_seat_no"
                                                value="0" checked>
                                            <label class="form-check-label"
                                                for="tractor_rear_seat_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="tractor_rear_seat_remark"
                                            name="checklist[tractor_rear_seat_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Tractor Bonnet -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="tractor_bonnet">
                                        Tractor Bonnet <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[tractor_bonnet]" id="tractor_bonnet_yes"
                                                value="1">
                                            <label class="form-check-label" for="tractor_bonnet_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[tractor_bonnet]" id="tractor_bonnet_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="tractor_bonnet_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="tractor_bonnet_remark"
                                            name="checklist[tractor_bonnet_remark]" placeholder="Remark">
                                    </div>
                                </div>
                                <!-- Tractor Belt -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="tractor_belt">
                                        Tractor Belt <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[tractor_belt]" id="tractor_belt_yes" value="1">
                                            <label class="form-check-label" for="tractor_belt_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[tractor_belt]" id="tractor_belt_no" value="0"
                                                checked>
                                            <label class="form-check-label" for="tractor_belt_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="tractor_belt_remark"
                                            name="checklist[tractor_belt_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Tractor Belt Guard -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="tractor_belt_guard">
                                        Tractor Belt Guard <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[tractor_belt_guard]" id="tractor_belt_guard_yes"
                                                value="1">
                                            <label class="form-check-label"
                                                for="tractor_belt_guard_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[tractor_belt_guard]" id="tractor_belt_guard_no"
                                                value="0" checked>
                                            <label class="form-check-label"
                                                for="tractor_belt_guard_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="tractor_belt_guard_remark"
                                            name="checklist[tractor_belt_guard_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Tractor Accelerator Adjustment -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="tractor_accelerator_adjustment">
                                        Tractor Accelerator Adjustment <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[tractor_accelerator_adjustment]"
                                                id="tractor_accelerator_adjustment_yes" value="1">
                                            <label class="form-check-label"
                                                for="tractor_accelerator_adjustment_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[tractor_accelerator_adjustment]"
                                                id="tractor_accelerator_adjustment_no" value="0" checked>
                                            <label class="form-check-label"
                                                for="tractor_accelerator_adjustment_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control"
                                            id="tractor_accelerator_adjustment_remark"
                                            name="checklist[tractor_accelerator_adjustment_remark]"
                                            placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Tractor Gear Oil Cap -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="tractor_gear_oil_cap">
                                        Tractor Gear Oil Cap <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[tractor_gear_oil_cap]" id="tractor_gear_oil_cap_yes"
                                                value="1">
                                            <label class="form-check-label"
                                                for="tractor_gear_oil_cap_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[tractor_gear_oil_cap]" id="tractor_gear_oil_cap_no"
                                                value="0" checked>
                                            <label class="form-check-label"
                                                for="tractor_gear_oil_cap_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="tractor_gear_oil_cap_remark"
                                            name="checklist[tractor_gear_oil_cap_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Tractor Gear Ball -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="tractor_gear_ball">
                                        Tractor Gear Ball <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[tractor_gear_ball]" id="tractor_gear_ball_yes"
                                                value="1">
                                            <label class="form-check-label"
                                                for="tractor_gear_ball_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[tractor_gear_ball]" id="tractor_gear_ball_no"
                                                value="0" checked>
                                            <label class="form-check-label"
                                                for="tractor_gear_ball_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="tractor_gear_ball_remark"
                                            name="checklist[tractor_gear_ball_remark]" placeholder="Remark">
                                    </div>
                                </div>

                                <!-- Tractor Mud Wheel Cover -->
                                <div class="col-md-6 mt-2">
                                    <label class="form-check-label" for="tractor_mud_wheel_cover">
                                        Tractor Mud Wheel Cover <span class="text-danger">*</span>:
                                    </label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[tractor_mud_wheel_cover]"
                                                id="tractor_mud_wheel_cover_yes" value="1">
                                            <label class="form-check-label"
                                                for="tractor_mud_wheel_cover_yes">Available</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="checklist[tractor_mud_wheel_cover]"
                                                id="tractor_mud_wheel_cover_no" value="0" checked>
                                            <label class="form-check-label"
                                                for="tractor_mud_wheel_cover_no">Unavailable</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="tractor_mud_wheel_cover_remark"
                                            name="checklist[tractor_mud_wheel_cover_remark]" placeholder="Remark">
                                    </div>
                                </div>


                            </div>
                            <legend class="h6 mt-4">Others Note</legend>
                            <hr>
                            <div class="row">
                                <div class="col-md-12 mt-2">
                                    <div class="form-group">
                                        <label class="form-check-label" for="others_note">
                                            Note
                                        </label>
                                        <textarea class="form-control" id="others_note" name="checklist[others_note]" placeholder="Note"></textarea>
                                    </div>
                                </div>
                            </div>
                        </fieldset>
                        <input type="hidden" id="checklist_id">
                        <input type="hidden" id="yard_facility_id">
                        <div class="modal-footer mt-1">
                            <button type="button" class="btn btn-danger close-button"
                                data-bs-dismiss="modal">Close</button>
                            <button type="button" id="submitFormBtn" class="btn btn-primary save-button">Add</button>
                            <button type="button" class="btn btn-warning checklist-pdf-button"><i
                                    class="ri-file-pdf-2-fill"></i> Download Checklist</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1" id="">Yard Process</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('leasing-operation-yard_process-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary btn-add">Add Facility To Yard
                            </button>
                        </div>
                    @endcan
                    <div class="table_responsive mt-5">
                        <table class="table table-striped table-bordered data-table">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col" style="text-transform: capitalize">Facility Code</th>
                                    <th scope="col" style="text-transform: capitalize">Customer Code</th>
                                    <th scope="col" style="text-transform: capitalize">Yard Name</th>
                                    <th scope="col" style="text-transform: capitalize">Yard Address</th>
                                    <th scope="col" style="text-transform: capitalize">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script>
        $('.js-select2').select2();
    </script>
    <script type="text/javascript">
        $(function() {
            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "",
                columns: [{
                        data: 'id',
                        name: 'id'
                    }, {
                        data: 'facility_detail.facility_code',
                        name: 'facility_detail.facility_code'
                    }, {
                        data: 'facility_detail.customer.code',
                        name: 'facility_detail.customer.code'
                    }, {
                        data: 'yard.name',
                        name: 'yard.name'
                    }, {
                        data: 'yard.address',
                        name: 'yard.address',
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    },
                ],

            });
        });


        $(document).on('click', '.btn-show', function() {
            try {
                $('#yardProcessModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', true);
                });
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('#transfer_holder').hide();
                $('#yardProcessModal').modal('show');
                var id = $(this).data('id');
                var checklist_id = $(this).data('checklist_id');
                var checklist_state = $(this).data('checklist_state') ?? '';
                if (checklist_state == 'release') {
                    $('#yardProcessTitle').text('Show Yard Facility Release Details');
                } else {
                    $('#yardProcessTitle').text('Show Yard Facility Insert Details');
                }
                $.ajax({
                    url: '{{ route('leasing.yard_process_get_details') }}',
                    method: 'GET',
                    data: {
                        id: id,
                        checklist_id: checklist_id,
                    },
                    success: function(response) {
                        console.log(response);
                        $('#facility_code').val(response.data.facility_code ?? '');
                        $('#customer_code').val(response.data.customer_code ?? '');
                        $('#customer_nic').val(response.data.customer_nic ?? '');
                        $('#customer').val(response.data.customer ?? '');

                        $('#registered_no').val(response.data.vehicle_registered_no ?? '');
                        $('#chassis_no').val(response.data.vehicle_chassis_no ?? '');
                        $('#yard_id').val(response.data.yard_facility.yard_id).trigger('change');
                        $('#others_note').val(response.data.checklist.others_note);
                        $('.modal-footer').show();
                        $('.checklist-pdf-button').show();
                        $('.save-button').hide();
                        $('.close-button').show();
                        if (checklist_state == 'release') {
                            $('#checklist_id').val(response.data.yard_facility.check_list_release_id);
                        } else {
                            $('#checklist_id').val(response.data.yard_facility.check_list_id);
                        }
                        $('#yard_facility_id').val(response.data.yard_facility.id);

                        if (response.data.checklist.insurance) {
                            $("#insurance_yes").prop('checked', true);
                        } else {
                            $("#insurance_no").prop('checked', true);
                        }
                        $('#insurance_remark').val(response.data.checklist.insurance_remark);

                        if (response.data.checklist.key) {
                            $("#key_yes").prop('checked', true);
                        } else {
                            $("#key_no").prop('checked', true);
                        }
                        $('#key_remark').val(response.data.checklist.key_remark);

                        if (checklist_state != 'release') {
                            $('#transfer_holder').hide();
                        } else if (response.data.yard_facility.release_status == 'auction' || response
                            .data.yard_facility.release_status == 'auction_pending') {
                            $('#transfer_holder').show();
                            $('#auction_company_holder').show();
                            $('#auction_mobile_holder').show();
                            $('#auction_address_holder').show();
                            $('#auction_location_holder').show();
                            setTimeout(function() {
                                $('#release_status').val('auction_pending').trigger('change');
                                $('#auction_company').val(response.data.yard_facility
                                    .auction_company_id).trigger('change');
                            }, 250);
                            $('#auction_address').val(response.data.yard_facility.auction_address);
                            $('#auction_location').val(response.data.yard_facility.auction_location);


                        } else if (response.data.yard_facility.release_status == 'transferred' ||
                            response.data.yard_facility.release_status == 'transfer_pending') {
                            $('#transfer_holder').show();
                            $('#auction_company_holder').hide();
                            $('#auction_mobile_holder').hide();
                            $('#auction_address_holder').hide();
                            $('#auction_location_holder').hide();
                            setTimeout(function() {
                                $('#release_status').val('transfer_pending').trigger('change');
                            }, 250);
                        } else if (response.data.yard_facility.release_status == 'settled' || response
                            .data.yard_facility.release_status == 'settle_pending') {
                            $('#transfer_holder').show();
                            $('#auction_company_holder').hide();
                            $('#auction_mobile_holder').hide();
                            $('#auction_address_holder').hide();
                            $('#auction_location_holder').hide();
                            setTimeout(function() {
                                $('#release_status').val('settle_pending').trigger('change');
                            }, 250);
                        }
                        $.each(response.data.lights_checklist, function(key, val) {
                            if (!key.endsWith('_remark')) {
                                if (val) {
                                    $("#" + key + "_yes").prop('checked', true);
                                } else {
                                    $("#" + key + "_no").prop('checked', true);
                                }
                            } else {
                                $('#' + key).val(val ?? '');
                            }
                        });
                        $.each(response.data.device_checklist, function(key, val) {
                            if (!key.endsWith('_remark')) {
                                if (val) {
                                    $("#" + key + "_yes").prop('checked', true);
                                } else {
                                    $("#" + key + "_no").prop('checked', true);
                                }
                            } else {
                                $('#' + key).val(val ?? '');
                            }
                        });
                        $.each(response.data.wheel_checklist, function(key, val) {
                            if (!key.endsWith('_remark')) {
                                if (val) {
                                    $("#" + key + "_yes").prop('checked', true);
                                } else {
                                    $("#" + key + "_no").prop('checked', true);
                                }
                            } else {
                                $('#' + key).val(val ?? '');
                            }
                        });
                        $.each(response.data.tool_checklist, function(key, val) {
                            if (!key.endsWith('_remark')) {
                                if (val) {
                                    $("#" + key + "_yes").prop('checked', true);
                                } else {
                                    $("#" + key + "_no").prop('checked', true);
                                }
                            } else {
                                $('#' + key).val(val ?? '');
                            }
                        });
                        $.each(response.data.fitting_checklist, function(key, val) {
                            if (!key.endsWith('_remark')) {
                                if (val) {
                                    $("#" + key + "_yes").prop('checked', true);
                                } else {
                                    $("#" + key + "_no").prop('checked', true);
                                }
                            } else {
                                $('#' + key).val(val ?? '');
                            }
                        });
                        $.each(response.data.tractor_detail_checklist, function(key, val) {
                            if (!key.endsWith('_remark')) {
                                if (val) {
                                    $("#" + key + "_yes").prop('checked', true);
                                } else {
                                    $("#" + key + "_no").prop('checked', true);
                                }
                            } else {
                                $('#' + key).val(val ?? '');
                            }
                        });

                    },
                    error: function(xhr, status, error) {
                        if (xhr.status === 500) {
                            var errorMessage = xhr.responseJSON
                                .message; // Assuming the server sends an error message in the response
                            Swal.fire({
                                html: '<div class="mt-3">' +
                                    '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                                    'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                                    '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>' +
                                    errorMessage + ' !</h4>' + '</div>' + '</div>',
                                showCancelButton: true,
                                showConfirmButton: false,
                                cancelButtonClass: 'btn btn-primary',
                                cancelButtonText: 'Dismiss',
                                buttonsStyling: false,
                                showCloseButton: true
                            }).then(() => {
                                // location.reload();
                            });
                        }
                        // $('#customer_code').val("");
                    }
                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        //edit
        $(document).on('click', '.btn-transfer', function() {
            try {
                $('#yardProcessModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
                });
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('#yardProcessTitle').text('Release From Yard');
                var id = $(this).data('id');
                var checklist_id = $(this).data('checklist_id');
                $('#submitForm').attr('action', '{{ route('leasing.yard_process.update', '') }}/' + id);
                $('#submitForm').append('@method('put')');

                $('#transfer_holder').show();
                $('#auction_company_holder').hide();
                $('#auction_mobile_holder').hide();
                $('#auction_address_holder').hide();
                $('#auction_location_holder').hide();
                $('#yardProcessModal').modal('show');
                $('.save-button').addClass('btn-success').text('Transfer');
                $('.modal-footer').show();
                $('.checklist-pdf-button').hide();
                $('.save-button').show();
                $('.close-button').show();
                $('#facility_code').prop('readonly', true);
                $('#yard_id').prop('readonly', true);

                $.ajax({
                    url: '{{ route('leasing.yard_process_get_details') }}',
                    method: 'GET',
                    data: {
                        id: id,
                        checklist_id: checklist_id,
                    },
                    success: function(response) {
                        console.log(response);

                        $('#facility_code').val(response.data.facility_code ?? '');
                        $('#customer').val(response.data.customer ?? '');
                        $('#customer_code').val(response.data.customer_code ?? '');
                        $('#customer_nic').val(response.data.customer_nic ?? '');
                        $('#registered_no').val(response.data.vehicle_registered_no ?? '');
                        $('#chassis_no').val(response.data.vehicle_chassis_no ?? '');
                        $('#yard_id').val(response.data.yard_facility.yard_id).trigger('change');
                        $('#others_note').val(response.data.checklist.others_note);
                        if (response.data.checklist.insurance) {
                            $("#insurance_yes").prop('checked', true);
                        } else {
                            $("#insurance_no").prop('checked', true);
                        }
                        $('#insurance_remark').val(response.data.checklist.insurance_remark);

                        if (response.data.checklist.key) {
                            $("#key_yes").prop('checked', true);
                        } else {
                            $("#key_no").prop('checked', true);
                        }
                        $('#key_remark').val(response.data.checklist.key_remark);
                        $.each(response.data.lights_checklist, function(key, val) {
                            if (!key.endsWith('_remark')) {
                                if (val) {
                                    $("#" + key + "_yes").prop('checked', true);
                                } else {
                                    $("#" + key + "_no").prop('checked', true);
                                }
                            } else {
                                $('#' + key).val(val ?? '');
                            }
                        });
                        $.each(response.data.device_checklist, function(key, val) {
                            if (!key.endsWith('_remark')) {
                                if (val) {
                                    $("#" + key + "_yes").prop('checked', true);
                                } else {
                                    $("#" + key + "_no").prop('checked', true);
                                }
                            } else {
                                $('#' + key).val(val ?? '');
                            }
                        });
                        $.each(response.data.wheel_checklist, function(key, val) {
                            if (!key.endsWith('_remark')) {
                                if (val) {
                                    $("#" + key + "_yes").prop('checked', true);
                                } else {
                                    $("#" + key + "_no").prop('checked', true);
                                }
                            } else {
                                $('#' + key).val(val ?? '');
                            }
                        });
                        $.each(response.data.tool_checklist, function(key, val) {
                            if (!key.endsWith('_remark')) {
                                if (val) {
                                    $("#" + key + "_yes").prop('checked', true);
                                } else {
                                    $("#" + key + "_no").prop('checked', true);
                                }
                            } else {
                                $('#' + key).val(val ?? '');
                            }
                        });
                        $.each(response.data.fitting_checklist, function(key, val) {
                            if (!key.endsWith('_remark')) {
                                if (val) {
                                    $("#" + key + "_yes").prop('checked', true);
                                } else {
                                    $("#" + key + "_no").prop('checked', true);
                                }
                            } else {
                                $('#' + key).val(val ?? '');
                            }
                        });
                        $.each(response.data.tractor_detail_checklist, function(key, val) {
                            if (!key.endsWith('_remark')) {
                                if (val) {
                                    $("#" + key + "_yes").prop('checked', true);
                                } else {
                                    $("#" + key + "_no").prop('checked', true);
                                }
                            } else {
                                $('#' + key).val(val ?? '');
                            }
                        });

                    },
                    error: function(xhr, status, error) {
                        if (xhr.status === 500) {
                            var errorMessage = xhr.responseJSON
                                .message; // Assuming the server sends an error message in the response
                            Swal.fire({
                                html: '<div class="mt-3">' +
                                    '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                                    'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                                    '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>' +
                                    errorMessage + ' !</h4>' + '</div>' + '</div>',
                                showCancelButton: true,
                                showConfirmButton: false,
                                cancelButtonClass: 'btn btn-primary',
                                cancelButtonText: 'Dismiss',
                                buttonsStyling: false,
                                showCloseButton: true
                            }).then(() => {
                                // location.reload();
                            });
                        }
                        // $('#customer_code').val("");
                    }
                });

            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });


        $(document).on('click', '.btn-add', function() {
            try {

                $('#yardProcessModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
                });
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('#yardProcessTitle').text('Add Facility To Yard');
                $('.modal-footer').show();
                $('.checklist-pdf-button').hide();
                $('.save-button').show();
                $('.close-button').show();
                $('#transfer_holder').hide();
                var data = $(this).data('data');
                {{-- $('#submitForm').attr('action', '{{ route('leasing.leasing_supplier_details.create') }}'); --}}
                {{-- $('#submitForm').append('@method("POST")'); --}}
                $('#yardProcessModal').modal('show');


            } catch (error) {
                console.error('Error processing province change:', error);
            }
        });

        $(document).on('change', '#facility_code', function() {
            var facilityCode = $('#facility_code').val();
            $.ajax({
                url: '{{ route('leasing.yard_process_get_details_by_facility') }}',
                method: 'GET',
                data: {
                    facility_code: facilityCode
                },
                success: function(response) {
                    console.log(response)
                    $('#customer').val(response.customer ?? '');
                    $('#customer_code').val(response.customer_code ?? '');
                    $('#customer_nic').val(response.customer_nic ?? '');
                    $('#registered_no').val(response.vehicle_registered_no ?? '');
                    $('#chassis_no').val(response.vehicle_chassis_no ?? '');
                },
                error: function(xhr, status, error) {
                    if (xhr.status === 500) {
                        var errorMessage = xhr.responseJSON
                            .message; // Assuming the server sends an error message in the response
                        Swal.fire({
                            html: '<div class="mt-3">' +
                                '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                                'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                                '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>' +
                                errorMessage + ' !</h4>' + '</div>' + '</div>',
                            showCancelButton: true,
                            showConfirmButton: false,
                            cancelButtonClass: 'btn btn-primary',
                            cancelButtonText: 'Dismiss',
                            buttonsStyling: false,
                            showCloseButton: true
                        }).then(() => {
                            // location.reload();
                        });
                    }
                    $('#customer_code').val("");
                    $('#facility_code').val("");
                }
            });
        });

        $(document).on('change', '#release_status', function(e) {
            e.preventDefault();

            var release_status = $(this).val();
            // console.log(release_status);
             var button = $('.save-button'); // Replace with your button ID or class

            switch (release_status) {
                case 'transfer_pending':
                    button.text('Transfer Request');
                    break;
                case 'auction_pending':
                    button.text('Auction Request');
                    break;
                case 'settle_pending':
                    button.text('Settlement Request');
                    break;
                case 'sold':
                    button.text('Sold');
                    break;
                default:
                    button.text('Default Text'); // Fallback text for other statuses
            }
            if (release_status === 'auction_pending') {
                $('#auction_company_holder').show();
                $('#auction_mobile_holder').show();
                $('#auction_address_holder').show();
                $('#auction_location_holder').show();
                $.ajax({
                    url: '{{ route('leasing.yard_process_get_auction_companies') }}',
                    method: 'get',
                    dataType: 'json',
                    success: function(result) {
                        console.log(result);
                        $('#auction_company').empty();
                        $("#auction_company ").append($("<option />").text("@lang('translation.choose')"));
                        $.each(result, function(key, val) {
                            $("#auction_company").append($("<option />").val(val.id).text(val
                                .company_name));
                        });
                    },
                    error: function(result) {
                        console.log('error', result);
                    }
                });
            } else {
                $('#auction_company_holder').hide();
                $('#auction_mobile_holder').hide();
                $('#auction_address_holder').hide();
                $('#auction_location_holder').hide();

            }

        });

        $(document).on('change', '#auction_company', function(e) {
            e.preventDefault();
            var auction_company_id = $(this).val();
            $.ajax({
                url: '{{ route('leasing.yard_process_get_auction_company_detail') }}',
                method: 'get',
                dataType: 'json',
                data: {
                    id: auction_company_id,
                },
                success: function(result) {
                    console.log(result);
                    $('#auction_mobile').val(result.mobile);
                },
                error: function(result) {
                    console.log('error', result);
                }
            });

        });

        $(document).on('click', '.checklist-pdf-button', function(e) {
            e.preventDefault();
            var checklist_id = $('#checklist_id').val();
            var yard_facility_id = $('#yard_facility_id').val();
            $.ajax({
                url: '{{ route('leasing.yard_process_generate_checklist') }}',
                method: 'get',
                dataType: 'json',
                data: {
                    checklist_id: checklist_id,
                    yard_facility_id: yard_facility_id,
                },
                success: function(response) {
                    Swal.fire({
                        html: '<div class="mt-3">' +
                            '<lord-icon src="https://cdn.lordicon.com/lupuorrc.json" ' +
                            'trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px">' +
                            '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' +
                            '<h4>Well done !</h4>' +
                            '<p class="text-muted mx-4 mb-0">' + response.message + '!</p>' +
                            '</div>' +
                            '</div>',
                        showCancelButton: true,
                        showConfirmButton: false,
                        cancelButtonClass: 'btn btn-primary w-xs mb-1',
                        cancelButtonText: 'OK',
                        buttonsStyling: false,
                        showCloseButton: true,
                    }).then(() => {
                        window.open(response.url);
                        $('.spinner-border').hide();
                        location.reload();
                    });
                },
                error: function(xhr, status, error) {
                    if (xhr.status === 500) {
                        var errorMessage = xhr.responseJSON
                            .message; // Assuming the server sends an error message in the response
                        Swal.fire({
                            html: '<div class="mt-3">' +
                                '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                                'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                                '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>' +
                                errorMessage + ' !</h4>' + '</div>' + '</div>',
                            showCancelButton: true,
                            showConfirmButton: false,
                            cancelButtonClass: 'btn btn-primary',
                            cancelButtonText: 'Dismiss',
                            buttonsStyling: false,
                            showCloseButton: true
                        }).then(() => {
                            // location.reload();
                        });
                    }
                }
            });

        });
    </script>

@endsection
