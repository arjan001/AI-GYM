# Gym Coach WhatsApp Bot - Complete Setup Guide

## 🚀 Quick Start

### Prerequisites
- **XAMPP** (Apache + MySQL + PHP 8.1+)
- **Node.js** (v18+)
- **Composer** (PHP dependency manager)
- **Git**

### 1. Database Setup

```bash
# Start XAMPP services
# - Apache
# - MySQL

# Create database
mysql -u root -p
CREATE DATABASE gratum;
exit
```

### 2. Laravel Setup

```bash
# Install PHP dependencies
composer install

# Environment setup
cp .env.example .env
# Edit .env file with your database credentials

# Generate app key
php artisan key:generate

# Run migrations
php artisan migrate

# Create storage link
php artisan storage:link

# Seed database (optional)
php artisan db:seed
```

### 3. Node.js Baileys Service Setup

```bash
# Install Node.js dependencies
npm install

# Start Baileys WhatsApp service
npm run baileys:start
# OR manually:
# $env:PORT="3000"; $env:API_KEY="gym-coach-secret-key-2024"; $env:SESSION_NAME="gym-coach"; node baileys-service-example.js
```

### 4. Start Laravel Application

```bash
# Start Laravel server
php artisan serve --host=127.0.0.1 --port=8000
```

### 5. WhatsApp Connection

1. **Visit Admin Dashboard**: `http://localhost:8000/admin/dashboard`
2. **Find "WhatsApp Connection" card** - Shows QR code
3. **Scan QR with WhatsApp**:
   - Open WhatsApp on your phone
   - Go to Settings → Linked Devices
   - Tap "Link a Device"
   - Scan the QR code from dashboard
4. **Once Connected**: Your phone number becomes the bot

## 🔧 Configuration

### Environment Variables (.env)

```env
# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gratum
DB_USERNAME=root
DB_PASSWORD=

# Baileys WhatsApp Service
BAILEYS_SERVICE_URL=http://localhost:3000
BAILEYS_API_KEY=gym-coach-secret-key-2024
BAILEYS_SESSION_NAME=gym-coach
BAILEYS_ENABLED=true

# AI Image Generation (OpenAI)
OPENAI_API_KEY=your_openai_api_key_here
OPENAI_MODEL=dall-e-3
```

### Baileys Service (.env.baileys)

```env
PORT=3000
API_KEY=gym-coach-secret-key-2024
SESSION_NAME=gym-coach
```

## 📱 How It Works

### Message Flow
```
User WhatsApp → Your Phone → Baileys Service → Laravel → AI Processing → Response → Baileys → Your Phone → User
```

### Features
- **Conversation Management**: Track user states and progress
- **Exercise Generation**: AI-powered workout plans
- **Image Generation**: AI creates exercise illustrations
- **Progress Tracking**: Monitor user fitness journey
- **Admin Dashboard**: Manage users, exercises, and analytics

## 🎯 Admin Panel Access

- **URL**: `http://localhost:8000/admin/dashboard`
- **Features**:
  - User management
  - Exercise library
  - Session tracking
  - Media management
  - Analytics & reports
  - WhatsApp integration status
  - AI settings

## 🔄 Services Status

### Check Baileys Service
```bash
# Test API connection
curl -H "Authorization: Bearer gym-coach-secret-key-2024" http://localhost:3000/api/status
```

### Check Laravel
```bash
# Test web application
curl http://localhost:8000/admin/dashboard
```

## 🚨 Troubleshooting

### Common Issues

1. **Port Already in Use**
   ```bash
   # Kill existing processes
   taskkill /F /IM node.exe
   taskkill /F /IM php.exe
   ```

2. **Database Connection Error**
   - Check XAMPP MySQL is running
   - Verify database credentials in .env
   - Run `php artisan migrate`

3. **WhatsApp QR Not Showing**
   - Check Baileys service is running on port 3000
   - Verify API key matches in both services
   - Check browser console for errors

4. **Storage Link Error**
   ```bash
   php artisan storage:link
   ```

### Logs
- **Laravel Logs**: `storage/logs/laravel.log`
- **Baileys Logs**: Check terminal where service is running

## 🔐 Security Notes

- **API Keys**: Keep secure, don't commit to version control
- **Database**: Use strong passwords in production
- **WhatsApp**: Personal account only (not for business use)
- **Rate Limiting**: Implemented to prevent abuse

## 📊 Production Deployment

### Requirements
- **VPS/Cloud Server** (Ubuntu/CentOS)
- **Domain Name** with SSL certificate
- **MySQL Database** (or PostgreSQL)
- **Redis** (for queues and caching)
- **Supervisor** (for queue workers)

### Steps
1. **Server Setup**: Install PHP 8.1+, Node.js, MySQL, Nginx
2. **Code Deployment**: Clone repository, install dependencies
3. **Database**: Create production database, run migrations
4. **Environment**: Configure production .env file
5. **SSL**: Setup HTTPS for webhooks
6. **Process Management**: Use Supervisor for Laravel queues
7. **Monitoring**: Setup log rotation and monitoring

## 🎉 You're Ready!

Once everything is running:
1. **Admin Dashboard**: `http://localhost:8000/admin/dashboard`
2. **Scan QR Code**: Connect your WhatsApp
3. **Test Messages**: Send messages to your bot number
4. **Monitor Logs**: Check both services are working

## 📞 Support

- **Documentation**: Check individual service README files
- **Issues**: Check Laravel and Baileys logs
- **Updates**: Keep dependencies updated regularly