# 📡 API ENDPOINTS & REQUESTS

## Base URL
```
http://localhost:8000
```

## Authentication
Semua endpoints memerlukan authenticated user (middleware: `auth`).

---

## 🔔 DEADLINE NOTIFICATION ENDPOINTS

### 1. Get Deadline Notifications (Paginated)

**Endpoint:**
```
GET /notifications/deadline/index
```

**Method:** `GET`

**Headers:**
```
Content-Type: application/json
Accept: application/json
Authorization: Bearer {token} (jika menggunakan Sanctum)
```

**Query Parameters:**
```
page=1          # Page number (default: 1)
per_page=15     # Items per page (default: 15)
sort=created_at # Sort by (default: created_at)
order=desc      # Sort order (default: desc)
```

**Example Request:**
```bash
curl -X GET "http://localhost:8000/notifications/deadline/index?page=1" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -H "Cookie: LARAVEL_SESSION={session_id}"
```

**Example Response (200 OK):**
```json
{
  "data": [
    {
      "id": 101,
      "user_id": 1,
      "project_id": 5,
      "from_user_id": null,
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
      "created_at": "2026-04-17T00:15:00.000000Z",
      "updated_at": "2026-04-17T00:15:00.000000Z"
    },
    {
      "id": 102,
      "user_id": 1,
      "project_id": 5,
      "from_user_id": null,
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
      "created_at": "2026-04-17T00:10:00.000000Z",
      "updated_at": "2026-04-17T00:10:00.000000Z"
    }
  ],
  "links": {
    "first": "http://localhost:8000/notifications/deadline/index?page=1",
    "last": "http://localhost:8000/notifications/deadline/index?page=2",
    "prev": null,
    "next": "http://localhost:8000/notifications/deadline/index?page=2"
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 2,
    "path": "http://localhost:8000/notifications/deadline/index",
    "per_page": 15,
    "to": 15,
    "total": 27
  }
}
```

---

### 2. Get Unread Deadline Count

**Endpoint:**
```
GET /notifications/deadline/unread-count
```

**Method:** `GET`

**Headers:**
```
Content-Type: application/json
Accept: application/json
```

**Example Request:**
```bash
curl -X GET "http://localhost:8000/notifications/deadline/unread-count" \
  -H "Accept: application/json" \
  -H "Cookie: LARAVEL_SESSION={session_id}"
```

**Example Response (200 OK):**
```json
{
  "unread_count": 3
}
```

**Use Case:** Untuk menampilkan badge di navbar/notification bell icon

---

### 3. Mark All Deadline Notifications As Read

**Endpoint:**
```
POST /notifications/deadline/mark-all-read
```

**Method:** `POST`

**Headers:**
```
Content-Type: application/json
Accept: application/json
X-CSRF-TOKEN: {csrf_token}
```

**Body:** (empty, atau kosong)
```json
{}
```

**Example Request:**
```bash
curl -X POST "http://localhost:8000/notifications/deadline/mark-all-read" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -H "X-CSRF-TOKEN: {csrf_token}" \
  -H "Cookie: LARAVEL_SESSION={session_id}"
```

**Example Response (302 Redirect):**
```
Location: /notifications/deadline
Success: Semua notifikasi deadline sudah ditandai dibaca.
```

**Or JSON Response (200 OK):**
```json
{
  "message": "All deadline notifications marked as read"
}
```

---

### 4. Toggle Read Status for Single Notification

**Endpoint:**
```
POST /notifications/{id}/toggle-read
```

**Method:** `POST`

**URL Parameters:**
```
{id} = Notification ID (integer, required)
```

**Headers:**
```
Content-Type: application/json
Accept: application/json
X-CSRF-TOKEN: {csrf_token}
```

**Body:**
```json
{}
```

**Example Request:**
```bash
curl -X POST "http://localhost:8000/notifications/101/toggle-read" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -H "X-CSRF-TOKEN: {csrf_token}" \
  -H "Cookie: LARAVEL_SESSION={session_id}"
```

**Example Response (200 OK):**
```json
{
  "success": true,
  "is_read": true
}
```

**Or Redirect Response (302):**
```
Location: /notifications/deadline
Success: Notifikasi status diperbarui.
```

---

### 5. Delete Single Notification

**Endpoint:**
```
DELETE /notifications/{id}
```

**Method:** `DELETE`

**URL Parameters:**
```
{id} = Notification ID (integer, required)
```

**Headers:**
```
Content-Type: application/json
Accept: application/json
X-CSRF-TOKEN: {csrf_token}
```

**Body:**
```json
{}
```

**Example Request:**
```bash
curl -X DELETE "http://localhost:8000/notifications/101" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -H "X-CSRF-TOKEN: {csrf_token}" \
  -H "Cookie: LARAVEL_SESSION={session_id}"
```

