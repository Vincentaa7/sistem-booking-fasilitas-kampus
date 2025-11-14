# 🔧 Technical Notes
## Sistem Informasi Booking Fasilitas Kampus

Catatan teknis untuk memahami implementasi dan arsitektur sistem.

---

## 🏗️ Arsitektur Sistem

### Pattern: MVC-like (Manual Implementation)

```
┌─────────────┐
│   Browser   │
└──────┬──────┘
       │ HTTP Request
       ▼
┌─────────────────────────────────┐
│         PHP Files (View)        │
│  - index.php                    │
│  - fasilitas.php                │
│  - booking_form.php             │
│  - admin/index.php              │
└──────┬──────────────────────────┘
       │ Include
       ▼
┌─────────────────────────────────┐
│    Config (Controller Logic)    │
│  - config.php (helpers)         │
│  - database.php (model)         │
└──────┬──────────────────────────┘
       │ Query
       ▼
┌─────────────────────────────────┐
│      MySQL Database (Model)     │
│  - users                        │
│  - fasilitas                    │
│  - booking                      │
│  - log_aktivitas                │
└─────────────────────────────────┘
```

---

## 📂 File Organization

### Config Files
- **config/database.php** - Database connection & query helpers
- **config/config.php** - App constants, session, helper functions

### Includes (Shared Components)
- **includes/header.php** - User navbar & HTML head
- **includes/footer.php** - User footer & scripts
- **admin/includes/header.php** - Admin navbar
- **admin/includes/footer.php** - Admin footer

