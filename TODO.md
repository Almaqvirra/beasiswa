# TODO: Debug Pendaftar n Not Appearing in Admin

## Information Gathered
- User reports that after registering for a scholarship (beasiswa), the data does not appear in the admin panel.
- Registration flow: User selects beasiswa, fills form in `create.blade.php`, submits to `PendaftaranController@store`.
- Store method validates data, sets user_id from Auth::id(), stores photo if provided, creates pendaftaran record with default status 'pending'.
- Admin view: `AdminController@managePendaftaran` queries `pendaftaran::with('user', 'beasiswa')->orderBy('created_at', 'desc')->paginate(10)`.
- View loops through $pendaftarans and displays in table.
- Model uses SoftDeletes, table name '_pendaftaran'.
- Possible issues: Validation failing silently (no error display), foreign key constraint failure, data saved but not retrieved, view error if relations null.

## Plan
- [x] Add validation error display in `resources/views/pendaftaran/create.blade.php`.
- [x] Add logging in `PendaftaranController@store` to confirm data saving.
- [x] Add temporary dd() in `AdminController@managePendaftaran` to inspect retrieved data.
- [x] Check if beasiswa exists and is not soft deleted.

## Dependent Files to Edit
- `resources/views/pendaftaran/create.blade.php`: Add error display block.
- `app/Http/Controllers/PendaftaranController.php`: Add logging after create.
- `app/Http/Controllers/AdminController.php`: Add dd($pendaftarans) for debugging.

## Followup Steps
- [x] Test registration process and check logs for confirmation.
- [x] Access admin pendaftaran page to see dd output.
- [x] If data is retrieved, check view for errors; if not, investigate query or data saving.
- [x] Remove dd() after debugging.
- [x] If issue persists, check database directly with tinker or phpmyadmin.

## Resolution
- Issue identified: Pendaftaran records were being soft deleted, causing them not to appear in admin panel queries.
- Solution: Restored soft deleted records using `App\Models\pendaftaran::onlyTrashed()->restore();`.
- Removed debugging dd() from AdminController.
- Registration process now works correctly, and data appears in admin panel.
