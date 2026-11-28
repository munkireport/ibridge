<?php

/**
 * Ibridge module class
 *
 * @package munkireport
 * @author tuxudo
 **/
class Ibridge_controller extends Module_controller
{
	/*** Protect methods with auth! ****/
	function __construct()
	{
        // Store module path
        $this->module_path = dirname(__FILE__);
	}

	/**
	 * Default method
	 * @author tuxudo
	 *
	 **/
    function index()
    {
        echo "You've loaded the ibridge module!";
    }

    /**
     * Columns allowed for get_scroll_widget (identifier spliced into SQL).
     *
     * @return array
     */
    private function scroll_widget_allowed_columns()
    {
        return [
            'model_name',
            'model_identifier',
            'model_number',
            'hardware_model',
            'marketing_name',
            'ibridge_version',
            'build',
            'os_version',
            'region_info',
            'device_color',
            'board_id',
        ];
    }

    /**
     * Sanitize and allowlist a scroll-widget column name.
     *
     * @param string $column
     * @return string|null
     */
    private function sanitize_scroll_widget_column($column)
    {
        $column = preg_replace('/[^A-Za-z0-9_]+/', '', (string) $column);
        if ($column === '' || ! in_array($column, $this->scroll_widget_allowed_columns(), true)) {
            return null;
        }

        return $column;
    }

     /**
     * Get data for scroll widget
     *
     * @return void
     * @author tuxudo
     **/
    public function get_scroll_widget($column)
    {
        $column = $this->sanitize_scroll_widget_column($column);
        if ($column === null) {
            jsonView([]);
            return;
        }

        $sql = "SELECT COUNT(CASE WHEN `".$column."` <> '' AND `".$column."` IS NOT NULL THEN 1 END) AS count, `".$column."` 
                FROM ibridge
                LEFT JOIN reportdata USING (serial_number)
                ".get_machine_group_filter()."
                AND `".$column."` <> '' AND `".$column."` IS NOT NULL 
                GROUP BY `".$column."`
                ORDER BY count DESC";

        $queryobj = new Ibridge_model;
        jsonView($queryobj->query($sql));
    }

	/**
     * Retrieve data in json format
     *
     **/
    public function get_data($serial_number = '')
    {
        // Remove non-serial number characters
        $serial_number = preg_replace("/[^A-Za-z0-9_\-]/", '', $serial_number);

        $sql = "SELECT model_name, model_identifier, ibridge_serial_number, ibridge_version, build, os_version, boot_uuid, marketing_name, hardware_model, model_number, region_info, device_color
                    FROM ibridge 
                    LEFT JOIN reportdata USING (serial_number)
                    ".get_machine_group_filter()."
                    AND serial_number = '$serial_number'";

        $queryobj = new Ibridge_model();
        jsonView($queryobj->query($sql));
    }

    /**
     * Retrieve only device color in json format
     *
     * @param string $serial_number
     * @return void
     **/
    public function get_device_color($serial_number = '')
    {
        // Remove non-serial number characters
        $serial_number = preg_replace('/[^A-Za-z0-9_\-]/', '', $serial_number);

        $sql = "SELECT device_color
                    FROM ibridge
                    WHERE serial_number = ?
                    LIMIT 1";

        $queryobj = new Ibridge_model();
        $result = $queryobj->query($sql, [$serial_number]);
        $device_color = '';

        if (is_array($result) && isset($result[0])) {
            if (is_object($result[0]) && isset($result[0]->device_color)) {
                $device_color = (string) $result[0]->device_color;
            } elseif (is_array($result[0]) && isset($result[0]['device_color'])) {
                $device_color = (string) $result[0]['device_color'];
            }
        }

        jsonView(['device_color' => $device_color]);
    }
} // END class Ibridge_controller