**Example Response (200 OK):**
```json
{
  "success": true
}
```

**Or Response with Message:**
```json
{
  "message": "Notification deleted successfully"
}
```

---

## 📋 COMPLETE WORKFLOW EXAMPLE

### Scenario: User membuka aplikasi dan ingin melihat deadline notifications

**Step 1: Get unread count (untuk badge)**
```bash
curl -X GET "http://localhost:8000/notifications/deadline/unread-count"
# Response: {"unread_count": 3}
# Action: Display badge with "3" on navbar
```

**Step 2: User clicks notification bell, get recent notifications**
```bash
curl -X GET "http://localhost:8000/notifications/deadline/index?page=1&per_page=5"
# Response: Returns 5 most recent notifications
# Action: Display dropdown with notifications
```

**Step 3: User marks a notification as read**
```bash
curl -X POST "http://localhost:8000/notifications/101/toggle-read" \
  -H "X-CSRF-TOKEN: {csrf_token}"
# Response: {"success": true, "is_read": true}
# Action: Update UI, remove pulse indicator from notification
```

**Step 4: User clicks "View Task" button**
```bash
# Redirect ke: http://localhost:8000/tasks/42
# Display task detail page
```

**Step 5: User navigates to full notification page**
```bash
curl -X GET "http://localhost:8000/notifications/deadline/index"
# Response: All deadline notifications paginated
# Action: Display full page with all notifications
```

**Step 6: User marks all as read**
```bash
curl -X POST "http://localhost:8000/notifications/deadline/mark-all-read" \
  -H "X-CSRF-TOKEN: {csrf_token}"
# Response: Redirect atau JSON success
# Action: Refresh page, all notifications now marked read
```

---

## 🔄 JAVASCRIPT/FETCH EXAMPLES

### Example 1: Get Unread Count (Simple)
```javascript
// Update badge count setiap 5 menit
async function updateDeadlineCount() {
    try {
        const response = await fetch('/notifications/deadline/unread-count', {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        const badge = document.getElementById('deadline-badge');
        
        if (data.unread_count > 0) {
            badge.textContent = data.unread_count;
            badge.style.display = 'inline-block';
        } else {
            badge.style.display = 'none';
        }
    } catch (error) {
        console.error('Error updating badge:', error);
    }
}

// Initial load
updateDeadlineCount();

// Update every 5 minutes
setInterval(updateDeadlineCount, 300000);
```

### Example 2: Mark as Read (with Fetch)
```javascript
async function markNotificationAsRead(notificationId) {
    try {
        const response = await fetch(`/notifications/${notificationId}/toggle-read`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Update UI: remove pulse indicator, update styling
            const notificationElement = document.querySelector(`[data-notification-id="${notificationId}"]`);
            notificationElement.classList.remove('unread');
            notificationElement.classList.add('read');
            
            // Update badge count
            updateDeadlineCount();
            
            console.log('Notification marked as read');
        }
    } catch (error) {
        console.error('Error marking notification:', error);
    }
}
```

### Example 3: Get All Deadline Notifications (with Pagination)
```javascript
async function fetchDeadlineNotifications(page = 1) {
    try {
        const response = await fetch(`/notifications/deadline/index?page=${page}`, {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        
        // Display notifications
        const container = document.getElementById('notifications-container');
        container.innerHTML = '';
        
        data.data.forEach(notification => {
            const element = createNotificationElement(notification);
            container.appendChild(element);
        });
        
        // Display pagination links
        const pagination = document.getElementById('pagination');
        pagination.innerHTML = renderPagination(data.links, data.meta);
        
    } catch (error) {
        console.error('Error fetching notifications:', error);
    }
}

function createNotificationElement(notification) {
    const div = document.createElement('div');
    div.className = `notification ${notification.is_read ? 'read' : 'unread'}`;
    div.setAttribute('data-notification-id', notification.id);
    
    const badgeClass = notification.type === 'task_deadline_h0' 
        ? 'badge-urgent' 
        : 'badge-high';
    
    div.innerHTML = `
        <div class="notification-badge ${badgeClass}">
            ${notification.data.status_badge}
        </div>
        <div class="notification-content">
            <h3>${notification.data.task_title}</h3>
            <p>${notification.message}</p>
            <small>${new Date(notification.created_at).toLocaleString()}</small>
        </div>
        <div class="notification-actions">
            <button onclick="viewTask('${notification.action_url}')">👁️</button>
            <button onclick="markNotificationAsRead(${notification.id})">✓</button>
            <button onclick="deleteNotification(${notification.id})">🗑️</button>
        </div>
    `;
    
    return div;
}
```

