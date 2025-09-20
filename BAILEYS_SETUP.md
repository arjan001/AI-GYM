# Baileys WhatsApp Integration Setup

This document explains how to set up and use the Baileys WhatsApp integration for the Gym Coach application.

## Overview

The Baileys integration provides an alternative WhatsApp transport method using the Baileys library, which allows for more flexible WhatsApp bot functionality without requiring the official WhatsApp Business API.

## Prerequisites

- Node.js v18+ installed
- PHP 8.2+ with Laravel
- MySQL database
- WhatsApp account for testing

## Installation

### 1. Install Dependencies

The npm dependencies are already installed. If you need to reinstall:

```bash
npm install
```

### 2. Environment Configuration

Copy the Baileys environment file:

```bash
cp .env.baileys.example .env.baileys
```

Update the `.env.baileys` file with your configuration:

```env
PORT=3000
API_KEY=gym-coach-secret-key-2024
SESSION_NAME=gym-coach
```

### 3. Laravel Environment

Add these variables to your Laravel `.env` file:

```env
# Baileys WhatsApp Service Configuration
BAILEYS_SERVICE_URL=http://localhost:3000
BAILEYS_API_KEY=gym-coach-secret-key-2024
BAILEYS_SESSION_NAME=gym-coach
BAILEYS_ENABLED=false
```

## Usage

### Starting the Services

#### Option 1: Using the Startup Scripts

**Windows Batch:**
```bash
start-services.bat
```

**PowerShell:**
```powershell
.\start-services.ps1
```

#### Option 2: Manual Startup

**Terminal 1 - Laravel Server:**
```bash
php artisan serve
```

**Terminal 2 - Baileys Service:**
```bash
npm run baileys:start
```

### Admin Panel Configuration

1. Navigate to `http://localhost:8000/admin/settings`
2. Go to the "Integrations" tab
3. Configure the Baileys settings:
   - **Service URL**: `http://localhost:3000`
   - **API Key**: `gym-coach-secret-key-2024`
   - **Session Name**: `gym-coach`
   - **Enabled**: Check to enable Baileys

4. Click "Test Baileys Connection" to verify the setup

### WhatsApp Setup

1. Start the Baileys service
2. Scan the QR code displayed in the terminal with your WhatsApp mobile app
3. Once connected, the service will be ready to send/receive messages

## API Endpoints

The Baileys service provides the following endpoints:

### Health Check
```
GET /api/status
Authorization: Bearer {API_KEY}
```

### Session Status
```
GET /api/session/{sessionName}/status
Authorization: Bearer {API_KEY}
```

### Initialize Session
```
POST /api/session/initialize
Authorization: Bearer {API_KEY}
Content-Type: application/json

{
  "session": "gym-coach"
}
```

### Send Message
```
POST /api/send-message
Authorization: Bearer {API_KEY}
Content-Type: application/json

{
  "session": "gym-coach",
  "phone": "1234567890",
  "message": "Hello from Gym Coach!",
  "options": {}
}
```

### Send Media
```
POST /api/send-media
Authorization: Bearer {API_KEY}
Content-Type: application/json

{
  "session": "gym-coach",
  "phone": "1234567890",
  "media": "https://example.com/image.jpg",
  "caption": "Exercise demonstration",
  "type": "image"
}
```

## Integration with Laravel

The `BaileysService` class handles communication with the Baileys service:

```php
use App\Services\BaileysService;

$baileysService = app(BaileysService::class);

// Send a message
$result = $baileysService->sendMessage('1234567890', 'Hello!');

// Send media
$result = $baileysService->sendMedia('1234567890', 'https://example.com/image.jpg', 'Caption', 'image');

// Check if service is available
$isAvailable = $baileysService->isAvailable();
```

## Automatic Fallback

The `WhatsAppService` automatically uses Baileys when enabled, falling back to the WhatsApp Business API if Baileys is unavailable:

```php
// This will use Baileys if enabled and available, otherwise WhatsApp Business API
$whatsappService->sendMessage('1234567890', 'Hello!');
```

## Testing

### Test Baileys Connection
```bash
php artisan integrations:test-baileys
```

### Test WhatsApp Service
```bash
php artisan whatsapp:test
```

## Troubleshooting

### Common Issues

1. **QR Code Not Appearing**
   - Ensure the Baileys service is running
   - Check the terminal output for errors
   - Verify the session name matches your configuration

2. **Connection Failed**
   - Check if the API key matches in both `.env.baileys` and Laravel `.env`
   - Verify the service URL is correct
   - Ensure no firewall is blocking port 3000

3. **Messages Not Sending**
   - Verify WhatsApp session is connected (check session status)
   - Ensure phone numbers are in correct format (without +, with country code)
   - Check Laravel logs for errors

### Logs

- **Baileys Service**: Check the terminal where the service is running
- **Laravel**: Check `storage/logs/laravel.log`

## Security Notes

- Keep your API key secure and don't commit it to version control
- Use HTTPS in production
- Regularly rotate API keys
- Monitor for unauthorized access

## Production Deployment

For production deployment:

1. Use a process manager like PM2 for the Baileys service
2. Set up proper logging and monitoring
3. Use environment-specific configuration
4. Implement proper error handling and retry logic
5. Set up health checks and auto-restart mechanisms

## Support

For issues or questions:
1. Check the logs first
2. Verify configuration
3. Test individual components
4. Check the Baileys documentation: https://github.com/WhiskeySockets/Baileys