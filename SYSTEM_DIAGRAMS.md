# 📊 SISTEM DIAGRAM & FLOWCHART

## 1. OVERALL SYSTEM ARCHITECTURE

```
┌─────────────────────────────────────────────────────────────────────┐
│                     TASK DEADLINE NOTIFICATION SYSTEM                 │
└─────────────────────────────────────────────────────────────────────┘

┌─────────────────────┐
│  DATABASE (MySQL)   │
├─────────────────────┤
│ • tasks             │ ◄─── deadline, notified_h0, notified_h1
│ • notifications     │ ◄─── type, title, message, is_read, data
│ • task_user         │ ◄─── pivot table untuk assignees
│ • users             │ ◄─── user information
└─────────────────────┘
         △
         │
         │ (Read/Write)
         │
    ┌────┴────────────────────────────────────┬──────────────────┐
    │                                          │                  │
    
┌───────────────────────┐      ┌──────────────────────┐   ┌─────────────────┐
│  SCHEDULER (Cron)     │      │  EVENT LISTENERS     │   │  WEB SERVER     │
├───────────────────────┤      ├──────────────────────┤   ├─────────────────┤
│ • Runs at 00:00       │      │ • TaskUpdated Event  │   │ • NotificationC │
│ • send:deadline-      │      │ • Creates real-time  │   │ • Routes        │
│   reminders command   │      │   notifications      │   │ • Blade Views   │
│ • Creates daily bulk  │      │ • When deadline      │   │ • AJAX APIs     │
│   notifications       │      │   changes            │   │                 │
└───────────────────────┘      └──────────────────────┘   └─────────────────┘
         │                            │                            │
         └────────────┬───────────────┼────────────┬───────────────┘
                      │               │            │
                      ▼               ▼            ▼
            ┌──────────────────────────────────────────────┐
            │     NOTIFICATIONS CREATED & STORED IN DB     │
            └──────────────────────────────────────────────┘
                      │
        ┌─────────────┼─────────────┐
        │             │             │
        ▼             ▼             ▼
    ┌────────┐  ┌────────┐  ┌────────┐
    │ Badge  │  │ Page   │  │ Email  │
    │ Navbar │  │Notif   │  │(Future)│
    └────────┘  └────────┘  └────────┘
```

---

## 2. NOTIFICATION CREATION FLOW

```
START
  │
  ├─► Task Created/Updated with Deadline
  │     │
  │     ├─► Event TaskUpdated Fired
  │     │     │
  │     │     └─► Listener: CreateDeadlineNotificationListener
  │     │           │
  │     │           ├─► Check: Is deadline H-0 or H-1?
  │     │           │     │
  │     │           │     ├─► YES: Create notification for each assignee
  │     │           │     │     │
  │     │           │     │     └─► Store in DB (notifications table)
  │     │           │     │
  │     │           │     └─► NO: Skip
  │     │           │
  │     │           └─► Done (Real-time, immediate)
  │     │
  │     └─► OR: Scheduled Command (send:deadline-reminders)
  │           │
  │           └─► Runs Daily at 00:00
  │                 │
  │                 ├─► Query: Tasks with deadline H-0 and H-1
  │                 │   - WHERE deadline = TODAY AND notified_h0 = false
  │                 │   - OR deadline = TOMORROW AND notified_h1 = false
  │                 │   - WHERE status != 'completed'
  │                 │
  │                 ├─► For Each Task:
  │                 │   - Get all assignees
  │                 │   - For each assignee:
  │                 │     * Create notification
  │                 │     * Store: user_id, type, title, message, data
  │                 │
  │                 ├─► Update Task Flags:
  │                 │   - notified_h0 = true
  │                 │   - notified_h1 = true
  │                 │
  │                 └─► Prevent duplicate notifications
  │
  ▼
END

```

---

## 3. NOTIFICATION DISPLAY FLOW