### Page Files
- **Root level** - User-facing pages
- **admin/** - Admin-only pages

---

## 🔐 Authentication Flow

```
┌──────────────┐
│ User Access  │
│   Page       │
└──────┬───────┘
       │
       ▼
┌──────────────────┐
│ config.php       │
│ session_start()  │
└──────┬───────────┘
       │
       ▼
┌──────────────────────┐      YES    ┌──────────────┐
│ is_logged_in()?      │─────────────▶│ Show Page    │
└──────┬───────────────┘              └──────────────┘
       │ NO
       ▼
┌──────────────────────┐
│ Redirect to login    │
└──────────────────────┘
```

### Key Functions:
```php
// Check if user is logged in
is_logged_in() // Returns true/false

// Check if user is admin
is_admin() // Returns true/false

// Require login (redirect if not logged in)
require_login()

// Require admin (redirect if not admin)
require_admin()
```

---

## 🗄️ Database Helper Functions

Located in `config/database.php`:

```php
// Execute query
query($sql) // Returns mysqli_result

// Escape string for SQL
escape($string) // Returns escaped string

// Fetch single row as associative array
fetch_assoc($result) // Returns array

// Fetch all rows
fetch_all($result) // Returns array of arrays

// Get number of rows
num_rows($result) // Returns int

// Get last insert ID
insert_id() // Returns int

// Get affected rows
affected_rows() // Returns int
```

### Usage Example:
```php
// SELECT
$query = "SELECT * FROM fasilitas WHERE status = 'aktif'";
$result = query($query);
$fasilitas = fetch_all($result);

// INSERT
$nama = escape($_POST['nama']);
$query = "INSERT INTO fasilitas (nama) VALUES ('$nama')";
query($query);
$new_id = insert_id();

// UPDATE
$id = (int)$_GET['id'];
$query = "UPDATE fasilitas SET status = 'nonaktif' WHERE id = $id";
query($query);

// DELETE
$id = (int)$_GET['id'];
$query = "DELETE FROM fasilitas WHERE id = $id";
query($query);
```

---

## 🎨 Frontend Structure

### Bootstrap 5.3 Components Used:
- Navbar (responsive)
- Cards
- Forms (with validation)
- Tables (responsive)
- Buttons
- Badges
- Alerts
- Modals (via JavaScript)
- Dropdowns

### Custom CSS:
- **assets/css/style.css** - User pages styling
- **assets/css/admin.css** - Admin pages styling

### JavaScript:
- **assets/js/script.js** - User pages interactivity
- **assets/js/admin.js** - Admin pages interactivity

---

## 🔄 Booking Flow

### User Side:
```
1. User login
2. Browse fasilitas
3. Click "Lihat Detail"
4. Check availability (7 days schedule)
5. Click "Booking Sekarang"
6. Fill form:
   - Select fasilitas
   - Select tanggal
   - Select jam_mulai & jam_selesai
   - Fill keperluan
7. System checks conflict:
   - Query existing bookings
   - Check time overlap
   - If conflict → Show error
   - If no conflict → Continue
8. Generate kode_booking (BKF-YYYY-XXX)
9. Insert to database with status "pending"
10. Show success message
11. Redirect to "Booking Saya"
```

### Admin Side:
```
1. Admin login
2. Go to Dashboard (see pending bookings)
3. Click "Booking" menu
4. Filter by status "pending"
5. Click "Detail" on a booking
6. Review booking info:
   - User details
   - Fasilitas details
   - Date & time
   - Purpose
7. Decision:
   - Approve → Update status to "disetujui"
   - Reject → Update status to "ditolak"
8. Add catatan_admin (optional)
9. Save changes
10. Log activity
11. Redirect to booking list
```

---

## 🔍 Conflict Detection Algorithm

Located in `booking_form.php`:

```php
// Check for time overlap
$query_check = "SELECT id FROM booking 
                WHERE fasilitas_id = $fasilitas_id 
                AND tanggal = '$tanggal'
                AND status IN ('pending', 'disetujui')
                AND (
                    (jam_mulai < '$jam_selesai' AND jam_selesai > '$jam_mulai')
                )";
$result_check = query($query_check);

if (num_rows($result_check) > 0) {
    // Conflict detected
    set_flash('error', 'Jadwal bentrok!');
} else {
    // No conflict, proceed
}
```

**Logic Explanation:**
- Check same fasilitas
- Check same date
- Check status (only pending & disetujui count)
- Check time overlap using interval intersection

**Time Overlap Formula:**
```
Overlap if: (start1 < end2) AND (end1 > start2)

Example:
Existing: 10:00 - 12:00
New:      11:00 - 13:00
Result:   CONFLICT (11:00 < 12:00 AND 13:00 > 10:00)

Existing: 10:00 - 12:00
New:      12:00 - 14:00
Result:   NO CONFLICT (12:00 = 12:00, not <)
```

---

## 🎫 Booking Code Generation

Located in `config/config.php`:

```php
function generate_kode_booking() {
    $year = date('Y');
    
    // Get last booking code for current year
    $query = "SELECT kode_booking FROM booking 
              WHERE kode_booking LIKE 'BKF-$year-%' 
              ORDER BY id DESC LIMIT 1";
    $result = query($query);
    
    if (num_rows($result) > 0) {
        $row = fetch_assoc($result);
        $last_code = $row['kode_booking'];
        $last_number = (int)substr($last_code, -3);
        $new_number = $last_number + 1;
    } else {
        $new_number = 1;
    }
    
    return 'BKF-' . $year . '-' . str_pad($new_number, 3, '0', STR_PAD_LEFT);
}
```

**Format:** BKF-YYYY-XXX
- BKF = Booking Fasilitas
- YYYY = Year (2025)
- XXX = Sequential number (001, 002, ...)

**Examples:**
- BKF-2025-001
- BKF-2025-002
- BKF-2025-100

---

## 🛡️ Security Measures

### 1. Password Hashing
```php
// Register
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Login
if (password_verify($_POST['password'], $row['password'])) {
    // Login success
}
```

### 2. SQL Injection Prevention
```php
// Escape user input
$email = escape($_POST['email']);
$query = "SELECT * FROM users WHERE email = '$email'";

// Or cast to int for IDs
$id = (int)$_GET['id'];
$query = "SELECT * FROM fasilitas WHERE id = $id";
```

### 3. XSS Prevention
```php
// Output escaping
echo htmlspecialchars($user_input);
```

### 4. Session Security
```php
// Start session
session_start();

// Set session data
$_SESSION['user_id'] = $user_id;

// Check session
if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
}

// Destroy session on logout
session_destroy();
```

---

## 📊 Reporting Logic

Located in `admin/laporan.php`:

```php
// Get bookings per fasilitas for selected period
$query = "SELECT f.id, f.nama, f.jenis,
          COUNT(CASE WHEN b.status = 'disetujui' THEN 1 END) as total_disetujui,
          COUNT(CASE WHEN b.status = 'ditolak' THEN 1 END) as total_ditolak,
          COUNT(CASE WHEN b.status = 'selesai' THEN 1 END) as total_selesai,
          COUNT(b.id) as total_booking
          FROM fasilitas f
          LEFT JOIN booking b ON f.id = b.fasilitas_id 
              AND MONTH(b.tanggal) = $bulan 
              AND YEAR(b.tanggal) = $tahun
          GROUP BY f.id
          ORDER BY total_booking DESC";
```

**Features:**
- Filter by month & year
- Count by status using CASE WHEN
- LEFT JOIN to include fasilitas with 0 bookings
- GROUP BY fasilitas
- ORDER BY most booked

---

## 🎨 Responsive Design

### Breakpoints (Bootstrap 5):
- **xs:** < 576px (Mobile)
- **sm:** ≥ 576px (Mobile landscape)
- **md:** ≥ 768px (Tablet)
- **lg:** ≥ 992px (Desktop)
- **xl:** ≥ 1200px (Large desktop)

### Responsive Utilities Used:
```html
<!-- Responsive columns -->
<div class="col-12 col-md-6 col-lg-4">

<!-- Responsive navbar -->
<nav class="navbar navbar-expand-lg">

<!-- Responsive table -->
<div class="table-responsive">
```

---

## 🔄 Flash Message System

Located in `config/config.php`:

```php
// Set flash message
function set_flash($type, $message) {
    $_SESSION['flash_type'] = $type;
    $_SESSION['flash_message'] = $message;
}

// Get and clear flash message
function get_flash() {
    if (isset($_SESSION['flash_message'])) {
        $type = $_SESSION['flash_type'];
        $message = $_SESSION['flash_message'];
        
        unset($_SESSION['flash_type']);
        unset($_SESSION['flash_message']);
        
        return "<div class='alert alert-$type alert-dismissible fade show'>
                    $message
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
    }
    return '';
}
```

**Usage:**
```php
// Set
set_flash('success', 'Data berhasil disimpan!');
redirect('index.php');

// Display
echo get_flash();
```

---

## 📝 Best Practices Implemented

1. ✅ **Separation of Concerns** - Config, includes, pages separated
2. ✅ **DRY (Don't Repeat Yourself)** - Helper functions, includes
3. ✅ **Security First** - Password hashing, SQL injection prevention
4. ✅ **User Experience** - Flash messages, validation, responsive
5. ✅ **Code Readability** - Comments, consistent naming
6. ✅ **Error Handling** - Validation, user-friendly error messages
7. ✅ **Scalability** - Easy to add new features

---

## 🐛 Common Issues & Solutions

### Issue: "Database connection failed"
**Solution:** Check MySQL is running, verify credentials in `config/database.php`

### Issue: "Headers already sent"
**Solution:** Remove any output before `session_start()`, check for BOM in files

### Issue: "Undefined index"
**Solution:** Use `isset()` before accessing array keys

### Issue: CSS/JS not loading
**Solution:** Check `BASE_URL` in `config/config.php`, verify file paths

---

**Happy Coding! 🚀**

