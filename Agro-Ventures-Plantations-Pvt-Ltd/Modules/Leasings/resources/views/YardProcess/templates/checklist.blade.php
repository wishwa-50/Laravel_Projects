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
                                {{ $checklist->yard_lights_check_list && $checklist->yard_lights_check_list->head_lamps == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="head_lamps_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[head_lamps]" id="head_lamps_no" value="0"
                                {{ $checklist->yard_lights_check_list && $checklist->yard_lights_check_list->head_lamps == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="head_lamps_no">Unavailable</label>
                        </div>
                    </td>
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
                                {{ $checklist->yard_lights_check_list->hood_lamp == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="hood_lamp_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[hood_lamp]" id="hood_lamp_no" value="0"
                                {{ $checklist->yard_lights_check_list->hood_lamp == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="hood_lamp_no">Unavailable</label>
                        </div>
                    </td>
                    <td><span class="remark">{{ $checklist->yard_lights_check_list->hood_lamp_remark }}</span></td>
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
                                {{ $checklist->yard_devices_check_list->rivers_camera == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="reverse_camera_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[reverse_camera]" id="reverse_camera_no"
                                value="0"
                                {{ $checklist->yard_devices_check_list->rivers_camera == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="reverse_camera_no">Unavailable</label>
                        </div>
                    </td>
                    <td><span class="remark">{{ $checklist->yard_devices_check_list->rivers_camera_remark }}</span>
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
                {{-- <tr>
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
                </tr> --}}
                {{-- <tr>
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
                </tr> --}}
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
                                {{ $checklist->yard_wheels_check_list->spear_wheel == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="spare_wheel_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" name="checklist[spare_wheel]" id="spare_wheel_no" value="0"
                                {{ $checklist->yard_wheels_check_list->spear_wheel == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="spare_wheel_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_wheels_check_list->spear_wheel_remark }}</span>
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
                                {{ $checklist->yard_tools_check_list->jacks_handles == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="jacks_handles_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[jacks_handles]"
                                id="jacks_handles_no" value="0"
                                {{ $checklist->yard_tools_check_list->jacks_handles == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="jacks_handles_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_tools_check_list->jacks_handles_remark }}</span>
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
                                {{ $checklist->yard_tools_check_list->wheel_brush == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="wheel_brush_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[wheel_brush]"
                                id="wheel_brush_no" value="0"
                                {{ $checklist->yard_tools_check_list->wheel_brush == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="wheel_brush_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_tools_check_list->wheel_brush_remark }}</span>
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
                                {{ $checklist->yard_tools_check_list->screwdrivers == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="screwdrivers_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[screwdrivers]"
                                id="screwdrivers_no" value="0"
                                {{ $checklist->yard_tools_check_list->screwdrivers == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="screwdrivers_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_tools_check_list->screwdrivers_remark }}</span>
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
                                {{ $checklist->yard_tools_check_list->plug_box_spanner == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="plug_box_spanner_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[plug_box_spanner]"
                                id="plug_box_spanner_no" value="0"
                                {{ $checklist->yard_tools_check_list->plug_box_spanner == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="plug_box_spanner_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_tools_check_list->plug_box_spanner_remark }}</span>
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
                                id="mifters_yes" value="1" {{ $checklist->yard_tools_check_list->mifters == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="mifters_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[mifters]" id="mifters_no"
                                value="0" {{ $checklist->yard_tools_check_list->mifters == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="mifters_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_tools_check_list->mifters_remark }}</span>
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
            <tbody>
                <tr>
                    <td>
                        <label class="form-check-label" for="wiper_motor_yes">
                            Wiper Motor <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[wiper_motor]"
                                id="wiper_motor_yes" value="1"
                                {{ $checklist->yard_fittings_check_list->wiper_motor == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="wiper_motor_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[wiper_motor]"
                                id="wiper_motor_no" value="0"
                                {{ $checklist->yard_fittings_check_list->wiper_motor == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="wiper_motor_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_fittings_check_list->wiper_motor_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="wheel_brush_yes">
                            Front Wiper <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[front_wiper]"
                                id="front_wiper_yes" value="1"
                                {{ $checklist->yard_fittings_check_list->front_wiper == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="front_wiper_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[front_wiper]"
                                id="front_wiper_no" value="0"
                                {{ $checklist->yard_fittings_check_list->front_wiper == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="front_wiper_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_fittings_check_list->front_wiper_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="screwdrivers_yes">
                            Rear Wiper <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[rear_wiper]"
                                id="rear_wiper_yes" value="1"
                                {{ $checklist->yard_fittings_check_list->rear_wiper == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="rear_wiper_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[rear_wiper]"
                                id="rear_wiper_no" value="0"
                                {{ $checklist->yard_fittings_check_list->rear_wiper == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="rear_wiper_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_fittings_check_list->rear_wiper_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="wiper_washer_nozzle_yes">
                            Wiper Washer Nozzle <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[wiper_washer_nozzle]"
                                id="wiper_washer_nozzle_yes" value="1"
                                {{ $checklist->yard_fittings_check_list->wiper_washer_nozzle == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="wiper_washer_nozzle_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[wiper_washer_nozzle]"
                                id="wiper_washer_nozzle_no" value="0"
                                {{ $checklist->yard_fittings_check_list->wiper_washer_nozzle == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="wiper_washer_nozzle_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_fittings_check_list->wiper_washer_nozzle_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="number_plates_yes">
                            Number Plates <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[number_plates]"
                                id="number_plates_yes" value="1" {{ $checklist->yard_fittings_check_list->number_plates == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="number_plates_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[number_plates]" id="number_plates_no"
                                value="0" {{ $checklist->yard_fittings_check_list->number_plates == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="number_plates_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_fittings_check_list->number_plates_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="sun_visor_yes">
                            Sun Visor <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[sun_visor]"
                                id="sun_visor_yes" value="1" {{ $checklist->yard_fittings_check_list->sun_visor == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="sun_visor_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[sun_visor]" id="sun_visor_no"
                                value="0" {{ $checklist->yard_fittings_check_list->sun_visor == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="sun_visor_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_fittings_check_list->sun_visor_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="fuel_caps_yes">
                            Fuel Caps <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[fuel_caps]"
                                id="fuel_caps_yes" value="1" {{ $checklist->yard_fittings_check_list->fuel_caps == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="fuel_caps_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[fuel_caps]" id="fuel_caps_no"
                                value="0" {{ $checklist->yard_fittings_check_list->fuel_caps == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="fuel_caps_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_fittings_check_list->fuel_caps_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="brake_oil_cap_yes">
                            Brake Oil Cap <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[brake_oil_cap]"
                                id="brake_oil_cap_yes" value="1" {{ $checklist->yard_fittings_check_list->brake_oil_cap == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="brake_oil_cap_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[brake_oil_cap]" id="brake_oil_cap_no"
                                value="0" {{ $checklist->yard_fittings_check_list->brake_oil_cap == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="brake_oil_cap_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_fittings_check_list->brake_oil_cap_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="gear_knob_yes">
                            Gear Knob <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[gear_knob]"
                                id="gear_knob_yes" value="1" {{ $checklist->yard_fittings_check_list->gear_knob == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="gear_knob_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[gear_knob]" id="gear_knob_no"
                                value="0" {{ $checklist->yard_fittings_check_list->gear_knob == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="gear_knob_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_fittings_check_list->gear_knob_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="radiator_cap_yes">
                            Radiator Cap <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[radiator_cap]"
                                id="radiator_cap_yes" value="1" {{ $checklist->yard_fittings_check_list->radiator_cap == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="radiator_cap_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[radiator_cap]" id="radiator_cap_no"
                                value="0" {{ $checklist->yard_fittings_check_list->radiator_cap == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="radiator_cap_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_fittings_check_list->radiator_cap_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="radiator_cap_yes">
                            Oil Cap <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[radiator_cap]"
                                id="radiator_cap_yes" value="1" {{ $checklist->yard_fittings_check_list->radiator_cap == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="radiator_cap_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[radiator_cap]" id="radiator_cap_no"
                                value="0" {{ $checklist->yard_fittings_check_list->radiator_cap == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="radiator_cap_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_fittings_check_list->radiator_cap_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="ashtray_yes">
                            Ashtray <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[ashtray]"
                                id="ashtray_yes" value="1" {{ $checklist->yard_fittings_check_list->ashtray == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="ashtray_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[ashtray]" id="ashtray_no"
                                value="0" {{ $checklist->yard_fittings_check_list->ashtray == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="ashtray_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_fittings_check_list->ashtray_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="hub_caps_yes">
                           Hub Caps <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[hub_caps]"
                                id="hub_caps_yes" value="1" {{ $checklist->yard_fittings_check_list->hub_caps == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="hub_caps_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[hub_caps]" id="hub_caps_no"
                                value="0" {{ $checklist->yard_fittings_check_list->hub_caps == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="hub_caps_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_fittings_check_list->hub_caps_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="fire_extinguishers_yes">
                            Fire Extinguishers <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[fire_extinguishers]"
                                id="fire_extinguishers_yes" value="1" {{ $checklist->yard_fittings_check_list->fire_extinguishers == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="fire_extinguishers_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[fire_extinguishers]" id="fire_extinguishers_no"
                                value="0" {{ $checklist->yard_fittings_check_list->fire_extinguishers == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="fire_extinguishers_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_fittings_check_list->fire_extinguishers_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="side_mirror_yes">
                            Side Mirror <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[side_mirror]"
                                id="side_mirror_yes" value="1" {{ $checklist->yard_fittings_check_list->side_mirror == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="side_mirror_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[side_mirror]" id="side_mirror_no"
                                value="0" {{ $checklist->yard_fittings_check_list->side_mirror == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="side_mirror_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_fittings_check_list->side_mirror_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="aerial_yes">
                            Aerial <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[aerial]"
                                id="aerial_yes" value="1" {{ $checklist->yard_fittings_check_list->aerial == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="aerial_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[aerial]" id="aerial_no"
                                value="0" {{ $checklist->yard_fittings_check_list->aerial == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="aerial_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_fittings_check_list->aerial_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="door_handles_yes">
                            Door Handles <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[door_handles]"
                                id="door_handles_yes" value="1" {{ $checklist->yard_fittings_check_list->door_handles == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="door_handles_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[door_handles]" id="door_handles_no"
                                value="0" {{ $checklist->yard_fittings_check_list->door_handles == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="door_handles_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_fittings_check_list->door_handles_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="door_visor_right_yes">
                            Door Visor Right <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[door_visor_right]"
                                id="door_visor_right_yes" value="1" {{ $checklist->yard_fittings_check_list->door_visor_right == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="door_visor_right_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[door_visor_right]" id="door_visor_right_no"
                                value="0" {{ $checklist->yard_fittings_check_list->door_visor_right == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="door_visor_right_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_fittings_check_list->door_visor_right_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="door_visor_left_yes">
                            Door Visor Left <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[door_visor_left]"
                                id="door_visor_left_yes" value="1" {{ $checklist->yard_fittings_check_list->door_visor_left == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="door_visor_left_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[door_visor_left]" id="door_visor_left_no"
                                value="0" {{ $checklist->yard_fittings_check_list->door_visor_left == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="door_visor_left_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_fittings_check_list->door_visor_left_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="mud_covers_yes">
                            Mud Covers <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[mud_covers]"
                                id="mud_covers_yes" value="1" {{ $checklist->yard_fittings_check_list->mud_covers == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="mud_covers_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[mud_covers]" id="mud_covers_no"
                                value="0" {{ $checklist->yard_fittings_check_list->mud_covers == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="mud_covers_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_fittings_check_list->mud_covers_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="tire_spoilers_yes">
                            Tire Spoilers <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[tire_spoilers]"
                                id="tire_spoilers_yes" value="1" {{ $checklist->yard_fittings_check_list->tire_spoilers == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tire_spoilers_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[tire_spoilers]" id="tire_spoilers_no"
                                value="0" {{ $checklist->yard_fittings_check_list->tire_spoilers == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tire_spoilers_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_fittings_check_list->tire_spoilers_remark }}</span>
                    </td>
                </tr>

                 <tr>
                    <td>
                        <label class="form-check-label" for="roller_bar_yes">
                            Roller Bar <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[roller_bar]"
                                id="roller_bar_yes" value="1" {{ $checklist->yard_fittings_check_list->roller_bar == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="roller_bar_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[roller_bar]" id="roller_bar_no"
                                value="0" {{ $checklist->yard_fittings_check_list->roller_bar == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="roller_bar_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_fittings_check_list->roller_bar_remark }}</span>
                    </td>
                </tr>

                 <tr>
                    <td>
                        <label class="form-check-label" for="hood_light_wiper_yes">
                            Hood Light Wiper <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[hood_light_wiper]"
                                id="hood_light_wiper_yes" value="1" {{ $checklist->yard_fittings_check_list->hood_light_wiper == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="hood_light_wiper_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[hood_light_wiper]" id="hood_light_wiper_no"
                                value="0" {{ $checklist->yard_fittings_check_list->hood_light_wiper == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="hood_light_wiper_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_fittings_check_list->hood_light_wiper_remark }}</span>
                    </td>
                </tr>

                 <tr>
                    <td>
                        <label class="form-check-label" for="front_buffer_yes">
                            Front Buffer <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[front_buffer]"
                                id="front_buffer_yes" value="1" {{ $checklist->yard_fittings_check_list->front_buffer == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="front_buffer_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[front_buffer]" id="front_buffer_no"
                                value="0" {{ $checklist->yard_fittings_check_list->front_buffer == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="front_buffer_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_fittings_check_list->front_buffer_remark }}</span>
                    </td>
                </tr>

                 <tr>
                    <td>
                        <label class="form-check-label" for="rear_buffer_yes">
                            Rear Buffer <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[rear_buffer]"
                                id="rear_buffer_yes" value="1" {{ $checklist->yard_fittings_check_list->rear_buffer == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="rear_buffer_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[rear_buffer]" id="rear_buffer_no"
                                value="0" {{ $checklist->yard_fittings_check_list->rear_buffer == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="rear_buffer_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span
                            class="remark">{{ $checklist->yard_fittings_check_list->rear_buffer_remark }}</span>
                    </td>
                </tr>

                 <tr>
                    <td>
                        <label class="form-check-label" for="room_mirror_yes">
                            Room Mirror <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[room_mirror]"
                                id="room_mirror_yes" value="1" {{ $checklist->yard_fittings_check_list->room_mirror == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="room_mirror_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[room_mirror]" id="room_mirror_no"
                                value="0" {{ $checklist->yard_fittings_check_list->room_mirror == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="room_mirror_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_fittings_check_list->room_mirror_remark }}</span>
                    </td>
                </tr>

                 <tr>
                    <td>
                        <label class="form-check-label" for="seats_yes">
                            Seats <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[seats]"
                                id="seats_yes" value="1" {{ $checklist->yard_fittings_check_list->seats == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="seats_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[seats]" id="seats_no"
                                value="0" {{ $checklist->yard_fittings_check_list->seats == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="seats_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_fittings_check_list->seats_remark }}</span>
                    </td>
                </tr>

                 <tr>
                    <td>
                        <label class="form-check-label" for="headrests_yes">
                            Headrests <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[headrests]"
                                id="headrests_yes" value="1" {{ $checklist->yard_fittings_check_list->headrests == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="headrests_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[headrests]" id="headrests_no"
                                value="0" {{ $checklist->yard_fittings_check_list->headrests == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="headrests_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_fittings_check_list->headrests_remark }}</span>
                    </td>
                </tr>

                 <tr>
                    <td>
                        <label class="form-check-label" for="carpets_yes">
                            Carpets <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[carpets]"
                                id="carpets_yes" value="1" {{ $checklist->yard_fittings_check_list->carpets == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="carpets_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[carpets]" id="carpets_no"
                                value="0" {{ $checklist->yard_fittings_check_list->carpets == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="carpets_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_fittings_check_list->carpets_remark }}</span>
                    </td>
                </tr>

                 <tr>
                    <td>
                        <label class="form-check-label" for="hood_racks_yes">
                            Hood Racks <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[hood_racks]"
                                id="hood_racks_yes" value="1" {{ $checklist->yard_fittings_check_list->hood_racks == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="hood_racks_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[hood_racks]" id="hood_racks_no"
                                value="0" {{ $checklist->yard_fittings_check_list->hood_racks == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="hood_racks_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_fittings_check_list->hood_racks_remark }}</span>
                    </td>
                </tr>

                 <tr>
                    <td>
                        <label class="form-check-label" for="ladders_yes">
                            Ladders <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[ladders]"
                                id="ladders_yes" value="1" {{ $checklist->yard_fittings_check_list->ladders == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="ladders_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[ladders]" id="ladders_no"
                                value="0" {{ $checklist->yard_fittings_check_list->ladders == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="ladders_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_fittings_check_list->ladders_remark }}</span>
                    </td>
                </tr>

                 <tr>
                    <td>
                        <label class="form-check-label" for="safe_belts_yes">
                            Safe Belts <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[safe_belts]"
                                id="safe_belts_yes" value="1" {{ $checklist->yard_fittings_check_list->safe_belts == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="safe_belts_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[safe_belts]" id="safe_belts_no"
                                value="0" {{ $checklist->yard_fittings_check_list->safe_belts == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="safe_belts_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_fittings_check_list->safe_belts_remark }}</span>
                    </td>
                </tr>

                 <tr>
                    <td>
                        <label class="form-check-label" for="door_locks_yes">
                            Door Locks <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[door_locks]"
                                id="door_locks_yes" value="1" {{ $checklist->yard_fittings_check_list->door_locks == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="door_locks_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[door_locks]" id="door_locks_no"
                                value="0" {{ $checklist->yard_fittings_check_list->door_locks == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="door_locks_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_fittings_check_list->door_locks_remark }}</span>
                    </td>
                </tr>

                 <tr>
                    <td>
                        <label class="form-check-label" for="windscreen_front_yes">
                            Windscreen Front <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[windscreen_front]"
                                id="windscreen_front_yes" value="1" {{ $checklist->yard_fittings_check_list->windscreen_front == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="windscreen_front_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[windscreen_front]" id="windscreen_front_no"
                                value="0" {{ $checklist->yard_fittings_check_list->windscreen_front == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="windscreen_front_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_fittings_check_list->windscreen_front_remark }}</span>
                    </td>
                </tr>

                 <tr>
                    <td>
                        <label class="form-check-label" for="windscreen_back_yes">
                            Windscreen Back <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[windscreen_back]"
                                id="windscreen_back_yes" value="1" {{ $checklist->yard_fittings_check_list->windscreen_back == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="windscreen_back_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[windscreen_back]" id="windscreen_back_no"
                                value="0" {{ $checklist->yard_fittings_check_list->windscreen_back == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="windscreen_back_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_fittings_check_list->windscreen_back_remark }}</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </fieldset>

    <fieldset class="mt-3">
        <legend class="text-center">Additional for tractors</legend>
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
                        <label class="form-check-label" for="tractor_rotary_yes">
                            Tractor Rotary <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[tractor_rotary]"
                                id="tractor_rotary_yes" value="1"
                                {{ $checklist->yard_tractor_check_list->tractor_rotary == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tractor_rotary_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[tractor_rotary]"
                                id="tractor_rotary_no" value="0"
                                {{ $checklist->yard_tractor_check_list->tractor_rotary == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tractor_rotary_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_tractor_check_list->tractor_rotary_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="tractor_mud_wheel_yes">
                            Tractor Mud Wheel <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[tractor_mud_wheel]"
                                id="tractor_mud_wheel_yes" value="1"
                                {{ $checklist->yard_tractor_check_list->tractor_mud_wheel == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tractor_mud_wheel_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[tractor_mud_wheel]"
                                id="tractor_mud_wheel_no" value="0"
                                {{ $checklist->yard_tractor_check_list->tractor_mud_wheel == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tractor_mud_wheel_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_tractor_check_list->tractor_mud_wheel_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="tractor_rear_wheel_yes">
                            Tractor Rear Wheel <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[tractor_rear_wheel]"
                                id="tractor_rear_wheel_yes" value="1"
                                {{ $checklist->yard_tractor_check_list->tractor_rear_wheel == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tractor_rear_wheel_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[tractor_rear_wheel]"
                                id="tractor_rear_wheel_no" value="0"
                                {{ $checklist->yard_tractor_check_list->tractor_rear_wheel == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tractor_rear_wheel_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_tractor_check_list->tractor_rear_wheel_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="tractor_rear_seat_yes">
                            Tractor Rear Seat <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[tractor_rear_seat]"
                                id="tractor_rear_seat_yes" value="1"
                                {{ $checklist->yard_tractor_check_list->tractor_rear_seat == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tractor_rear_seat_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[tractor_rear_seat]"
                                id="tractor_rear_seat_no" value="0"
                                {{ $checklist->yard_tractor_check_list->tractor_rear_seat == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tractor_rear_seat_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_tractor_check_list->tractor_rear_seat_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="tractor_bonnet_yes">
                            Tractor Bonnet <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[tractor_bonnet]"
                                id="tractor_bonnet_yes" value="1" {{ $checklist->yard_tractor_check_list->tractor_bonnet == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tractor_bonnet_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[tractor_bonnet]" id="tractor_bonnet_no"
                                value="0" {{ $checklist->yard_tractor_check_list->tractor_bonnet == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tractor_bonnet_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_tractor_check_list->tractor_bonnet_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="tractor_belt_yes">
                            Tractor Belt <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[tractor_belt]"
                                id="tractor_belt_yes" value="1" {{ $checklist->yard_tractor_check_list->tractor_belt == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tractor_belt_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[tractor_belt]" id="tractor_belt_no"
                                value="0" {{ $checklist->yard_tractor_check_list->tractor_belt == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tractor_belt_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_tractor_check_list->tractor_belt_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="tractor_belt_guard_yes">
                            Tractor Belt Guard <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[tractor_belt_guard]"
                                id="tractor_belt_guard_yes" value="1" {{ $checklist->yard_tractor_check_list->tractor_belt_guard == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tractor_belt_guard_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[tractor_belt_guard]" id="tractor_belt_guard_no"
                                value="0" {{ $checklist->yard_tractor_check_list->tractor_belt_guard == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tractor_belt_guard_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_tractor_check_list->tractor_belt_guard_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="tractor_accelerator_adjustment_yes">
                            Tractor Accelerator Adjustment <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[tractor_accelerator_adjustment]"
                                id="tractor_accelerator_adjustment_yes" value="1" {{ $checklist->yard_tractor_check_list->tractor_accelerator_adjustment == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tractor_accelerator_adjustment_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[tractor_accelerator_adjustment]" id="tractor_accelerator_adjustment_no"
                                value="0" {{ $checklist->yard_tractor_check_list->tractor_accelerator_adjustment == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tractor_accelerator_adjustment_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_tractor_check_list->tractor_accelerator_adjustment_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="tractor_gear_oil_cap_yes">
                            Tractor Gear Oil Cap <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[tractor_gear_oil_cap]"
                                id="tractor_gear_oil_cap_yes" value="1" {{ $checklist->yard_tractor_check_list->tractor_gear_oil_cap == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tractor_gear_oil_cap_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[tractor_gear_oil_cap]" id="tractor_gear_oil_cap_no"
                                value="0" {{ $checklist->yard_tractor_check_list->tractor_gear_oil_cap == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tractor_gear_oil_cap_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                       <span class="remark">{{ $checklist->yard_tractor_check_list->tractor_gear_oil_cap_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="tractor_gear_ball_yes">
                            Tractor Gear Ball <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[tractor_gear_ball]"
                                id="tractor_gear_ball_yes" value="1" {{ $checklist->yard_tractor_check_list->tractor_gear_ball == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tractor_gear_ball_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[tractor_gear_ball]" id="tractor_gear_ball_no"
                                value="0" {{ $checklist->yard_tractor_check_list->tractor_gear_ball == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tractor_gear_ball_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_tractor_check_list->tractor_gear_ball_remark }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label class="form-check-label" for="tractor_mud_wheel_cover_yes">
                            Tractor Mud Wheel Cover <span class="text-danger">*</span>:
                        </label>
                    </td>
                    <td>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[tractor_mud_wheel_cover]"
                                id="tractor_mud_wheel_cover_yes" value="1" {{ $checklist->yard_tractor_check_list->tractor_mud_wheel_cover == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tractor_mud_wheel_cover_yes">Available</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="checklist[tractor_mud_wheel_cover]" id="tractor_mud_wheel_cover_no"
                                value="0" {{ $checklist->yard_tractor_check_list->tractor_mud_wheel_cover == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="tractor_mud_wheel_cover_no">Unavailable</label>
                        </div>
                    </td>
                    <td>
                        <span class="remark">{{ $checklist->yard_tractor_check_list->tractor_mud_wheel_cover_remark }}</span>
                    </td>
                </tr>
             </tbody>
        </table>
    </fieldset>

    <fieldset class="mt-3">
        <legend class="text-center">Others Note</legend>
        <hr>
        <div class="form-group">
            <label for="others_note">Note:- </label>
            <br>
            <span class="remark">{{ $checklist->others_note }}</span>
        </div>
    </fieldset>
</body>

</html>
