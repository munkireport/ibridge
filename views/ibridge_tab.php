<div id="ibridge-tab"></div>

<h2 data-i18n="ibridge.clienttab"></h2>

<script>
    // Optional swatch helper for the iBridge tab color row.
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

        return '<span title="Device Color: ' + safeTitle + '" style="display:inline-block; width:12px; height:12px; background-color:' +
            cssColor + '; border:1px solid #999; margin-left:5px; vertical-align:middle; border-radius:50%;"></span>';
    };

    $(document).on('appReady', function() {
        var esc = function(s) {
            return $('<div>').text(s == null ? '' : String(s)).html();
        };

        // Set the tab badge to blank
        $('#ibridge-cnt').text("");

        $.getJSON(appUrl + '/module/ibridge/get_data/' + serialNumber, function(data) {
            if (data.length == 0 || !data[0]['hardware_model']) {
                $('#ibridge-tab')
                    .empty()
                    .append($('<div>').attr('id', 'ibridge-message'))
                    .append($('<h2>').text(i18n.t('ibridge.clienttab')))
                    .append($('<h4>')
                        .append($('<i>').addClass('fa fa-link'))
                        .append(document.createTextNode(' ' + i18n.t('ibridge.noibridge'))));
            } else {
                var skipThese = ['id', 'serial_number'];
                $.each(data, function(i, d) {
                    // Generate rows from data
                    var rows = ''
                    for (var prop in d) {
                        // Skip skipThese
                        if (skipThese.indexOf(prop) == -1) {
                            if (d[prop] == '' || d[prop] == null || prop == 'model_name') {
                                // Do nothing for empty values to blank them
                            } else if (prop == "marketing_name" && (d[prop] == "T1" || d[prop] == "T2")) {
                                // Badge for T1/T2 ; always show Version row
                                $('#ibridge-cnt').text(d[prop]);
                                rows = rows + '<tr><th>' + esc(i18n.t('ibridge.' + prop)) + '</th><td>' + esc(d[prop]) + '</td></tr>';
                            } else if ((prop == 'apple_internal') && d[prop] == 1) {
                                rows = rows + '<tr><th>' + esc(i18n.t('ibridge.' + prop)) + '</th><td><span class="label label-danger">' + esc(i18n.t('yes')) + '</span></td></tr>';
                            } else if ((prop == 'apple_internal') && d[prop] == 0) {
                                rows = rows + '<tr><th>' + esc(i18n.t('ibridge.' + prop)) + '</th><td>' + esc(i18n.t('no')) + '</td></tr>';
                            } else if ((prop == 'device_color') && d[prop] !== "") {
                                // Color name + swatch in this tab
                                var colorCircle = window.createDeviceColorCircle(d[prop]);
                                rows = rows + '<tr><th>' + esc(i18n.t('ibridge.' + prop)) + '</th><td>' + esc(d[prop]) + colorCircle + '</td></tr>';

                                // Tip behavior: this module owns the Find My color image swap.
                                var machine_desc = $(".machine-machine_desc").text().split(' (')[0].replaceAll(' ', '');
                                var machine_model = $(".machine-machine_model").text();
                                var color_url = d[prop].replaceAll(' ', '').toLowerCase();

                                // 13" 2022 Macbook Air Starlight color doesn't work :(
                                if (color_url == "starlight" && machine_model == "Mac14,2") {
                                    color_url = "silver";
                                }

                                // Find My art uses "red" for Apple's Pink enclosure name
                                if (color_url == "pink") {
                                    color_url = "red";
                                }

                                // Exclude some Macs because they only have one color or the iBridge doesn't properly report the color
                                if (machine_desc !== "MacPro" && machine_desc !== "Macmini" && machine_desc !== "MacStudio" && machine_desc !== "iMacPro" && machine_model !== "iMac20,1" && machine_model !== "iMac20,2") {
                                    $('#apple_hardware_icon')
                                        .attr('src', "https://statici.icloud.com/fmipmobile/deviceImages-9.0/"+machine_desc+"/"+machine_model+"-"+color_url+"/online-infobox__2x.png");
                                }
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