### Example 4: Delete Notification
```javascript
async function deleteNotification(notificationId) {
    if (!confirm('Hapus notifikasi ini?')) return;
    
    try {
        const response = await fetch(`/notifications/${notificationId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Remove from UI
            const element = document.querySelector(`[data-notification-id="${notificationId}"]`);
            element.remove();
            
            // Update badge count
            updateDeadlineCount();
            
            console.log('Notification deleted');
        }
    } catch (error) {
        console.error('Error deleting notification:', error);
    }
}
```

---

## 🛡️ ERROR HANDLING

### 401 Unauthorized
```json
{
  "message": "Unauthenticated."
}
```
**Solution:** User belum login, redirect ke login page

### 403 Forbidden
```json
{
  "message": "This action is unauthorized."
}
```
**Solution:** User tidak memiliki permission, check authorization

### 404 Not Found
```json
{
  "message": "The notification could not be found."
}
```
**Solution:** Notification ID tidak valid, verify ID

### 422 Unprocessable Entity
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "field_name": ["Error message"]
  }
}
```
**Solution:** Validation error, check request parameters

### 500 Server Error
```json
{
  "message": "Server error occurred"
}
```
**Solution:** Check server logs: `tail -f storage/logs/laravel.log`

---

## 📱 MOBILE APP INTEGRATION

### iOS Swift Example
```swift
import Alamofire

func getDeadlineNotifications() {
    let url = "http://api.example.com/notifications/deadline/index"
    let headers: HTTPHeaders = [
        "Accept": "application/json",
        "Authorization": "Bearer \(authToken)"
    ]
    
    AF.request(url, headers: headers).response { response in
        switch response.result {
        case .success(let data):
            if let jsonData = data {
                let decoder = JSONDecoder()
                let notifications = try decoder.decode(NotificationResponse.self, from: jsonData)
                // Display notifications
            }
        case .failure(let error):
            print("Error: \(error)")
        }
    }
}
```

### Android Kotlin Example
```kotlin
import retrofit2.http.GET
import retrofit2.http.POST
import okhttp3.OkHttpClient
import retrofit2.Retrofit
import retrofit2.converter.gson.GsonConverterFactory

interface NotificationService {
    @GET("notifications/deadline/index")
    suspend fun getDeadlineNotifications(): Response<NotificationResponse>
    
    @GET("notifications/deadline/unread-count")
    suspend fun getUnreadCount(): Response<UnreadCountResponse>
    
    @POST("notifications/{id}/toggle-read")
    suspend fun toggleRead(@Path("id") id: Int): Response<ToggleResponse>
}

class ApiClient {
    companion object {
        fun getNotificationService(): NotificationService {
            val okHttpClient = OkHttpClient()
            val retrofit = Retrofit.Builder()
                .baseUrl("http://api.example.com/")
                .addConverterFactory(GsonConverterFactory.create())
                .client(okHttpClient)
                .build()
            
            return retrofit.create(NotificationService::class.java)
        }
    }
}
```

---

## 🧪 TESTING WITH POSTMAN

### 1. Create Collection "Deadline Notifications"

### 2. Setup Environment Variables
```
{{base_url}} = http://localhost:8000
{{csrf_token}} = [get from application]
{{session_id}} = [get from browser cookies]
```

### 3. Create Requests

#### Request 1: Get Unread Count
- **Type:** GET
- **URL:** {{base_url}}/notifications/deadline/unread-count
- **Headers:**
  - Accept: application/json
- **Cookie:** LARAVEL_SESSION={{session_id}}

#### Request 2: Get All Notifications
- **Type:** GET
- **URL:** {{base_url}}/notifications/deadline/index?page=1
- **Headers:**
  - Accept: application/json
- **Cookie:** LARAVEL_SESSION={{session_id}}

#### Request 3: Toggle Read
- **Type:** POST
- **URL:** {{base_url}}/notifications/101/toggle-read
- **Headers:**
  - X-CSRF-TOKEN: {{csrf_token}}
  - Accept: application/json
- **Cookie:** LARAVEL_SESSION={{session_id}}

#### Request 4: Delete Notification
- **Type:** DELETE
- **URL:** {{base_url}}/notifications/101
- **Headers:**
  - X-CSRF-TOKEN: {{csrf_token}}
  - Accept: application/json
- **Cookie:** LARAVEL_SESSION={{session_id}}

---

## 📊 RATE LIMITING (Optional Future Implementation)

```php
// In routes:
Route::middleware(['throttle:60,1'])->group(function () {
    Route::get('/notifications/deadline/unread-count', ...);
    Route::get('/notifications/deadline/index', ...);
});
```

Limits: 60 requests per 1 minute per IP

---

Semua API endpoints sudah siap untuk diintegrasikan dengan frontend, mobile app, atau third-party services! 🚀
