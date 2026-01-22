# Quick Start Guide

## 🚀 Get Started in 5 Minutes

### Step 1: Install Dependencies
```bash
composer install
```

### Step 2: Configure Environment
```bash
cp .env.example .env
```

Edit `.env` and add:
```env
DB_DATABASE=laravel_ai
DB_USERNAME=root
DB_PASSWORD=your_password

OPENAI_API_KEY=sk-your-key-here
```

### Step 3: Create Database
```bash
mysql -u root -p -e "CREATE DATABASE laravel_ai;"
```

### Step 4: Run Migrations
```bash
php artisan migrate
```

### Step 5: Start Server
```bash
php artisan serve
```

### Step 6: Test the API
```bash
curl -X POST http://localhost:8000/api/ai/generate \
  -H "Content-Type: application/json" \
  -d '{
    "prompt": "Explain what Laravel is in one sentence",
    "type": "general"
  }'
```

## ✅ That's it!

Your API is now running at `http://localhost:8000`

See `EXAMPLES.md` for more usage examples.

