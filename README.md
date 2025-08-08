# SMS Platform

A comprehensive web-based SMS client application built with Laravel and MySQL, featuring REST API integration for sending and receiving SMS messages.

## Features

### User Features
- **Authentication**: Secure login system with role-based access
- **Message Management**: Organize messages in folders (Inbox, Sent, Drafts, Trash)
- **Compose & Send**: Create and send SMS messages with GSM-7 character validation
- **Reply**: Reply to received messages
- **Draft Management**: Save and edit draft messages
- **Responsive Design**: Mobile-friendly interface using TailwindCSS

### Admin Features
- **User Management**: Create, edit, and manage user accounts
- **Caller ID Management**: Upload and assign phone numbers to users
- **Dashboard**: Overview of system statistics and quick actions
- **Role Management**: Admin and user role separation

### Technical Features
- **REST API Integration**: Send and receive SMS via external provider
- **Webhook Support**: Handle incoming messages and delivery status updates
- **GSM-7 Validation**: Ensure message compatibility with SMS standards
- **Character Counting**: Real-time character count with 160-character limit
- **Message Status Tracking**: Track sent, delivered, failed, and draft statuses

## Requirements

- PHP 8.1 or higher
- MySQL 5.7 or higher
- Composer
- Web server (Apache/Nginx)

## Installation

### 1. Clone the Repository
```bash
git clone <repository-url>
cd sms-platform
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Environment Configuration
```bash
cp .env.example .env
```

Edit the `.env` file with your configuration:

```env
# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sms_platform
DB_USERNAME=your_db_username
DB_PASSWORD=your_db_password

# SMS API Configuration
SMS_API_URL=https://api.your-sms-provider.com
SMS_API_KEY=your_api_key
SMS_API_SECRET=your_api_secret
SMS_WEBHOOK_URL=https://yourdomain.com/api/sms/webhook
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Database Setup
```bash
# Create database
mysql -u root -p -e "CREATE DATABASE sms_platform;"

# Run migrations
php artisan migrate

# Seed initial data
php artisan db:seed
```

### 6. Set Permissions
```bash
chmod -R 755 storage bootstrap/cache
```

### 7. Web Server Configuration

#### Apache
Create a virtual host pointing to the `public` directory:

```apache
<VirtualHost *:80>
    ServerName sms-platform.local
    DocumentRoot /path/to/sms-platform/public
    
    <Directory /path/to/sms-platform/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

#### Nginx
```nginx
server {
    listen 80;
    server_name sms-platform.local;
    root /path/to/sms-platform/public;
    
    index index.php;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

## Default Credentials

After seeding the database, you can login with:

**Administrator:**
- Email: `admin@smsplatform.com`
- Password: `admin123`

**Test User:**
- Email: `user@smsplatform.com`
- Password: `user123`

## SMS API Integration

### Webhook Configuration

The application expects webhooks at these endpoints:

- **Incoming Messages**: `POST /api/sms/webhook/incoming`
- **Delivery Status**: `POST /api/sms/webhook/status`

### Webhook Payload Examples

#### Incoming Message
```json
{
    "id": "msg_123456",
    "from": "+1234567890",
    "to": "+1987654321",
    "text": "Hello, this is a test message",
    "timestamp": "2024-01-01T12:00:00Z"
}
```

#### Delivery Status
```json
{
    "id": "msg_123456",
    "status": "delivered",
    "delivered_at": "2024-01-01T12:00:30Z"
}
```

## Usage

### For Users

1. **Login**: Access the application and login with your credentials
2. **Dashboard**: View message statistics and recent messages
3. **Compose**: Create new SMS messages using assigned caller IDs
4. **Folders**: Navigate between Inbox, Sent, Drafts, and Trash
5. **Reply**: Respond to received messages
6. **Drafts**: Save and edit messages before sending

### For Administrators

1. **Admin Dashboard**: Access admin features via the sidebar
2. **User Management**: Create and manage user accounts
3. **Caller ID Management**: Add phone numbers and assign to users
4. **Assignments**: Assign caller IDs to specific users

## API Endpoints

### Web Routes
- `GET /` - Redirect to login
- `GET /login` - Login form
- `POST /login` - Process login
- `GET /dashboard` - User dashboard
- `GET /dashboard/{folder}` - View messages by folder
- `GET /compose` - Compose message form

### API Routes
- `POST /api/sms/webhook/incoming` - Handle incoming SMS
- `POST /api/sms/webhook/status` - Handle delivery status updates

## File Structure

```
sms-platform/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/AuthController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── MessageController.php
│   │   │   ├── Admin/AdminController.php
│   │   │   └── Api/SmsWebhookController.php
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── CallerId.php
│   │   └── Message.php
│   └── Services/
│       └── SmsService.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── layouts/
│       ├── auth/
│       ├── admin/
│       └── messages/
├── routes/
│   ├── web.php
│   └── api.php
└── public/
    └── index.php
```

## Security Features

- **CSRF Protection**: All forms include CSRF tokens
- **Password Hashing**: Secure password storage using bcrypt
- **Role-based Access**: Admin and user role separation
- **Input Validation**: Server-side validation for all inputs
- **SQL Injection Prevention**: Eloquent ORM with parameter binding

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check database credentials in `.env`
   - Ensure MySQL service is running
   - Verify database exists

2. **SMS API Not Working**
   - Check API credentials in `.env`
   - Verify webhook URLs are accessible
   - Check SMS provider documentation

3. **Permission Errors**
   - Ensure proper file permissions on `storage` and `bootstrap/cache`
   - Check web server user permissions

4. **Character Validation Issues**
   - Ensure messages use only GSM-7 character set
   - Check for hidden characters or emojis

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## License

This project is licensed under the MIT License.

## Support

For support and questions, please contact the development team or create an issue in the repository.