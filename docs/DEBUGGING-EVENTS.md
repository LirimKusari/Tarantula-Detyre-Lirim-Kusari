# Debugging maintenance events and activities

Use these steps to verify that events fire, `EventServiceProvider` subscribers are registered, and `MaintenanceActivity` records are created.

## 1. Confirm listeners are registered

```bash
php artisan event:list
```

You should see entries for:

- `App\Events\MaintenanceRequestCreated` → `LogMaintenanceActivity::handleCreated`, `DispatchMaintenanceNotification::handleCreated`
- `App\Events\MaintenanceRequestAssigned` → `LogMaintenanceActivity::handleAssigned`, `DispatchMaintenanceNotification::handleAssigned`
- `App\Events\MaintenanceRequestStatusChanged` → `LogMaintenanceActivity::handleStatusChanged`, `DispatchMaintenanceNotification::handleStatusChanged`

If any are missing, check `EventServiceProvider::$subscribe` and that subscriber `subscribe()` returns the correct event → handler map.

## 2. Confirm events are fired

The service logs when each event is dispatched. Ensure `LOG_LEVEL=debug` in `.env`, then:

1. Create / assign / update status via API (e.g. Postman).
2. Inspect `storage/logs/laravel.log` for lines like:

   ```
   [MaintenanceEvents] Fired MaintenanceRequestCreated {"id":1}
   [MaintenanceEvents] Fired MaintenanceRequestAssigned {"id":1}
   [MaintenanceEvents] Fired MaintenanceRequestStatusChanged {"id":1}
   ```

If these never appear, the corresponding controller/service code path (create, assign, updateStatus) is not being hit.

## 3. Confirm activities are stored

- **`LogMaintenanceActivity`** runs **synchronously** (no queue). Activities are written in the same request as the event.
- After create/assign/status change, query the DB:

  ```sql
  SELECT * FROM maintenance_activities ORDER BY created_at DESC LIMIT 10;
  ```

- Or use Tinker:

  ```bash
  php artisan tinker
  >>> \App\Models\MaintenanceActivity::latest('created_at')->take(5)->get();
  ```

You should see new rows when you create a request, assign a technician, or update status.

## 4. If activities still don’t appear

- **Listener errors**: Check `storage/logs/laravel.log` for `Failed to log maintenance activity:` and the associated exception.
- **DB issues**: Confirm migrations ran (`php artisan migrate:status`) and the `maintenance_activities` table exists.
- **Event flow**: Verify you’re calling the correct API endpoints (create → assign → update status) and that responses are successful.

## 5. Notifications (`SendMaintenanceNotification`)

Notifications are **queued** (`ShouldQueue`). They only run when a queue worker is processing jobs:

- **Sync queue** (no worker needed): set `QUEUE_CONNECTION=sync` in `.env`.
- **Database queue**: run `php artisan queue:work`. Jobs are in the `jobs` table.

Use `storage/logs/laravel.log` and search for `Maintenance notification sent` to confirm notifications run.