```
USER ACTION
  │
  ├─► Navigate to /notifications/deadline
  │     │
  │     └─► NotificationController::getDeadlineNotifications()
  │           │
  │           ├─► Query:
  │           │   SELECT * FROM notifications
  │           │   WHERE user_id = {user_id}
  │           │   AND type IN ('task_deadline_h0', 'task_deadline_h1')
  │           │   ORDER BY (priority) DESC, created_at DESC
  │           │   LIMIT 15 (pagination)
  │           │
  │           ├─► Count unread:
  │           │   SELECT COUNT(*) FROM notifications
  │           │   WHERE user_id = {user_id}
  │           │   AND type IN (...)
  │           │   AND is_read = false
  │           │
  │           └─► Pass to Blade: compact('notifications', 'unreadCount')
  │
  ▼
RENDER BLADE (deadline.blade.php)
  │
  ├─► Show header with "Mark All As Read" button
  │
  ├─► For Each Notification:
  │   │
  │   ├─► Determine styling:
  │   │   - If type = task_deadline_h0: RED badge (🔴 HARI INI)
  │   │   - If type = task_deadline_h1: ORANGE badge (🟠 BESOK)
  │   │
  │   ├─► Display:
  │   │   - Badge (H-0 or H-1)
  │   │   - Task title
  │   │   - Message
  │   │   - Details (deadline, project, priority)
  │   │   - Action buttons (View, Mark Read, Delete)
  │   │
  │   └─► Display pulse indicator if unread
  │
  ├─► Show pagination if more than 15 notifications
  │
  └─► Show help info box
        │
        └─► User can click action buttons:
              │
              ├─► View: Go to task page
              │   POST /tasks/{id}
              │
              ├─► Mark Read: Toggle is_read flag
              │   POST /notifications/{id}/toggle-read
              │
              └─► Delete: Remove notification
                  DELETE /notifications/{id}

RESULT
  │
  ▼
NOTIFICATION MANAGED BY USER
```

---

## 4. DATA FLOW DIAGRAM

```
┌──────────────────────────────────────────────────────────────────┐
│                          TASKS TABLE                              │
├──────────────────────────────────────────────────────────────────┤
│ id | judul | deadline | notified_h0 | notified_h1 | status | ... │
├──────────────────────────────────────────────────────────────────┤
│ 1  | Task A | 2026-04-18 |    false   |    false    | pending │   │
│ 2  | Task B | 2026-04-18 |    true    |    false    | pending │   │
│ 3  | Task C | 2026-04-19 |    false   |    true     | pending │   │
└──────────────────────────────────────────────────────────────────┘
     │       │       │
     │       │       │
     │       │       └──► deadline = 2026-04-18 (HARI INI)
     │       │
     │       └──► Linked via notifications
     │
     ▼
┌──────────────────────────────────────────────────────────────────┐
│                      TASK_USER PIVOT TABLE                       │
├──────────────────────────────────────────────────────────────────┤
│ task_id | user_id |      │
├──────────────────────────────────────────────────────────────────┤
│    1    |    1    | ◄─── Task 1 assigned to User 1              │
│    1    |    2    | ◄─── Task 1 assigned to User 2              │
│    2    |    3    | ◄─── Task 2 assigned to User 3              │
└──────────────────────────────────────────────────────────────────┘
     │       │
     │       └──► user_id -> references users table
     │
     └──► Used to create separate notifications for each assignee
          (NOT merged into one notification)
          
     ▼
┌──────────────────────────────────────────────────────────────────┐
│                    NOTIFICATIONS TABLE                            │
├──────────────────────────────────────────────────────────────────┤
│ id | user_id | type | title | message | is_read | data | ... │
├──────────────────────────────────────────────────────────────────┤
│ 101 |    1    | task_deadline_h0 | ⚠️ Task... | Task A deadline today | false | {...} │
│ 102 |    2    | task_deadline_h0 | ⚠️ Task... | Task A deadline today | false | {...} │
│ 103 |    3    | task_deadline_h1 | 📅 Task... | Task B deadline tomorrow | true | {...} │
└──────────────────────────────────────────────────────────────────┘
     │
     │ One notification per assignee per task
     │ Not merged!
     │
     ▼
DISPLAYED IN UI (Each notification separately)
```

---

## 5. STATE TRANSITION DIAGRAM

