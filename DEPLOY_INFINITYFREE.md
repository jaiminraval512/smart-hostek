# InfinityFree Deployment Checklist

## 1) Upload files
- Project files ko `htdocs` (ya aapke target subfolder) me upload karo.

## 2) Database import
- InfinityFree panel me MySQL database create karo.
- phpMyAdmin me aapka SQL dump import karo.

## 3) DB credentials update
- File: `sql/db.php`
- In 4 values ko panel credentials se replace karo:
  - `$dbHost`
  - `$dbUser`
  - `$dbPass`
  - `$dbName`

## 4) Uploads folder
- Ensure folder exists:
  - `uploads/`
  - `uploads/students/`
- Ye folder writable hona chahiye (usually 755/775).

## 5) Quick functional tests
- `auth/register.php` -> register works
- `auth/login.php` -> login works
- `students/add_student.php` -> 3 files upload works
- `admin/student_view.php?id=...` -> uploaded photo/doc links open
- Home, sidebar, header links open correctly

## 6) If file upload fails
- Check if `uploads/students` exists on server.
- Check folder permissions.
- Check uploaded file size vs InfinityFree limits.

