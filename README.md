# Folk Logistics Backend API

This Laravel backend API handles form submissions from the Folk Logistics frontend and sends email notifications to sales@folklogistics.nl.

## Features

- RESTful API endpoint for contact form submissions
- Email notifications with professional HTML templates
- Form validation and error handling
- CORS support for frontend integration
- Professional email template with company branding

## API Endpoint

### POST /api/contact/quote

Accepts form data and sends an email notification.

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "phone": "+31 20 123 4567",
  "company": "Example Company",
  "message": "Transport details and requirements"
}
```

**Required Fields:**
- `name` (string, max 255 characters)
- `email` (valid email address, max 255 characters)
- `message` (string, max 2000 characters)

**Optional Fields:**
- `phone` (string, max 20 characters)
- `company` (string, max 255 characters)

**Success Response:**
```json
{
  "success": true,
  "message": "Quote request submitted successfully. We will get back to you within 2 hours."
}
```

**Error Response:**
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "email": ["The email field is required."]
  }
}
```

## Setup Instructions

### 1. Install Dependencies
```bash
composer install
```

### 2. Environment Configuration
Copy `.env.example` to `.env` and configure the following:

```env
APP_NAME="Folk Logistics API"
APP_URL=http://your-domain.com

# Email Configuration
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email@folklogistics.nl
MAIL_PASSWORD=your-email-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@folklogistics.nl"
MAIL_FROM_NAME="Folk Logistics"
```

### 3. Generate Application Key
```bash
php artisan key:generate
```

### 4. Start Development Server
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

## Email Configuration

For production use, configure proper SMTP settings in the `.env` file:

### Gmail SMTP (for testing)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-gmail@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
```

### Professional Email Service (recommended)
Use services like:
- SendGrid
- Mailgun
- Amazon SES
- Postmark

## Frontend Integration

Update your frontend Contact component to send requests to this API:

```javascript
const handleSubmit = async (e) => {
  e.preventDefault();
  
  try {
    const response = await fetch('http://your-backend-url/api/contact/quote', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify(formData)
    });
    
    const result = await response.json();
    
    if (result.success) {
      toast({
        title: "Quote Request Submitted!",
        description: result.message,
      });
      // Reset form
      setFormData({
        name: "",
        email: "",
        phone: "",
        company: "",
        message: ""
      });
    } else {
      toast({
        title: "Error",
        description: result.message,
        variant: "destructive"
      });
    }
  } catch (error) {
    toast({
      title: "Error",
      description: "Failed to submit request. Please try again.",
      variant: "destructive"
    });
  }
};
```

## Deployment

### Option 1: Traditional Hosting
1. Upload files to your web server
2. Configure web server to point to the `public` directory
3. Set proper file permissions
4. Configure environment variables

### Option 2: Cloud Platforms
- Laravel Forge
- Heroku
- DigitalOcean App Platform
- AWS Elastic Beanstalk

## Security Considerations

1. **HTTPS**: Always use HTTPS in production
2. **Environment Variables**: Never commit `.env` file to version control
3. **Rate Limiting**: Consider implementing rate limiting for the API
4. **Input Validation**: The API includes comprehensive input validation
5. **CORS**: CORS is configured to allow all origins (adjust for production)

## File Structure

```
folk-backend/
├── app/Http/Controllers/ContactController.php  # Main API controller
├── resources/views/emails/quote-request.blade.php  # Email template
├── routes/api.php  # API routes
├── config/cors.php  # CORS configuration
└── .env  # Environment configuration
```

## Testing

Test the API endpoint:

```bash
curl -X POST http://localhost:8000/api/contact/quote \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test User",
    "email": "test@example.com",
    "phone": "+31 20 123 4567",
    "company": "Test Company",
    "message": "This is a test message for transport requirements."
  }'
```

## Support

For issues or questions, contact the development team or refer to the Laravel documentation at https://laravel.com/docs.
