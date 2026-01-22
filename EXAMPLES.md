# API Usage Examples

## Basic Request

### Text Summarization
```bash
curl -X POST http://localhost:8000/api/ai/generate \
  -H "Content-Type: application/json" \
  -d '{
    "prompt": "Summarize the following article: Laravel is a free, open-source PHP web framework, created by Taylor Otwell and intended for the development of web applications following the model–view–controller architectural pattern and based on Symfony.",
    "type": "summarize",
    "user_id": "user123"
  }'
```

**Expected Response:**
```json
{
  "success": true,
  "data": {
    "response": "Laravel is an open-source PHP web framework created by Taylor Otwell, designed for building web applications using the MVC architectural pattern and built on Symfony.",
    "type": "summarize",
    "tokens_used": 45,
    "request_id": 1
  }
}
```

### Content Generation
```bash
curl -X POST http://localhost:8000/api/ai/generate \
  -H "Content-Type: application/json" \
  -d '{
    "prompt": "Write a short introduction paragraph about artificial intelligence in web development",
    "type": "content",
    "user_id": "user456"
  }'
```

### Support Reply Generation
```bash
curl -X POST http://localhost:8000/api/ai/generate \
  -H "Content-Type: application/json" \
  -d '{
    "prompt": "A customer is asking: How do I reset my password?",
    "type": "support",
    "user_id": "user789"
  }'
```

## Error Responses

### Validation Error
```bash
curl -X POST http://localhost:8000/api/ai/generate \
  -H "Content-Type: application/json" \
  -d '{
    "prompt": "short"
  }'
```

**Response:**
```json
{
  "success": false,
  "error": "Validation failed",
  "message": "The given data was invalid.",
  "errors": {
    "prompt": [
      "The prompt must be at least 10 characters."
    ]
  }
}
```

### Rate Limit Exceeded
After making 10 requests, the 11th request will return:
```json
{
  "success": false,
  "error": "Rate limit exceeded",
  "message": "Too many requests. Please try again in 3245 seconds.",
  "retry_after": 3245
}
```

### API Error
If OpenAI API fails:
```json
{
  "success": false,
  "error": "AI generation failed",
  "message": "An error occurred while generating the response. Please try again later."
}
```

## Using with JavaScript (Fetch API)

```javascript
async function generateAI(prompt, type = 'general') {
  try {
    const response = await fetch('http://localhost:8000/api/ai/generate', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        prompt: prompt,
        type: type,
        user_id: 'web_user_123'
      })
    });

    const data = await response.json();
    
    if (data.success) {
      console.log('AI Response:', data.data.response);
      console.log('Tokens Used:', data.data.tokens_used);
    } else {
      console.error('Error:', data.message);
    }
  } catch (error) {
    console.error('Request failed:', error);
  }
}

// Usage
generateAI('Explain REST APIs in simple terms', 'general');
```

## Using with PHP (Guzzle)

```php
use GuzzleHttp\Client;

$client = new Client();

$response = $client->post('http://localhost:8000/api/ai/generate', [
    'json' => [
        'prompt' => 'What is Laravel?',
        'type' => 'general',
        'user_id' => 'php_user_123'
    ]
]);

$data = json_decode($response->getBody()->getContents(), true);

if ($data['success']) {
    echo "Response: " . $data['data']['response'] . "\n";
    echo "Tokens: " . $data['data']['tokens_used'] . "\n";
}
```

## Using with Python (Requests)

```python
import requests

url = 'http://localhost:8000/api/ai/generate'
payload = {
    'prompt': 'Explain machine learning in one paragraph',
    'type': 'general',
    'user_id': 'python_user_123'
}

response = requests.post(url, json=payload)
data = response.json()

if data['success']:
    print(f"Response: {data['data']['response']}")
    print(f"Tokens Used: {data['data']['tokens_used']}")
else:
    print(f"Error: {data['message']}")
```

