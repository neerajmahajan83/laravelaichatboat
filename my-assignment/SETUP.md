# Project Setup Instructions

This Laravel project is located in `my-assignment/` and includes a simple chat UI that submits a prompt to an AI service via `OpenAIController`.

## What this project does

- Displays a chat prompt form at `/chat`
- Submits the prompt to `OpenAIController::generate`
- Sends a request to Cohere's chat API at `https://api.cohere.com/v2/chat`
- Renders the returned AI response on the same page

## Important files

- `resources/views/ai-chat.blade.php` - the chat UI template
- `app/Http/Controllers/OpenAIController.php` - handles form submission and API requests
- `public/css/chat.css` - custom styling for the chat page
- `routes/web.php` - defines `/chat` routes
- `.env` - environment configuration and API keys

## Required environment variables

The controller currently reads the Cohere API key from:

- `COHERE_API_KEY`

The `.env` file also contains OpenAI-related keys, but the current implementation does not use them:

- `OPENAI_API_KEY`
- `OPENAI_ORGANIZATION`

If you want the current chat flow to work, set the `COHERE_API_KEY` in `.env`.

Example `.env` entries:

```dotenv
APP_URL=http://localhost
COHERE_API_KEY=your_cohere_api_key_here
```

## Local setup steps

1. Open a terminal in the `my-assignment/` folder.

2. Copy `.env.example` to `.env` if needed:

```bash
cp .env.example .env
```

3. Generate the application key:

```bash
php artisan key:generate
```

4. Install PHP dependencies:

```bash
composer install
```

5. Install frontend dependencies if you want to build assets:

```bash
npm install
npm run dev
```

> The current view already loads `public/css/chat.css` directly, so building frontend assets is optional unless you modify the frontend further.

6. Set the API key in `.env`.

7. (Optional) Configure the database if you plan to use Laravel features that require it:

```bash
php artisan migrate
```

8. Start the Laravel development server:

```bash
php artisan serve
```

9. Open the app in the browser:

```text
http://127.0.0.1:8000/chat
```

## Notes

- The form in `ai-chat.blade.php` posts to the named route `chat.generate`.
- The controller expects the API response structure from Cohere and reads response text from:
  `result['message']['content'][0]['text']`.
- If you want to switch to OpenAI, update `OpenAIController` to read `OPENAI_API_KEY` and use OpenAI's request format.

## Troubleshooting

- If you see `Class "ZipArchive" not found`, install and enable the PHP `zip` extension for your PHP CLI.
- If the chat page returns an API error, verify the `COHERE_API_KEY` value and ensure your request payload matches the service requirements.
