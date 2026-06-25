<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Checklist</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table,
        th,
        td {
            border: 1px solid #ddd;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f4f4f4;
        }

        .text-danger {
            color: red;
        }

        .text-center {
            text-align: center;
        }

        .remark {
            display: inline-block;
            width: 100%;
            border-radius: 0.25rem;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            line-height: 1.5;
        }

        .bold-underline {
            font-weight: bold;
            text-decoration: underline;
        }

        .form-check-inline {
            margin-right: 10px;
        }

        .form-group {
            margin-top: 10px;
        }

        .form-control {
            width: 100%;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            line-height: 1.5;
            border-radius: 0.25rem;
            border: 1px solid #ced4da;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.075);
        }

        .mt-3 {
            margin-top: 10%;
        }

        .mb-3 {
            margin-bottom: 1rem;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            margin-right: -15px;
            margin-left: -15px;
        }

        .col-md-6 {
            width: 100%;
            padding-right: 15px;
            padding-left: 15px;
        }

        @media (min-width: 768px) {
            .col-md-6 {
                width: 50%;
            }
        }

        hr {
            border: 0;
            border-top: 1px solid #ddd;
        }

        .form-check-label {
            margin-bottom: 0;
        }
    </style>
</head>

<body>
    <fieldset>
        <legend class="text-center">Vehicle Check List</legend>
        <hr>
        <table class="checklist-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Availability</th>
                    <th>Remark</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Vehicle Key <span class="text-danger">*</span></td>
                    <td>
                        <div class="availability-options">
                            <label>
                                <input type="radio" name="checklist[key]" value="1"
                                    {{ $checklist->key == 1 ? 'checked' : '' }}>
                                Available
                            </label>
                            <label>
                                <input type="radio" name="checklist[key]" value="0"
                                    {{ $checklist->key == 0 ? 'checked' : '' }}>
                                Unavailable
                            </label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->key_remark }}</span>
                    </td>
                </tr>
                <tr>
                    <td>Vehicle Insurance <span class="text-danger">*</span></td>
                    <td>
                        <div class="availability-options">
                            <label>
                                <input type="radio" name="checklist[insurance]" value="1"
                                    {{ $checklist->insurance == 1 ? 'checked' : '' }}>
                                Available
                            </label>
                            <label>
                                <input type="radio" name="checklist[insurance]" value="0"
                                    {{ $checklist->insurance == 0 ? 'checked' : '' }}>
                                Unavailable
                            </label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->insurance_remark }}</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </fieldset>

    <fieldset class="mt-3">
        <legend class="text-center">Electronic Lights</legend>
        <hr>
        <table class="checklist-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Availability</th>
                    <th>Remark</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <label class="form-check-label" for="hood_lamp_yes">
                            Hood Lamp <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[hood_lamp]" id="hood_lamp_yes" value="1"
                                {{ $checklist->yard_lights_check_list->hood_lamp == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="hood_lamp_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[hood_lamp]" id="hood_lamp_no" value="0"
                                {{ $checklist->yard_lights_check_list->hood_lamp == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="hood_lamp_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_lights_check_list->hood_lamp_remark }}</span>
                    </td>
                </tr>
                <tr>
                    <td>
                        <label class="form-check-label" for="side_lamps_yes">
                            Side Lamp <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[side_lamps]" id="side_lamps_yes" value="1"
                                {{ $checklist->yard_lights_check_list->side_lamps == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="side_lamps_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[side_lamps]" id="side_lamps_no" value="0"
                                {{ $checklist->yard_lights_check_list->side_lamps == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="side_lamps_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_lights_check_list->side_lamps_remark }}</span>
                    </td>
                </tr>
                <tr>
                    <td>
                        <label class="form-check-label" for="indicator_lamps_yes">
                            Indicators Lamps <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[indicator_lamps]" id="indicator_lamps_yes"
                                value="1"
                                {{ $checklist->yard_lights_check_list->indicator_lamps == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="indicator_lamps_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[indicator_lamps]" id="indicator_lamps_no"
                                value="0"
                                {{ $checklist->yard_lights_check_list->indicator_lamps == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="indicator_lamps_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_lights_check_list->indicator_lamps_remark }}</span>
                    </td>
                </tr>
                <tr>
                    <td>
                        <label class="form-check-label" for="tail_lamp_yes">
                            Tail Lamp <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[tail_lamp]" id="tail_lamp_yes" value="1"
                                {{ $checklist->yard_lights_check_list->tail_lamp == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tail_lamp_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[tail_lamp]" id="tail_lamp_no" value="0"
                                {{ $checklist->yard_lights_check_list->tail_lamp == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tail_lamp_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_lights_check_list->tail_lamp_remark }}</span>
                    </td>
                </tr>
                <tr>
                    <td>
                        <label class="form-check-label" for="parking_signals_yes">
                            Parking Signal Lamps <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[parking_signals]" id="parking_signals_yes"
                                value="1"
                                {{ $checklist->yard_lights_check_list->parking_signals == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="parking_signals_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[parking_signals]" id="parking_signals_no"
                                value="0"
                                {{ $checklist->yard_lights_check_list->parking_signals == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="parking_signals_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_lights_check_list->parking_signals_remark }}</span>
                    </td>
                </tr>
                <tr>
                    <td>
                        <label class="form-check-label" for="number_plate_light_yes">
                            Number Plate Light <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[number_plate_light]" id="number_plate_light_yes"
                                value="1"
                                {{ $checklist->yard_lights_check_list->number_plate_light == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="number_plate_light_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[number_plate_light]" id="number_plate_light_no"
                                value="0"
                                {{ $checklist->yard_lights_check_list->number_plate_light == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="number_plate_light_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_lights_check_list->number_plate_light_remark }}</span>
                    </td>
                </tr>
                <tr>
                    <td>
                        <label class="form-check-label" for="dashboard_lights_yes">
                            Dashboard Lights <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[dashboard_lights]" id="dashboard_lights_yes"
                                value="1"
                                {{ $checklist->yard_lights_check_list->dashboard_lights == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="dashboard_lights_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[dashboard_lights]" id="dashboard_lights_no"
                                value="0"
                                {{ $checklist->yard_lights_check_list->dashboard_lights == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="dashboard_lights_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_lights_check_list->dashboard_lights_remark }}</span>
                    </td>
                </tr>
                <tr>
                    <td>
                        <label class="form-check-label" for="fog_lamps_yes">
                            Fog Lamps <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[fog_lamps]" id="fog_lamps_yes" value="1"
                                {{ $checklist->yard_lights_check_list->fog_lamps == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="fog_lamps_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[fog_lamps]" id="fog_lamps_no" value="0"
                                {{ $checklist->yard_lights_check_list->fog_lamps == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="fog_lamps_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_lights_check_list->fog_lamps_remark }}</span>
                    </td>
                </tr>
                <tr>
                    <td>
                        <label class="form-check-label" for="head_lamps_yes">
                            Head Lamps <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[head_lamps]" id="head_lamps_yes" value="1"
                                {{ $checklist->head_lamps == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="head_lamps_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[head_lamps]" id="head_lamps_no" value="0"
                                {{ $checklist->yard_lights_check_list->head_lamps == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="head_lamps_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_lights_check_list->head_lamps_remark }}</span>
                    </td>
                </tr>
                <tr>
                    <td>
                        <label class="form-check-label" for="extra_brake_lights_yes">
                            Extra Brake Lights <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[extra_brake_lights]" id="extra_brake_lights_yes"
                                value="1"
                                {{ $checklist->yard_lights_check_list->extra_brake_lights == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="extra_brake_lights_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[extra_brake_lights]" id="extra_brake_lights_no"
                                value="0"
                                {{ $checklist->yard_lights_check_list->extra_brake_lights == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="extra_brake_lights_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_lights_check_list->extra_brake_lights_remark }}</span>
                    </td>
                </tr>
                <tr>
                    <td>
                        <label class="form-check-label" for="other_lamps_yes">
                            Other Lamps <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[other_lamps]" id="other_lamps_yes" value="1"
                                {{ $checklist->yard_lights_check_list->other_lamps == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="other_lamps_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[other_lamps]" id="other_lamps_no" value="0"
                                {{ $checklist->yard_lights_check_list->other_lamps == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="other_lamps_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_lights_check_list->other_lamps_remark }}</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </fieldset>

    <fieldset class="mt-3">
        <legend class="text-center">Electronic Devices</legend>
        <hr>
        <table class="checklist-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Availability</th>
                    <th>Remark</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span>Hood Lamp Availability <span class="text-danger">*</span></span></td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[hood_lamp]" id="hood_lamp_yes" value="1"
                                {{ $checklist->yard_devices_check_list->hood_lamp == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="hood_lamp_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[hood_lamp]" id="hood_lamp_no" value="0"
                                {{ $checklist->yard_devices_check_list->hood_lamp == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="hood_lamp_no">Unavailable</label>
                        </div>
                    </td>
                    <td><span class="remark">{{ $checklist->yard_devices_check_list->hood_lamp_remark }}</span></td>
                </tr>
                <tr>
                    <td><span>Horn (Air/ Electronic) <span class="text-danger">*</span></span></td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[horn]" id="horn_yes" value="1"
                                {{ $checklist->yard_devices_check_list->horn == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="horn_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[horn]" id="horn_no" value="0"
                                {{ $checklist->yard_devices_check_list->horn == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="horn_no">Unavailable</label>
                        </div>
                    </td>
                    <td><span class="remark">{{ $checklist->yard_devices_check_list->horn_remark }}</span></td>
                </tr>
                <tr>
                    <td><span>Radio / Gasset <span class="text-danger">*</span></span></td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[radio_gasset]" id="radio_gasset_yes"
                                value="1"
                                {{ $checklist->yard_devices_check_list->radio_gasset == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="radio_gasset_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[radio_gasset]" id="radio_gasset_no" value="0"
                                {{ $checklist->yard_devices_check_list->radio_gasset == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="radio_gasset_no">Unavailable</label>
                        </div>
                    </td>
                    <td><span class="remark">{{ $checklist->yard_devices_check_list->radio_gasset_remark }}</span>
                    </td>
                </tr>
                <tr>
                    <td><span>CD Player <span class="text-danger">*</span></span></td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[cd_player]" id="cd_player_yes" value="1"
                                {{ $checklist->yard_devices_check_list->cd_player == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="cd_player_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[cd_player]" id="cd_player_no" value="0"
                                {{ $checklist->yard_devices_check_list->cd_player == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="cd_player_no">Unavailable</label>
                        </div>
                    </td>
                    <td><span class="remark">{{ $checklist->yard_devices_check_list->cd_player_remark }}</span></td>
                </tr>
                <tr>
                    <td><span>CD Changer <span class="text-danger">*</span></span></td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[cd_changer]" id="cd_changer_yes" value="1"
                                {{ $checklist->yard_devices_check_list->cd_changer == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="cd_changer_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[cd_changer]" id="cd_changer_no" value="0"
                                {{ $checklist->yard_devices_check_list->cd_changer == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="cd_changer_no">Unavailable</label>
                        </div>
                    </td>
                    <td><span class="remark">{{ $checklist->yard_devices_check_list->cd_changer_remark }}</span></td>
                </tr>
                <tr>
                    <td><span>Vehicle TV <span class="text-danger">*</span></span></td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[tv]" id="tv_yes" value="1"
                                {{ $checklist->yard_devices_check_list->tv == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tv_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[tv]" id="tv_no" value="0"
                                {{ $checklist->yard_devices_check_list->tv == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tv_no">Unavailable</label>
                        </div>
                    </td>
                    <td><span class="remark">{{ $checklist->yard_devices_check_list->tv_remark }}</span></td>
                </tr>
                <tr>
                    <td><span>Sub Woofer <span class="text-danger">*</span></span></td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[sub_woofer]" id="sub_woofer_yes" value="1"
                                {{ $checklist->yard_devices_check_list->sub_woofer == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="sub_woofer_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[sub_woofer]" id="sub_woofer_no" value="0"
                                {{ $checklist->yard_devices_check_list->sub_woofer == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="sub_woofer_no">Unavailable</label>
                        </div>
                    </td>
                    <td><span class="remark">{{ $checklist->yard_devices_check_list->sub_woofer_remark }}</span></td>
                </tr>
                <tr>
                    <td><span>Reverse Camera <span class="text-danger">*</span></span></td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[reverse_camera]" id="reverse_camera_yes"
                                value="1"
                                {{ $checklist->yard_devices_check_list->reverse_camera == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="reverse_camera_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[reverse_camera]" id="reverse_camera_no"
                                value="0"
                                {{ $checklist->yard_devices_check_list->reverse_camera == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="reverse_camera_no">Unavailable</label>
                        </div>
                    </td>
                    <td><span class="remark">{{ $checklist->yard_devices_check_list->reverse_camera_remark }}</span>
                    </td>
                </tr>
                <tr>
                    <td><span>Power Antenna <span class="text-danger">*</span></span></td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[power_antenna]" id="power_antenna_yes"
                                value="1"
                                {{ $checklist->yard_devices_check_list->power_antenna == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="power_antenna_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[power_antenna]" id="power_antenna_no"
                                value="0"
                                {{ $checklist->yard_devices_check_list->power_antenna == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="power_antenna_no">Unavailable</label>
                        </div>
                    </td>
                    <td><span class="remark">{{ $checklist->yard_devices_check_list->power_antenna_remark }}</span>
                    </td>
                </tr>
                <tr>
                    <td><span>Electric Windows <span class="text-danger">*</span></span></td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[electric_windows]" id="electric_windows_yes"
                                value="1"
                                {{ $checklist->yard_devices_check_list->electric_windows == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="electric_windows_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[electric_windows]" id="electric_windows_no"
                                value="0"
                                {{ $checklist->yard_devices_check_list->electric_windows == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="electric_windows_no">Unavailable</label>
                        </div>
                    </td>
                    <td><span class="remark">{{ $checklist->yard_devices_check_list->electric_windows_remark }}</span>
                    </td>
                </tr>
                <tr>
                    <td><span>Power Steering <span class="text-danger">*</span></span></td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[power_steering]" id="power_steering_yes"
                                value="1"
                                {{ $checklist->yard_devices_check_list->power_steering == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="power_steering_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[power_steering]" id="power_steering_no"
                                value="0"
                                {{ $checklist->yard_devices_check_list->power_steering == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="power_steering_no">Unavailable</label>
                        </div>
                    </td>
                    <td><span class="remark">{{ $checklist->yard_devices_check_list->power_steering_remark }}</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </fieldset>

    <fieldset class="mt-3">
        <legend class="text-center">Wheels</legend>
        <hr>
        <table class="checklist-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Availability</th>
                    <th>Remark</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <label class="form-check-label" for="front_leftside_wheel_yes">
                            Front Left-Side Wheel <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[front_leftside_wheel]"
                                id="front_leftside_wheel_yes" value="1"
                                {{ $checklist->yard_wheels_check_list->front_leftside_wheel == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="front_leftside_wheel_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[front_leftside_wheel]" id="front_leftside_wheel_no"
                                value="0"
                                {{ $checklist->yard_wheels_check_list->front_leftside_wheel == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="front_leftside_wheel_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_wheels_check_list->front_leftside_wheel_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="front_rightside_wheel_yes">
                            Front Right-Side Wheel <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[front_rightside_wheel]"
                                id="front_rightside_wheel_yes" value="1"
                                {{ $checklist->yard_wheels_check_list->front_rightside_wheel == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="front_rightside_wheel_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[front_rightside_wheel]"
                                id="front_rightside_wheel_no" value="0"
                                {{ $checklist->yard_wheels_check_list->front_rightside_wheel == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="front_rightside_wheel_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_wheels_check_list->front_rightside_wheel_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="rear_leftside_wheel_yes">
                            Rear Left-Side Wheel <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[rear_leftside_wheel]" id="rear_leftside_wheel_yes"
                                value="1"
                                {{ $checklist->yard_wheels_check_list->rear_leftside_wheel == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="rear_leftside_wheel_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[rear_leftside_wheel]" id="rear_leftside_wheel_no"
                                value="0"
                                {{ $checklist->yard_wheels_check_list->rear_leftside_wheel == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="rear_leftside_wheel_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_wheels_check_list->rear_leftside_wheel_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="rear_rightside_wheel_yes">
                            Rear Right-Side Wheel <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[rear_rightside_wheel]"
                                id="rear_rightside_wheel_yes" value="1"
                                {{ $checklist->yard_wheels_check_list->rear_rightside_wheel == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="rear_rightside_wheel_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[rear_rightside_wheel]" id="rear_rightside_wheel_no"
                                value="0"
                                {{ $checklist->yard_wheels_check_list->rear_rightside_wheel == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="rear_rightside_wheel_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_wheels_check_list->rear_rightside_wheel_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="spare_wheel_yes">
                            Spare Wheel <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[spare_wheel]" id="spare_wheel_yes" value="1"
                                {{ $checklist->yard_wheels_check_list->spare_wheel == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="spare_wheel_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[spare_wheel]" id="spare_wheel_no" value="0"
                                {{ $checklist->yard_wheels_check_list->spare_wheel == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="spare_wheel_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_wheels_check_list->spare_wheel_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="alloy_wheels_and_caps_yes">
                            Alloy Wheels / Caps <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[alloy_wheels_and_caps]"
                                id="alloy_wheels_and_caps_yes" value="1"
                                {{ $checklist->yard_wheels_check_list->alloy_wheels_and_caps == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="alloy_wheels_and_caps_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[alloy_wheels_and_caps]"
                                id="alloy_wheels_and_caps_no" value="0"
                                {{ $checklist->yard_wheels_check_list->alloy_wheels_and_caps == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="alloy_wheels_and_caps_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_wheels_check_list->alloy_wheels_and_caps_remark }}</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </fieldset>

    <fieldset class="mt-3">
        <legend class="text-center">Tools</legend>
        <hr>
        <table class="checklist-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Availability</th>
                    <th>Remark</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <label class="form-check-label" for="jacks_handles_yes">
                            Jacks / Handles <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[jacks_handles]"
                                id="jacks_handles_yes" value="1"
                                {{ $checklist->jacks_handles == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="jacks_handles_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[jacks_handles]"
                                id="jacks_handles_no" value="0"
                                {{ $checklist->jacks_handles == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="jacks_handles_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <input type="text" class="form-control" id="jacks_handles_remark"
                            name="checklist[jacks_handles_remark]" placeholder="Remark"
                            value="{{ $checklist->jacks_handles_remark }}">
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="wheel_brush_yes">
                            Wheel Brush <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[wheel_brush]"
                                id="wheel_brush_yes" value="1"
                                {{ $checklist->wheel_brush == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="wheel_brush_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[wheel_brush]"
                                id="wheel_brush_no" value="0"
                                {{ $checklist->wheel_brush == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="wheel_brush_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <input type="text" class="form-control" id="wheel_brush_remark"
                            name="checklist[wheel_brush_remark]" placeholder="Remark"
                            value="{{ $checklist->wheel_brush_remark }}">
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="screwdrivers_yes">
                            Screwdrivers <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[screwdrivers]"
                                id="screwdrivers_yes" value="1"
                                {{ $checklist->screwdrivers == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="screwdrivers_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[screwdrivers]"
                                id="screwdrivers_no" value="0"
                                {{ $checklist->screwdrivers == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="screwdrivers_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <input type="text" class="form-control" id="screwdrivers_remark"
                            name="checklist[screwdrivers_remark]" placeholder="Remark"
                            value="{{ $checklist->screwdrivers_remark }}">
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="plug_box_spanner_yes">
                            Plug Box Spanner <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[plug_box_spanner]"
                                id="plug_box_spanner_yes" value="1"
                                {{ $checklist->plug_box_spanner == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="plug_box_spanner_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[plug_box_spanner]"
                                id="plug_box_spanner_no" value="0"
                                {{ $checklist->plug_box_spanner == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="plug_box_spanner_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <input type="text" class="form-control" id="plug_box_spanner_remark"
                            name="checklist[plug_box_spanner_remark]" placeholder="Remark"
                            value="{{ $checklist->plug_box_spanner_remark }}">
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="mifters_yes">
                            Mifters <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[mifters]"
                                id="mifters_yes" value="1" {{ $checklist->mifters == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="mifters_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[mifters]" id="mifters_no"
                                value="0" {{ $checklist->mifters == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="mifters_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <input type="text" class="form-control" id="mifters_remark"
                            name="checklist[mifters_remark]" placeholder="Remark"
                            value="{{ $checklist->mifters_remark }}">
                    </td>
                </tr>
            </tbody>
        </table>
    </fieldset>

    <fieldset class="mt-3">
        <legend class="text-center">Fittings</legend>
        <hr>
        <table class="checklist-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Availability</th>
                    <th>Remark</th>
                </tr>
            </thead>
        </table>
    </fieldset>

</body>

</html>
