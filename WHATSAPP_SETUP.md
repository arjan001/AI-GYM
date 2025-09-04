# WhatsApp Business API Setup Guide

## Overview
This guide explains how to set up and configure the WhatsApp Business API integration for the Gym Coach system.

## Prerequisites

1. **Meta Developer Account**: Create an account at [developers.facebook.com](https://developers.facebook.com)
2. **WhatsApp Business App**: Create a WhatsApp Business app in your Meta developer account
3. **Phone Number**: A verified phone number for your WhatsApp Business account
4. **Business Verification**: Complete Meta's business verification process

## Configuration Steps

### 1. Environment Variables

Add these variables to your `.env` file:

```env
# WhatsApp Business API Configuration
WHATSAPP_API_URL=https://graph.facebook.com
WHATSAPP_ACCESS_TOKEN=your_access_token_here
WHATSAPP_PHONE_NUMBER_ID=your_phone_number_id
WHATSAPP_VERSION=v18.0
WHATSAPP_APP_SECRET=your_app_secret_here
WHATSAPP_VERIFY_TOKEN=your_custom_verify_token
WHATSAPP_WEBHOOK_URL=https://yourdomain.com/whatsapp/incoming
```

### 2. Getting Your Credentials

#### Access Token
1. Go to your Meta Developer Console
2. Navigate to your WhatsApp Business app
3. Go to "System Users" → "Add System User"
4. Generate a system user access token
5. Copy the token to `WHATSAPP_ACCESS_TOKEN`

#### Phone Number ID
1. In your WhatsApp Business app
2. Go to "WhatsApp" → "Getting Started"
3. Copy the "Phone number ID" to `WHATSAPP_PHONE_NUMBER_ID`

#### App Secret
1. In your Meta Developer Console
2. Go to "Settings" → "Basic"
3. Copy the "App Secret" to `WHATSAPP_APP_SECRET`

#### Verify Token
1. Create a custom verification token (any string you choose)
2. Use this for `WHATSAPP_VERIFY_TOKEN`

### 3. Webhook Setup

#### Webhook URL
Set your webhook URL to: `https://yourdomain.com/whatsapp/incoming`

#### Webhook Verification
1. Set the verify token in Meta's webhook configuration
2. Use the same token as `WHATSAPP_VERIFY_TOKEN`
3. The system will handle verification at `/whatsapp/verify`

#### Webhook Fields
Subscribe to these webhook fields:
- `messages`
- `message_deliveries`
- `message_reads`

## Testing the Integration

### 1. Test API Connection
```bash
php artisan whatsapp:test-api
```

### 2. Test Message Sending
```bash
php artisan whatsapp:test-api --phone=+1234567890 --message="Hello World"
```

### 3. Test Webhook
Send a POST request to `/whatsapp/incoming` with sample WhatsApp webhook data.

## API Features

### Message Types Supported
- **Text Messages**: Basic text communication
- **Media Messages**: Images, videos, documents
- **Template Messages**: Pre-approved message templates
- **Interactive Messages**: Buttons, lists (future enhancement)

### Rate Limiting
- Maximum 5 messages per minute per phone number
- Automatic rate limiting with cache-based tracking
- Configurable limits in the service

### Error Handling
- Comprehensive error logging
- Automatic retry mechanisms
- Detailed error codes and messages

## Security Features

### Webhook Verification
- HMAC-SHA256 signature verification
- App secret validation
- Secure webhook handling

### Rate Limiting
- Per-phone number rate limiting
- Cache-based tracking
- Configurable limits

### Input Validation
- Phone number formatting and validation
- Message content sanitization
- API response validation

## Troubleshooting

### Common Issues

#### 1. "API connection failed"
- Check `WHATSAPP_ACCESS_TOKEN` is correct
- Verify `WHATSAPP_PHONE_NUMBER_ID` exists
- Ensure your Meta app is approved

#### 2. "Rate limit exceeded"
- Wait for the rate limit to reset (1 minute)
- Check if you're sending too many messages
- Verify rate limiting configuration

#### 3. "Webhook verification failed"
- Check `WHATSAPP_VERIFY_TOKEN` matches Meta's configuration
- Verify webhook URL is accessible
- Check webhook signature verification

#### 4. "Phone number not found"
- Ensure phone number includes country code
- Check phone number format (remove +, spaces, etc.)
- Verify the number is registered on WhatsApp

### Debug Commands

```bash
# Check configuration status
php artisan whatsapp:test-api

# Test specific phone number
php artisan whatsapp:test-api --phone=+31612345678 --message="Test"

# Check logs
tail -f storage/logs/laravel.log | grep WhatsApp
```

### Log Files
- All WhatsApp API calls are logged to `storage/logs/laravel.log`
- Look for entries with "WhatsApp" prefix
- Check for error codes and detailed error messages

## Production Considerations

### 1. Security
- Use HTTPS for all webhook URLs
- Keep app secrets secure
- Implement proper access controls

### 2. Monitoring
- Set up alerts for API failures
- Monitor rate limiting
- Track message delivery rates

### 3. Scaling
- Implement queue workers for message processing
- Use Redis for rate limiting
- Consider multiple phone numbers for high volume

### 4. Compliance
- Follow WhatsApp Business Policy
- Implement user consent management
- Handle opt-outs properly

## Support

For technical issues:
1. Check the logs first
2. Use the test commands
3. Verify configuration
4. Check Meta's developer documentation

For WhatsApp Business issues:
1. Contact Meta Business Support
2. Check WhatsApp Business Policy
3. Verify your business account status 