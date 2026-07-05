# CSC2854 Error Detection and Troubleshooting Video Script

## Demonstration title

**Detecting and fixing the Create Event 404 error in EventEase**

## Preparation before recording

1. Start Apache and MySQL through XAMPP.
2. Log in to EventEase using an Admin account.
3. Open `routes/web.php` in your code editor.
4. Open a terminal in the project directory:

   ```powershell
   C:\xampp\htdocs\eventease
   ```

## Suggested 2-3 minute recording script

### 0:00-0:20 - Introduction

> In this video, I will demonstrate the error detection and troubleshooting process in EventEase. I am testing the Create Event function using an Admin account.

### 0:20-0:45 - Reproduce the error

1. Log in as Admin.
2. Open the **Events** menu.
3. Click **+ Create Event**.
4. Show the **404 Not Found** error.

Explanation:

> This button should open the Create Event form, but the system displays a 404 error. This suggests that Laravel cannot locate the correct route or that two routes are conflicting.

### 0:45-1:15 - Inspect the routes

Run this command in the terminal:

```powershell
php artisan route:list --path=events
```

Explanation:

> I am using Laravel's route list command to inspect every route related to Events. The list contains a dynamic `/events/{event}` route and a static `/events/create` route.

### 1:15-1:40 - Identify the root cause

Open `routes/web.php` and locate this route:

```php
Route::get('/events/{event}', [EventController::class, 'show'])
    ->name('events.show');
```

Explanation:

> The `{event}` parameter does not have a constraint. When `/events/create` is requested, Laravel can interpret the word `create` as an event ID. Route model binding then attempts to locate that event, fails and returns a 404 response.

### 1:40-2:05 - Apply the fix

Add the `whereNumber('event')` constraint:

```php
Route::get('/events/{event}', [EventController::class, 'show'])
    ->whereNumber('event')
    ->name('events.show');
```

Explanation:

> I added `whereNumber` so that the event parameter only accepts a numeric ID. The word `create` can no longer be processed as an event ID.

Save the file and clear the route cache:

```powershell
php artisan route:clear
```

### 2:05-2:30 - Retest the system

1. Return to the browser.
2. Refresh the page or click **+ Create Event** again.
3. Show that the Create New Event form opens successfully.

Explanation:

> After clearing the route cache and retesting the system, the Create Event page opens successfully. This confirms that the route conflict was the root cause and that the correction has resolved the error.

### 2:30-2:45 - Conclusion

> In conclusion, I reproduced the error, inspected the registered routes using Laravel Artisan, identified a conflict in the dynamic parameter, added a numeric constraint and performed a retest. The Create Event function now operates correctly.

## Troubleshooting summary

| Item | Description |
|---|---|
| Error | 404 when opening Create Event |
| Affected file | `routes/web.php` |
| Root cause | `{event}` accepted the word `create` as a parameter |
| Correction | Add `->whereNumber('event')` |
| Cache command | Run `php artisan route:clear` |
| Retest | Reopen the Create Event page |

## After recording

Do not remove the correction. The route should permanently retain:

```php
->whereNumber('event')
```

This is the correct route configuration for EventEase.
