# Notification System Documentation

## Overview
The notification system provides a comprehensive way to send notifications to users through multiple channels including WhatsApp, Email, and In-App notifications.

## Features

### 1. Multi-Channel Support
- **WhatsApp**: Direct messaging via WhatsApp Business API
- **Email**: Email notifications (placeholder implementation)
- **In-App**: Internal application notifications

### 2. Notification Types
- `session_reminder`: Remind users about workout sessions
- `feedback_request`: Request feedback after sessions
- `motivation`: Motivational messages for inactive users
- `exercise_tip`: Exercise tips and advice
- `achievement`: Celebrate user achievements
- `system_update`: System announcements
- `custom`: Custom messages

### 3. Admin Interface
- **Notifications List**: View all notifications with filtering and search
- **Send Notifications**: Create and send notifications to multiple users
- **Bulk Actions**: Mark multiple notifications as read/unread, delete
- **Export**: Export notifications to CSV
- **Retry Failed**: Retry sending failed notifications

## Usage

### Sending Notifications Programmatically

```php
use App\Services\NotificationService;

$notificationService = app(NotificationService::class);

// Send immediate notification
$notificationService->sendNotification(
    $user,
    'session_reminder',
    'Workout Reminder',
    'Time for your daily workout! 💪',
    'whatsapp'
);

// Send scheduled notification
$notificationService->sendNotification(
    $user,
    'motivation',
    'Stay Motivated',
    'Keep pushing towards your goals!',
    'whatsapp',
    now()->addHours(2)
);
```

### Console Commands

#### Test Notifications
```bash
# Test with default user
php artisan notifications:test

# Test with specific user
php artisan notifications:test --user-id=1

# Test different types and channels
php artisan notifications:test --type=motivation --channel=email
```

#### Scheduled Notifications
```bash
# Send session reminders
php artisan notifications:send-scheduled --type=session-reminder

# Send motivational messages
php artisan notifications:send-scheduled --type=motivation

# Send exercise tips
php artisan notifications:send-scheduled --type=exercise-tips

# Send feedback requests
php artisan notifications:send-scheduled --type=feedback-request
```

### Admin Panel

1. **Access**: Navigate to Admin → Notifications
2. **View**: See all notifications with filters and search
3. **Send**: Create new notifications for single or multiple users
4. **Manage**: Mark as read, retry failed, delete notifications

## Database Schema

### notifications Table
```sql
- id (primary key)
- user_id (foreign key to users)
- type (notification type)
- title (notification title)
- message (notification content)
- channel (delivery channel)
- status (unread, read, pending, sent, failed)
- data (JSON metadata)
- sent_at (timestamp when sent)
- read_at (timestamp when read)
- created_at, updated_at
```

## Configuration

### Environment Variables
```env
# WhatsApp Business API
WHATSAPP_API_URL=
WHATSAPP_API_TOKEN=
WHATSAPP_PHONE_NUMBER_ID=

# Email (for future implementation)
MAIL_MAILER=smtp
MAIL_HOST=
MAIL_PORT=
MAIL_USERNAME=
MAIL_PASSWORD=
```

## Scheduled Tasks

Add to your server's cron job or use Laravel's task scheduler:

```bash
# Every hour
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```

In `app/Console/Kernel.php`:
```php
protected function schedule(Schedule $schedule)
{
    // Daily session reminders at 9 AM
    $schedule->command('notifications:send-scheduled --type=session-reminder')
             ->dailyAt('09:00');
    
    // Motivational messages every 3 days at 6 PM
    $schedule->command('notifications:send-scheduled --type=motivation')
             ->cron('0 18 */3 * *');
}
```

## Error Handling

- Failed notifications are logged with error details
- Retry mechanism for failed WhatsApp messages
- Graceful fallback for unsupported channels
- Comprehensive logging for debugging

## Future Enhancements

1. **Email Integration**: Implement actual email sending
2. **Push Notifications**: Mobile push notifications
3. **Templates**: Rich message templates with variables
4. **Analytics**: Delivery rates, open rates, engagement metrics
5. **A/B Testing**: Test different message variations
6. **Rate Limiting**: Prevent spam and abuse

## Troubleshooting

### Common Issues

1. **WhatsApp API Errors**
   - Check API credentials
   - Verify phone number format
   - Check API rate limits

2. **Database Errors**
   - Ensure notifications table exists
   - Check foreign key constraints
   - Verify user exists

3. **Queue Issues**
   - Check queue worker is running
   - Verify queue configuration
   - Check failed jobs table

### Debug Commands
```bash
# Check notification status
php artisan tinker
>>> App\Models\Notification::latest()->first()

# Test specific service
php artisan tinker
>>> app(App\Services\NotificationService::class)->sendNotification(...)
```

## Security Considerations

- User consent required for notifications
- Rate limiting to prevent abuse
- Secure API credentials storage
- User data privacy compliance
- Audit logging for admin actions 