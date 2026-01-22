# Laravel Backend API with OpenAI Integration

> A production-ready Laravel backend demonstrating secure AI integration, rate limiting, and comprehensive request logging.

## 🎯 What This Proves

- ✅ **Secure Backend AI Integration** - API keys are protected server-side, never exposed to clients
- ✅ **Rate Limiting & Security** - Per-user rate limiting prevents abuse and controls costs
- ✅ **Beyond CRUD** - Demonstrates advanced backend patterns: service layers, request validation, logging, error handling
- ✅ **Production-Ready** - Comprehensive error handling, logging, and monitoring capabilities

## 🔧 Features

### Core Functionality
- **OpenAI API Integration** - Secure server-side integration with OpenAI's GPT models
- **Prompt Validation** - Comprehensive input validation with custom error messages
- **Rate Limiting** - Per-user rate limiting (10 requests per hour by default)
- **Request Logging** - Complete audit trail of all AI requests with status tracking
- **Error Handling** - Graceful error handling with detailed logging

### API Endpoint
```
POST /api/ai/generate
```

### Request Body
```json
{
  "prompt": "Summarize the following article: ...",
  "type": "summarize",
  "user_id": "user123"
}
```

### Response
```json
{
  "success": true,
  "data": {
    "response": "AI generated response...",
    "type": "summarize",
    "tokens_used": 150,
    "request_id": 1
  }
}
```

## 📋 Example Use Cases

### 1. Text Summarization
```bash
curl -X POST http://localhost/api/ai/generate \
  -H "Content-Type: application/json" \
  -d '{
    "prompt": "Summarize this article: [article content]",
    "type": "summarize"
  }'
```

### 2. Content Generation
```bash
curl -X POST http://localhost/api/ai/generate \
  -H "Content-Type: application/json" \
  -d '{
    "prompt": "Write a blog post about Laravel best practices",
    "type": "content"
  }'
```

### 3. Support Reply Generation
```bash
curl -X POST http://localhost/api/ai/generate \
  -H "Content-Type: application/json" \
  -d '{
    "prompt": "Customer is asking about refund policy",
    "type": "support"
  }'
```

## 🚀 Installation

### Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL 5.7 or higher
- OpenAI API key

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd laravel-ai-backend
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Update `.env` file**
   ```env
   DB_DATABASE=laravel_ai
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   
   OPENAI_API_KEY=your_openai_api_key_here
   OPENAI_MODEL=gpt-3.5-turbo
   OPENAI_MAX_TOKENS=500
   OPENAI_TEMPERATURE=0.7
   ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **Start the server**
   ```bash
   php artisan serve
   ```

## 🏗️ Architecture

### Project Structure
```
app/
├── Http/
│   ├── Controllers/
│   │   └── AIController.php      # Main API controller
│   └── Requests/
│       └── AIGenerateRequest.php # Request validation
├── Models/
│   └── AIRequestLog.php          # Request logging model
└── Services/
    └── OpenAIService.php         # OpenAI integration service

database/
└── migrations/
    └── 2024_01_01_000001_create_ai_request_logs_table.php

routes/
└── api.php                        # API routes
```

### Key Components

#### 1. **OpenAIService** (`app/Services/OpenAIService.php`)
- Handles all OpenAI API communication
- Manages API keys securely
- Provides different system prompts based on request type
- Tracks token usage

#### 2. **AIController** (`app/Http/Controllers/AIController.php`)
- Main endpoint handler
- Implements rate limiting
- Manages request logging
- Error handling and response formatting

#### 3. **AIGenerateRequest** (`app/Http/Requests/AIGenerateRequest.php`)
- Validates incoming requests
- Custom validation rules and messages
- Returns structured error responses

#### 4. **AIRequestLog Model** (`app/Models/AIRequestLog.php`)
- Tracks all AI requests
- Stores prompts, responses, errors, and metadata
- Enables analytics and monitoring

## 🔒 Security Features

### API Key Protection
- OpenAI API key stored in `.env` file (never committed)
- Key only used server-side, never exposed to clients
- Environment-based configuration

### Rate Limiting
- Per-user rate limiting (10 requests/hour default)
- Prevents API abuse and cost overruns
- Configurable limits via `AppServiceProvider`

### Input Validation
- Prompt length validation (10-2000 characters)
- Type validation (whitelist approach)
- SQL injection prevention via Eloquent ORM

### Request Logging
- IP address tracking
- User agent logging
- Error tracking for debugging
- Audit trail for compliance

## 📊 Monitoring & Analytics

All requests are logged to the `ai_request_logs` table with:
- User ID
- Prompt and response
- Request type
- Status (processing, completed, failed)
- Token usage
- IP address and user agent
- Timestamps

Query examples:
```php
// Get all failed requests
AIRequestLog::byStatus('failed')->get();

// Get user's request history
AIRequestLog::byUser('user123')->get();

// Get token usage statistics
AIRequestLog::where('status', 'completed')
    ->sum('tokens_used');
```

## 🧪 Testing

### Manual Testing with cURL

```bash
# Test basic generation
curl -X POST http://localhost:8000/api/ai/generate \
  -H "Content-Type: application/json" \
  -d '{
    "prompt": "Explain Laravel in one sentence",
    "type": "general"
  }'

# Test rate limiting (make 11 requests quickly)
for i in {1..11}; do
  curl -X POST http://localhost:8000/api/ai/generate \
    -H "Content-Type: application/json" \
    -d '{"prompt": "Test request ' $i '"}'
done

# Test validation
curl -X POST http://localhost:8000/api/ai/generate \
  -H "Content-Type: application/json" \
  -d '{"prompt": "short"}'
```

## 📝 Configuration

### Rate Limiting
Modify `app/Providers/AppServiceProvider.php`:
```php
Limit::perHour(10)->by('ai_generate:' . $userId);
```

### OpenAI Settings
Update `.env`:
```env
OPENAI_MODEL=gpt-4              # Model to use
OPENAI_MAX_TOKENS=1000           # Max response length
OPENAI_TEMPERATURE=0.7           # Creativity (0-1)
```

## 🎓 Learning Points

This project demonstrates:

1. **Service Layer Pattern** - Separation of concerns with `OpenAIService`
2. **Request Validation** - Custom form requests with validation rules
3. **Rate Limiting** - Laravel's built-in rate limiting with custom keys
4. **Error Handling** - Try-catch blocks with proper logging
5. **Database Logging** - Audit trail for all operations
6. **API Design** - RESTful endpoints with consistent response format
7. **Security Best Practices** - Environment variables, input validation, rate limiting

## 📄 License

MIT License - feel free to use this project for your portfolio.

## 🤝 Contributing

This is a portfolio project, but suggestions and improvements are welcome!

---

**Built with ❤️ using Laravel and OpenAI**

