<div id="ibridge-tab"></div>

<div id="lister" style="font-size: large; float: right;">
    <a href="/show/listing/ibridge/ibridge" title="List">
        <i class="btn btn-default tab-btn fa fa-list-alt"></i>
    </a>
</div>
<div id="report_btn" style="font-size: large; float: right;">
    <a href="/show/report/ibridge/ibridge_report" title="Report">
        <i class="btn btn-default tab-btn fa fa-bar-chart-o"></i>
    </a>
</div>
<h2><i class="fa fa-bridge"></i> <span data-i18n="ibridge.clienttab"></span></h2>

<script>
    // Prefer Summary's definition (machine_detail_widget1 / machine_detail.js).
    // Keep a fallback if this tab loads first somehow.
    window.createDeviceColorCircle = window.createDeviceColorCircle || function(deviceColor) {
        if (!deviceColor) return '';
        
        // Map device colors to CSS colors
        var colorMap = {
            'Space Gray': '#7d7e80',
            'Space Black': '#2e2c2e',
            'Silver': '#e3e4e5',
            'Gold': '#F9D4C2',
            'Midnight': '#2e3642',
            'Starlight': '#f0e4d3',
            'Yellow': '#F5E4AE',
            'Orange': '#F5C2A7',
            'Purple': '#B8B2CE',
            'Blue': '#ABBFD8',
            'Green': '#A6C2AE',
            'Red': '#F3B5C4',
            'Sky Blue': '#c8d8e0',
            'Pink': '#F3B5C4'
        };
        
        // Only mapped names — never interpolate raw client color into CSS.
        var cssColor = colorMap[deviceColor] || '#999999';
        var safeTitle = String(deviceColor)
            .replace(/&/g, '&amp;')
            .replace(/"/g, '&quot;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');

        // Create and return the color circle HTML
        return '<span title="Device Color: ' + safeTitle + '" style="display:inline-block; width:12px; height:12px; background-color:' +
            cssColor + '; border:1px solid #999; margin-left:5px; vertical-align:middle; border-radius:50%;"></span>';
    };

    // Function to apply the color circle to the machine description
    function applyColorCircleToMachineDesc(deviceColor) {
        if (!deviceColor) return;
        
        // console.log('Triggering device_color_detected event with color:', deviceColor);
        // Instead of directly manipulating DOM, trigger an event with the device color
        $(document).trigger('device_color_detected', deviceColor);
    }

    $(document).on('appReady', function() {
        var esc = function(s) {
            return $('<div>').text(s == null ? '' : String(s)).html();
        };

        // Set the tab badge to blank
        $('#ibridge-cnt').html("");

        $.getJSON(appUrl + '/module/ibridge/get_data/' + serialNumber, function(data) {
            if (data.length == 0 || !data[0]['hardware_model']) {
                $('#ibridge-tab')
                    .empty()
                    .append($('<div>').attr('id', 'ibridge-message'))
                    .append($('<h2>').text(i18n.t('ibridge.clienttab')))
                    .append($('<h4>')
                        .append($('<i>').addClass('fa fa-link'))
                        .append(document.createTextNode(' ' + i18n.t('ibridge.noibridge'))));
                // Store ibridge data globally for other modules to use
                window.ibridge_data = [];
                // Trigger event to notify other modules that ibridge data is ready
                $(document).trigger('ibridge_data_ready');
            } else {
                // Store ibridge data globally for other modules to use
                window.ibridge_data = data;

                // Notify listeners as soon as data is ready (before rendering this tab).
                $(document).trigger('ibridge_data_ready');

                // Emit color event once per payload, independent of row rendering.
                var firstDeviceColor = null;
                $.each(data, function(i, d) {
                    if (!firstDeviceColor && d && d.device_color) {
                        firstDeviceColor = d.device_color;
                    }
                });
                if (firstDeviceColor) {
                    applyColorCircleToMachineDesc(firstDeviceColor);
                }
                
                var skipThese = ['id', 'serial_number'];
                $.each(data, function(i, d) {
                    // Generate rows from data
                    var rows = ''
                    for (var prop in d) {
                        // Skip skipThese
                        if (skipThese.indexOf(prop) == -1) {
                            if (d[prop] == '' || d[prop] == null || prop == 'model_name') {
                                // Do nothing for empty values to blank them
                            } else if (prop == "marketing_name") {
                                // Badge for T1/T2 (and other chip labels); always show Version row
                                $('#ibridge-cnt').text(d[prop]);
                                rows = rows + '<tr><th>' + esc(i18n.t('ibridge.' + prop)) + '</th><td>' + esc(d[prop]) + '</td></tr>';
                            } else if ((prop == 'apple_internal') && d[prop] == 1) {
                                rows = rows + '<tr><th>' + esc(i18n.t('ibridge.' + prop)) + '</th><td><span class="label label-danger">' + esc(i18n.t('yes')) + '</span></td></tr>';
                            } else if ((prop == 'apple_internal') && d[prop] == 0) {
                                rows = rows + '<tr><th>' + esc(i18n.t('ibridge.' + prop)) + '</th><td>' + esc(i18n.t('no')) + '</td></tr>';
                            } else if ((prop == 'device_color') && d[prop] !== "") {
                                // Use the global function to create the color circle
                                var colorCircle = window.createDeviceColorCircle(d[prop]);
                                
                                rows = rows + '<tr><th>' + esc(i18n.t('ibridge.' + prop)) + '</th><td>' + esc(d[prop]) + colorCircle + '</td></tr>';
                            } else {
                                rows = rows + '<tr><th>' + esc(i18n.t('ibridge.' + prop)) + '</th><td>' + esc(d[prop]) + '</td></tr>';
                            }
                        }
                    }

                    var heading = d.model_name ? d.model_name : d.hardware_model;
                    $('#ibridge-tab')
                        .append($('<h4>')
                            .append($('<i>')
                                .addClass('fa fa-link'))
                            .append(document.createTextNode(' ' + String(heading || ''))))
                        .append($('<div style="max-width:475px;">')
                            .append($('<table>')
                                .addClass('table table-striped table-condensed')
                                .append($('<tbody>')
                                    .append(rows))));
                });
            }
        });
    });
</script>