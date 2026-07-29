# Smart Notes - Quick Start Guide

## Prerequisites
- XAMPP installed and running
- MySQL/MariaDB running
- PHP 7.4+
- Modern web browser

## Setup (5 minutes)

### 1. Initialize Database
```
Open: http://localhost/smart_notes/install.php
Expected: "Database and tables created successfully."
```

### 2. Verify Installation
```
Open: http://localhost/smart_notes/api/diagnostic.php
Check:
- "database_status": "connected"
- "tables" includes: users, notes, notifications
- "notes_columns" includes all required fields
```

### 3. Access the App
```
Open: http://localhost/smart_notes/public/home.html
Click "Get Started" or go to login.html
```

## Basic Usage

### Creating an Account
1. Click "Sign Up" on login page
2. Enter email and password
3. Click "Register"
4. Login with your credentials

### Creating a Note
1. Click "New Note" in header
2. Enter title and content
3. Choose type: "Note" or "Task"
4. (Optional) Set due date for tasks
5. Click "Create Note"

### Creating a Task (with reminders)
1. Click "New Note"
2. Set type to "Task"
3. Set due date (optional)
4. Click "Create Note"
5. When due date is within 24 hours, a notification appears

### Managing Notes/Tasks
- **Edit**: Click pencil icon (✏️)
- **Mark Done**: Click checkmark (✓) for incomplete tasks
- **Delete**: Click trash icon (🗑️)

### Notifications
- Bell icon (🔔) shows unread count
- Click to see latest notifications
- Click "Mark as read" button (✓) on notification
- Click "Show more" to see all notifications

## Common Tasks

### View All My Notes
1. Click "My Notes" in header
2. Notes sorted by priority:
   - Overdue tasks first
   - Then today's tasks
   - Then upcoming tasks
   - Then completed

### Check Upcoming Reminders
1. Click bell icon (🔔) in header
2. View latest 5 notifications
3. Click "Show more" for full list

### Mark Task Complete
1. Find task in My Notes
2. Click checkmark (✓) button
3. Task moves to "Done" section

### Edit Existing Note
1. Click pencil (✏️) on note card
2. Modify content
3. Click "Update Note"

## Troubleshooting

### Notes Not Appearing
1. Check: http://localhost/smart_notes/api/diagnostic.php
2. Verify database connection shows "connected"
3. Try refreshing page (Ctrl+F5)
4. Check browser console (F12 → Console tab) for errors

### Date Issues
- Dates are stored in server timezone
- datetime-local format automatically converts to server timezone
- All comparisons use server time

### Session/Login Issues
- Clear browser cookies
- Check browser console for errors
- Verify PHP sessions are enabled
- Run install.php again

### Can't Mark Tasks Done
- Only "Task" type notes can be marked done
- Task must not already be marked done
- Check browser console for errors

## File Organization

```
smart_notes/
├── public/              # Frontend files (HTML, CSS)
│   ├── home.html
│   ├── login.html
│   ├── register.html
│   ├── my_notes.html
│   ├── create_note.html
│   ├── notifications.html
│   └── style.css
├── api/                 # Backend endpoints
│   ├── list_notes.php
│   ├── create_note.php
│   ├── update_note.php
│   ├── update_task.php
│   ├── delete_note.php
│   ├── login.php
│   ├── register.php
│   ├── logout.php
│   ├── get_notifications.php
│   ├── mark_notification_read.php
│   ├── mark_reminder_shown.php
│   └── diagnostic.php
├── config/
│   └── database.php     # Database configuration
├── install.php          # Database setup
├── FIXES_APPLIED.md     # List of fixes
└── TROUBLESHOOTING.md   # Detailed troubleshooting
```

## Key Features

✨ **Complete Note Management**
- Create, edit, delete notes
- Categorize as notes or tasks
- Track completion status

📅 **Task Management**
- Set due dates for tasks
- Track by status (done, overdue, today, upcoming)
- Automatic status calculation

🔔 **Notifications**
- Automatic reminders when tasks near due date
- Mark notifications as read
- View notification history

👥 **User Authentication**
- Secure login/registration
- Per-user note storage
- Session-based auth

🎨 **Beautiful UI**
- Pastel purple/white design
- Glassmorphism effects
- Responsive layout
- Smooth animations

## Database Schema Quick Reference

### users table
- id, email, password

### notes table
- id, user_id, title, content, type, due_date, is_done, reminder_shown, created_at

### notifications table
- id, user_id, type, title, message, is_read, created_at

## API Quick Reference

All APIs return JSON with `success` boolean.

### GET /api/list_notes.php
Returns all user's notes with computed status.

### POST /api/create_note.php
**Params**: title, content, type, due_date (optional)

### POST /api/update_note.php
**Params**: id, title, content, type, due_date (optional)

### POST /api/update_task.php
**Params**: id (marks as_done=1)

### POST /api/delete_note.php
**Params**: id

### GET /api/get_notifications.php
Returns latest 5 notifications + unread count.

### POST /api/mark_notification_read.php
**Params**: notification_id (JSON)

## Tips & Tricks

💡 **Pro Tips**:
- Set due dates for important tasks to get notifications
- Use task type for actionable items, note type for information
- Check notifications regularly with the bell icon
- Edit notes anytime before you forget
- Delete completed tasks to keep your list clean

🔒 **Best Practices**:
- Use strong passwords
- Don't share your account
- Logout when using shared computers
- Backup important notes elsewhere if critical

## Support

For issues:
1. Check TROUBLESHOOTING.md
2. Run diagnostic.php
3. Check browser console (F12)
4. Review FIXES_APPLIED.md for known issues

All systems are fully compatible and tested!
