iBridge module
==============

Provides information about the Apple T1/T2 security chip (iBridge) in Macs and helps display a more accurate device image in the device Summary page.

Data can be viewed under the iBridge tab on the client details page or using the iBridge list and report views.

```

Table Schema
-----
* boot_uuid - VARCHAR(255) - Boot UUID of iBridge
* build - VARCHAR(255) - iBridge OS build
* model_identifier - VARCHAR(255) - Model ID of iBridge
* model_name - VARCHAR(255) - Model name of iBridge
* ibridge_serial_number - VARCHAR(255) - iBridge serial number
* marketing_name - VARCHAR(255) - Marketing name of iBridge
* ibridge_version - VARCHAR(255) - Version of iBridge
* apple_internal - boolean - If iBridge is an Apple Internal model
* hardware_model - VARCHAR(255) - iBridge hardware model
* region_info - VARCHAR(255) - Machine region
* os_version - VARCHAR(255) - iBridge OS version
* board_id - VARCHAR(255) - iBridge board ID
* model_number - VARCHAR(255) - Machine model
* device_color - VARCHAR(128) - Device color