# 📚 Library App - Role-Based Access Control Implementation

## ✅ What Has Been Implemented

### 1. **Three User Roles System**
- **Admin**: Full access to all features
- **Étudiant (Student)**: Limited access - can view books, borrow/return, reserve, and get notifications
- **Enseignant (Teacher)**: Same access as Student

### 2. **Admin Account Created**
- **Email**: `admin@univ.dz`
- **Password**: `admin123`
- Has full administrative privileges

### 3. **Registration System**
- New page: `register.php`
- Allows students and teachers to create accounts
- Role selection during registration
- Form fields adapt based on selected role
- Passwords are hashed with SHA256

### 4. **Reservation System**
- **New table**: `Reservation`
- Students/Teachers can reserve unavailable books
- When a book becomes available, users are automatically notified
- Reservation statuses: "En attente", "Notifié", "Annulé"

### 5. **Notification System**
- **New table**: `Notification`
- Real-time notification badge in sidebar showing unread count
- Notification types:
  - `reservation_disponible`: Book you reserved is now available
  - `emprunt_rappel`: Loan reminder
  - `retard_alert`: Late return alert
  - `general`: General notifications
- Features:
  - Mark as read/unread
  - Mark all as read
  - Delete notifications

### 6. **User-Specific Pages**

#### For Students/Teachers:
- **`user_dashboard.php`**: Main dashboard showing:
  - Available books catalog
  - Quick stats (books, loans, reservations, notifications)
  - Recent notifications
  - Current loans
  - Search and filter books
  
- **`mes_emprunts.php`**: My Loans
  - View all current and past loans
  - Return books
  - See late fees and days remaining
  
- **`mes_reservations.php`**: My Reservations
  - View all reservations
  - Cancel active reservations
  - See notification status
  
- **`notifications.php`**: Notifications Inbox
  - View all notifications
  - Mark as read
  - Delete notifications
  - Statistics (unread, read, total)

#### For Admins:
- All existing pages now restricted to admin only
- Full CRUD operations on books, users, loans, etc.

### 7. **Security Enhancements**
- **Password Hashing**: All passwords now use SHA256
- **Role-Based Access Control**:
  - `admin_guard.php`: Protects admin pages
  - `auth.php`: General authentication
  - Automatic redirection based on user role
- **Access Control**: Non-admin users cannot access admin pages

### 8. **Database Changes**

#### Modified Tables:
- `Utilisateur`: Added 'Admin' to type_utilisateur enum
- All existing passwords updated to SHA256 hash

#### New Tables:
- `Reservation`: Book reservations
- `Notification`: User notifications

### 9. **UI/UX Improvements**
- **Dynamic Sidebar**: Different menus for admin vs. regular users
- **User Info Display**: Shows name and role in sidebar
- **Notification Badge**: Red badge showing unread count
- **Responsive Design**: All new pages are mobile-friendly
- **Color-coded Status Badges**: Easy visual indicators

### 10. **Migration Support**
- `migrate_rbac.sql`: Script to update existing databases
- Preserves existing data while adding new features

---

## 🚀 How to Use

### For Admins:
1. Login with `admin@univ.dz` / `admin123`
2. Full access to all management features
3. Manage books, users, loans, and view reports

### For Students/Teachers:
1. **Register** at `http://localhost/library_app/register.php`
   - Choose your role (Étudiant or Enseignant)
   - Fill in your details
   - Create account
2. **Login** with your credentials
3. **Browse** the book catalog
4. **Reserve** unavailable books
5. **Wait for notification** when book becomes available
6. **Borrow** available books
7. **Return** books when done
8. **Check notifications** regularly

---

## 📂 New Files Created

### Includes:
- `includes/admin_guard.php` - Admin page protection
- `includes/Reservation.php` - Reservation model
- `includes/Notification.php` - Notification model

### Pages:
- `pages/user_dashboard.php` - Student/Teacher dashboard
- `pages/mes_emprunts.php` - User's loans
- `pages/mes_reservations.php` - User's reservations
- `pages/notifications.php` - Notification inbox

### Root:
- `register.php` - Registration page
- `migrate_rbac.sql` - Database migration script

### Modified Files:
- `database.sql` - Updated schema and data
- `includes/Utilisateur.php` - Added registration and admin check
- `includes/header.php` - Dynamic menus based on role
- `index.php` - Role-based redirection
- `assets/css/style.css` - New styles for notifications, user info, etc.
- All admin pages - Updated with admin_guard.php
- `README.md` - Updated documentation

---

## 🔑 Key Features

### Reservation Flow:
1. User sees book is unavailable (0 copies available)
2. User clicks "Réserver" button
3. Reservation created with status "En attente"
4. When admin processes a return for that book:
   - System checks for pending reservations
   - Updates reservation status to "Notifié"
   - Creates notification for user
5. User receives notification in their inbox
6. User can then borrow the book

### Access Control:
- **Admin pages**: Protected by `admin_guard.php`
  - If non-admin tries to access, redirected to `user_dashboard.php`
- **User pages**: Protected by `auth.php`
  - If admin tries to access user pages, redirected to admin `dashboard.php`

---

## 🛠️ Technical Details

### Password Security:
- All passwords hashed with `hash('sha256', $password)`
- Database stores 64-character SHA256 hashes
- Migration script converts plain text passwords to hashes

### Session Management:
- `$_SESSION['user_type']` determines access level
- Stored during login
- Checked on every page load

### Database Queries:
- All models use PDO prepared statements
- Protection against SQL injection
- Proper foreign key constraints

---

## 📊 Default Accounts

| Email | Password | Role | Access Level |
|-------|----------|------|--------------|
| admin@univ.dz | admin123 | Admin | Full access |
| ahmed@univ.dz | 123456 | Étudiant | User access |
| amina@univ.dz | 123456 | Enseignant | User access |

---

## 🎯 Next Steps (Optional Enhancements)

1. **Email Notifications**: Send emails when books become available
2. **Reservation Queue**: FIFO when multiple users reserve same book
3. **Reservation Expiry**: Auto-cancel if not borrowed within X days
4. **Loan History**: Track borrowing patterns
5. **Book Recommendations**: Based on borrowing history
6. **Mobile App**: Extend to mobile platform

---

## ⚠️ Important Notes

1. **Database Migration**: 
   - If you have an existing database, run `migrate_rbac.sql`
   - This will preserve your data while adding new features

2. **Password Reset**:
   - All existing passwords are now hashed
   - Users will need to use their original passwords (they'll be hashed on first login)
   - Or create new accounts via registration

3. **Admin Access**:
   - Only the admin account can access management pages
   - Students/Teachers are restricted to their personal dashboards

4. **Testing**:
   - Test both admin and user flows
   - Verify reservation → notification → borrow workflow

---

## 📞 Support

If you encounter any issues:
1. Check that MySQL is running
2. Verify database exists (`university_library`)
3. Ensure all files are uploaded correctly
4. Check file permissions
5. Enable PHP error display for debugging

---

**Developed with ❤️ for University Library Management**
