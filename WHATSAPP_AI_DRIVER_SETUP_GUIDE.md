# WhatsApp Real AI Driver Management - Production Setup Guide

## 🚀 Overview
Sistem **WhatsApp Real AI Driver Management** yang menggunakan **WhatsApp Cloud API (Meta Graph API)** untuk komunikasi real-time antara driver dan customer.

## 📋 Prerequisites
- Laravel 10+
- MySQL/PostgreSQL Database
- WhatsApp Business Account
- Meta Developer Account
- SSL Certificate (untuk webhook)

## 🔧 Setup WhatsApp Cloud API

### 1. Create Meta Developer Account
1. Buka [Meta for Developers](https://developers.facebook.com/)
2. Login dengan Facebook account
3. Create new app → Business → WhatsApp

### 2. Setup WhatsApp Business API
1. Di Meta Developer Console, pilih app yang dibuat
2. Tambahkan WhatsApp product
3. Verify phone number untuk WhatsApp Business
4. Get Phone Number ID dan Access Token

### 3. Configure Webhook
1. Set webhook URL: `https://yourdomain.com/whatsapp/real-ai-driver/webhook`
2. Set webhook verify token (buat token unik)
3. Subscribe to messages events

## ⚙️ Environment Configuration

Tambahkan ke file `.env`:

```env
# WhatsApp Cloud API Configuration
WHATSAPP_PHONE_NUMBER_ID=your_phone_number_id_here
WHATSAPP_ACCESS_TOKEN=your_access_token_here
WHATSAPP_WEBHOOK_VERIFY_TOKEN=your_webhook_verify_token_here

# WhatsApp Cloud API Settings
WHATSAPP_API_VERSION=v17.0
WHATSAPP_BASE_URL=https://graph.facebook.com
WHATSAPP_WEBHOOK_URL=https://yourdomain.com/whatsapp/real-ai-driver/webhook

# AI Driver Settings
AI_DRIVER_AUTO_MODE=true
AI_DRIVER_WORK_SCHEDULE=true
AI_DRIVER_REAL_TIME_RESPONSE=true
AI_DRIVER_PRODUCTION_MODE=true
AI_DRIVER_DEBUG_MODE=false
AI_DRIVER_CACHE_TTL=86400
AI_DRIVER_LOG_INTERACTIONS=true
```

## 🗄️ Database Setup

### 1. Run Migration
```bash
php artisan migrate
```

### 2. Database Tables
- `ai_driver_status` - Status AI per driver
- `chats` - Semua percakapan WhatsApp
- `drivers` - Data driver
- `bookings` - Data booking untuk konteks AI

## 🎯 How It Works

### 1. Admin Activation Flow
```
Admin Dashboard → AI Driver Management → Select Driver → Activate AI
↓
WhatsApp Cloud API Setup → Webhook Configuration → AI Response Engine
↓
AI Status: ACTIVE → Ready to respond to customer messages
```

### 2. Customer Interaction Flow
```
Customer sends WhatsApp message to driver
↓
WhatsApp Cloud API receives message
↓
Webhook triggers Laravel application
↓
AI processes message and generates response
↓
Response sent back via WhatsApp Cloud API
↓
Chat saved to database
```

### 3. AI Response Logic
- **Greeting**: "Halo [Customer]! Saya [Driver], driver Travel Mobil..."
- **Time Inquiry**: "Halo [Customer]! Saya akan menjemput Anda pada..."
- **Location Inquiry**: "Halo [Customer]! Lokasi penjemputan sesuai..."
- **Status Inquiry**: "Halo [Customer]! Ya, saya sudah dalam perjalanan..."
- **Delay Notification**: "Mohon maaf [Customer], ada kemacetan..."
- **Arrival Notification**: "Halo [Customer]! Saya sudah sampai..."
- **Thanks Response**: "Sama-sama [Customer]! Senang bisa membantu..."

## 🔄 Work Schedule

AI otomatis aktif/nonaktif sesuai jadwal kerja:
- **Monday - Friday**: 08:00 - 17:00
- **Saturday**: 08:00 - 15:00
- **Sunday**: 09:00 - 14:00

## 📱 Admin Interface

### Access Points
- **AI Driver Management**: `http://localhost:8000/whatsapp/ai-driver/management`
- **Activate AI**: `POST /whatsapp/real-ai-driver-management/activate`
- **Deactivate AI**: `POST /whatsapp/real-ai-driver-management/deactivate`
- **AI Status**: `GET /whatsapp/real-ai-driver-management/status`

### Features
- Real-time AI status monitoring
- Activate/Deactivate AI per driver
- Work schedule management
- Chat history viewing
- Performance analytics

## 🔧 API Endpoints

### Real AI Driver Controller
- `POST /whatsapp/real-ai-driver/activate` - Activate AI for driver
- `POST /whatsapp/real-ai-driver/deactivate` - Deactivate AI for driver
- `GET /whatsapp/real-ai-driver/status` - Get AI status for all drivers
- `POST /whatsapp/real-ai-driver/webhook` - Webhook for incoming messages

### Real AI Driver Management Controller
- `POST /whatsapp/real-ai-driver-management/activate` - Admin activate AI
- `POST /whatsapp/real-ai-driver-management/deactivate` - Admin deactivate AI
- `GET /whatsapp/real-ai-driver-management/status` - Admin get AI status
- `POST /whatsapp/real-ai-driver-management/webhook` - Admin webhook handler

## 🚀 Production Deployment

### 1. Server Requirements
- PHP 8.1+
- Laravel 10+
- MySQL/PostgreSQL
- SSL Certificate
- Queue Worker (Supervisor/Laravel Horizon)

### 2. Queue Configuration
```bash
# Install Supervisor
sudo apt-get install supervisor

# Configure queue worker
php artisan queue:work --daemon
```

### 3. Webhook Security
- Verify webhook signature
- Use HTTPS only
- Implement rate limiting
- Log all webhook requests

## 📊 Monitoring & Logging

### 1. Log Files
- `storage/logs/laravel.log` - General application logs
- AI interaction logs dengan detail:
  - Driver information
  - Customer messages
  - AI responses
  - Timestamps
  - Error handling

### 2. Performance Monitoring
- Response time tracking
- API call monitoring
- Database query optimization
- Cache hit/miss ratios

## 🔒 Security Considerations

### 1. API Security
- Secure access token storage
- Webhook signature verification
- Rate limiting implementation
- Input validation and sanitization

### 2. Data Protection
- Encrypt sensitive data
- GDPR compliance
- Data retention policies
- Access control implementation

## 🐛 Troubleshooting

### Common Issues

1. **Webhook not receiving messages**
   - Check webhook URL configuration
   - Verify SSL certificate
   - Check webhook verify token

2. **AI not responding**
   - Check AI status in database
   - Verify work schedule
   - Check WhatsApp Cloud API credentials

3. **Database connection issues**
   - Verify database configuration
   - Check migration status
   - Verify table permissions

### Debug Mode
Enable debug mode untuk detailed logging:
```env
AI_DRIVER_DEBUG_MODE=true
```

## 📈 Performance Optimization

### 1. Caching Strategy
- Cache AI driver status
- Cache response templates
- Cache work schedule data
- Use Redis for better performance

### 2. Database Optimization
- Index frequently queried columns
- Optimize chat table queries
- Use database connection pooling
- Implement query result caching

## 🔄 Maintenance

### 1. Regular Tasks
- Monitor AI response accuracy
- Update response templates
- Clean old chat logs
- Update work schedules

### 2. Backup Strategy
- Regular database backups
- Configuration file backups
- Log file rotation
- Disaster recovery plan

## 📞 Support

Untuk support dan pertanyaan:
- Check Laravel documentation
- Review WhatsApp Cloud API docs
- Monitor application logs
- Contact system administrator

---

## ✅ Production Checklist

- [ ] WhatsApp Cloud API credentials configured
- [ ] Webhook URL accessible via HTTPS
- [ ] Database migration completed
- [ ] Environment variables set
- [ ] Queue worker running
- [ ] SSL certificate installed
- [ ] Monitoring system active
- [ ] Backup strategy implemented
- [ ] Security measures in place
- [ ] Performance optimization completed

**System Status**: ✅ PRODUCTION READY
