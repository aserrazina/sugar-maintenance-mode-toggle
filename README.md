# SugarCRM Maintenance Mode Toggle

Admin drawer + REST API to view and toggle Maintenance Mode.

## Endpoints
- `GET /Administration/MaintenanceMode` → `{ maintenanceMode: true|false }`
- `PUT /Administration/MaintenanceMode` with `{ status: "on"|"off" }`

## Install
1. Admin → Module Loader → Upload the zip → Install  
2. Admin → Repair → Quick Repair & Rebuild

## Structure
- `manifest.php`
- `copy/custom/...` (API, Drawer Layout, Views, Language, JS Groupings)