```
Task Deadline Notification Lifecycle:

┌─────────────────┐
│   TASK CREATED  │
│ (no deadline or │
│  deadline > 2d) │
└────────┬────────┘
         │
         │ (Deadline set to H-1 or H-0)
         ▼
┌──────────────────────────┐
│ PENDING NOTIFICATION     │
│ notified_h1 = false      │
│ notified_h0 = false      │
│ (No notification sent)   │
└────────┬─────────────────┘
         │
         │ (Scheduler runs OR Task deadline updated)
         ▼
┌──────────────────────────────┐
│ NOTIFIED STATE               │
│ notified_h1 = true  (if H-1) │
│ notified_h0 = true  (if H-0) │
│ Notification created ✅      │
│ User receives alert          │
└────────┬─────────────────────┘
         │
         │ (User reads notification)
         ▼
┌──────────────────────────────┐
│ ACKNOWLEDGED                 │
│ is_read = true               │
│ (But still in DB for history)│
└────────┬─────────────────────┘
         │
         │ (User or auto-cleanup)
         ▼
┌──────────────────────────────┐
│ DELETED / ARCHIVED           │
│ Notification removed         │
└──────────────────────────────┘

NOTE: Notification doesn't disappear when task is completed.
      It stays for historical record until user deletes it.
```

---

## 6. TIMING DIAGRAM

```
              TIME ────────────────────────────────────────────────
              │
              │
    TODAY     │  TOMORROW  │  DAY AFTER TOMORROW
    (H-0)     │   (H-1)    │
              │            │
  ┌───────────┼────────────┼────────────────────┐
  │           │            │                    │
  │ MORNING   │ MIDNIGHT   │ MIDNIGHT           │
  │ 06:00     │ 00:00      │ 00:00              │
  │           │            │                    │
  └───────────┼────────────┼────────────────────┘
              │            │
              │            │
        SCHEDULER  NOTIFICATION
        RUNS AT    FOR TASK WITH
        00:00      DEADLINE TODAY
              │    (H-0)
              │    │
              │    ├─► Task has deadline TODAY
              │    ├─► notified_h0 = false
              │    ├─► Create notification
              │    ├─► Update notified_h0 = true
              │    ▼
              │    Notification appears in UI
              │    User sees red badge 🔴
              │
              ├─► Plus:
              │    Task has deadline TOMORROW (H-1)
              │    notified_h1 = false
              │    Create notification
              │    Update notified_h1 = true
              │    Notification appears in UI
              │    User sees orange badge 🟠
              │
              ▼
         24 HOURS LATER
         (NEXT DAY)
              │
              ├─► H-1 task becomes H-0
              │    But notified_h1 is already true
              │    So it won't create duplicate
              │    (Already sent yesterday as H-1)
              │
              └─► Next day H-1 tasks get notifications
                  (from the day after tomorrow)
```

---

## 7. API RESPONSE EXAMPLES

### GET /notifications/deadline/unread-count

```json
{
  "unread_count": 3
}
```

### GET /notifications/deadline/index (Paginated)

```json
{
  "data": [
    {
      "id": 101,
      "user_id": 1,
      "project_id": 5,
      "type": "task_deadline_h0",
      "title": "⚠️ Task Deadline Hari Ini!",
      "message": "Task \"Finish Project\" harus diselesaikan HARI INI!",
      "action_url": "/tasks/42",
      "is_read": false,
      "data": {
        "task_id": 42,
        "task_title": "Finish Project",
        "deadline": "2026-04-17",
        "priority": "high",
        "project_name": "Website Redesign",
        "notification_type": "task_deadline_h0",
        "status_badge": "🔴 HARI INI",
        "color": "red"
      },
      "created_at": "2026-04-17T00:15:00Z",
      "updated_at": "2026-04-17T00:15:00Z"
    },
    {
      "id": 102,
      "user_id": 1,
      "project_id": 5,
      "type": "task_deadline_h1",
      "title": "📅 Task Deadline Besok",
      "message": "Task \"Review Code\" akan deadline BESOK. Jangan lupa dikerjakan!",
      "action_url": "/tasks/43",
      "is_read": false,
      "data": {
        "task_id": 43,
        "task_title": "Review Code",
        "deadline": "2026-04-18",
        "priority": "medium",
        "project_name": "Website Redesign",
        "notification_type": "task_deadline_h1",
        "status_badge": "🟠 BESOK",
        "color": "red"
      },
      "created_at": "2026-04-17T00:10:00Z",
      "updated_at": "2026-04-17T00:10:00Z"
    }
  ],
  "links": {
    "first": "...",
    "last": "...",
    "prev": null,
    "next": "..."
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 2,
    "per_page": 15,
    "to": 15,
    "total": 27
  }
}
```

