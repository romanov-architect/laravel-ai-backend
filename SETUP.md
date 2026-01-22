# Setup Guide

## Quick Start

### 1. Install Dependencies
```bash
composer install
```

### 2. Environment Configuration
```bash
cp .env.example .env
```

Edit `.env` and add your configuration:
```env
DB_DATABASE=laravel_ai
DB_USERNAME=root
DB_PASSWORD=your_password

OPENAI_API_KEY=sk-your-openai-api-key-here
OPENAI_MODEL=gpt-3.5-turbo
OPENAI_MAX_TOKENS=500
OPENAI_TEMPERATURE=0.7
```

### 3. Database Setup
```bash
# Create database
mysql -u root -p -e "CREATE DATABASE laravel_ai;"

# Run migrations
php artisan migrate
```

### 4. Generate Application Key (if needed)
```bash
php artisan key:generate
```

### 5. Start Development Server
```bash
php artisan serve
```

The API will be available at: `http://localhost:8000`

## Testing the API

### Test with cURL
```bash
curl -X POST http://localhost:8000/api/ai/generate \
  -H "Content-Type: application/json" \
  -d '{
    "prompt": "Hello, this is a test prompt that is long enough to pass validation",
    "type": "general"
  }'
```

## Troubleshooting

### Issue: "Class not found" errors
**Solution:** Run `composer dump-autoload`

### Issue: Database connection error
**Solution:** Verify your `.env` database credentials match your MySQL setup

### Issue: OpenAI API errors
**Solution:** 
- Verify your API key is correct
- Check your OpenAI account has credits
- Ensure the API key has proper permissions

### Issue: Rate limiting not working
**Solution:** Ensure cache driver is configured in `.env` (default: `file`)

## Production Deployment

### Environment Variables
Ensure all sensitive values are set in production environment:
- `OPENAI_API_KEY`
- `DB_PASSWORD`
- `APP_KEY`
- `APP_DEBUG=false`

### Database
Run migrations in production:
```bash
php artisan migrate --force
```

### Cache Configuration
For better performance, use Redis or Memcached:
```env
CACHE_DRIVER=redis
```