---

## 8. DATABASE QUERY VISUALIZATION

```
Skenario: Hari Ini adalah 17 April 2026

QUERY 1: Tasks dengan deadline BESOK (H-1)
────────────────────────────────────────────
SELECT * FROM tasks
WHERE DATE(deadline) = '2026-04-18'       /* BESOK */
AND notified_h1 = false
AND status != 'completed'
WITH (assignees, project)

RESULT:
┌─────┬─────────────────┬────────────┬─────────────┐
│ id  │ judul           │ deadline   │ notified_h1 │
├─────┼─────────────────┼────────────┼─────────────┤
│ 42  │ Fix Bug Report  │ 2026-04-18 │ false       │
│ 43  │ Deploy to Prod  │ 2026-04-18 │ false       │
│ 45  │ Review PR       │ 2026-04-18 │ false       │
└─────┴─────────────────┴────────────┴─────────────┘

QUERY 2: Tasks dengan deadline HARI INI (H-0)
──────────────────────────────────────────────
SELECT * FROM tasks
WHERE DATE(deadline) = '2026-04-17'       /* HARI INI */
AND notified_h0 = false
AND status != 'completed'
WITH (assignees, project)

RESULT:
┌─────┬──────────────────┬────────────┬─────────────┐
│ id  │ judul            │ deadline   │ notified_h0 │
├─────┼──────────────────┼────────────┼─────────────┤
│ 41  │ Finalize Report  │ 2026-04-17 │ false       │
│ 44  │ Client Meeting   │ 2026-04-17 │ false       │
└─────┴──────────────────┴────────────┴─────────────┘

COMBINE: Union queries
───────────────────────

Result: 5 tasks total
- 3 tasks dengan deadline besok (H-1)
- 2 tasks dengan deadline hari ini (H-0)

For each task, get assignees:
SELECT users.* FROM users
INNER JOIN task_user ON task_user.user_id = users.id
WHERE task_user.task_id IN (42, 43, 45, 41, 44)

Result: Let's say:
- Task 42: assigned to User 1, User 2
- Task 43: assigned to User 1, User 3
- Task 45: assigned to User 2
- Task 41: assigned to User 1
- Task 44: assigned to User 3

Total notifications to create:
- Task 42: 2 notifications (User 1, User 2)
- Task 43: 2 notifications (User 1, User 3)
- Task 45: 1 notification  (User 2)
- Task 41: 1 notification  (User 1)
- Task 44: 1 notification  (User 3)
────────────────────────
TOTAL: 7 notifications

Notifications created in DB:
┌──────┬─────────┬──────────────────────┬──────────┐
│ id   │ user_id │ type                 │ is_read  │
├──────┼─────────┼──────────────────────┼──────────┤
│ 1001 │    1    │ task_deadline_h1     │ false    │
│ 1002 │    2    │ task_deadline_h1     │ false    │
│ 1003 │    1    │ task_deadline_h1     │ false    │
│ 1004 │    3    │ task_deadline_h1     │ false    │
│ 1005 │    2    │ task_deadline_h1     │ false    │
│ 1006 │    1    │ task_deadline_h0     │ false    │
│ 1007 │    3    │ task_deadline_h0     │ false    │
└──────┴─────────┴──────────────────────┴──────────┘

User 1 sees: 3 deadline notifications (Tasks 42, 43, 41)
User 2 sees: 2 deadline notifications (Tasks 42, 45)
User 3 sees: 2 deadline notifications (Tasks 43, 44)
```

---

Diagram-diagram di atas menjelaskan flow lengkap sistem notifikasi deadline task dari database hingga UI! 🎉
