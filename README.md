# 🤖 AI Content Generator

A Laravel app that generates draft content using the OpenAI Chat Completions API.
Users enter a title, choose a content type, and choose a tone, and the app returns
an editable draft.

## ✨ Features

- 📝 Form for title, content type (blog post, meta description, email subject line),
  and tone (professional, casual, humorous)
- ✅ `AiContentController` validates input and calls the service layer
- 🧠 `AiContentService` builds a prompt that adapts to content type and tone, sends
  it to OpenAI via `Http::post()`, and returns the generated text
- 🔑 API key stored in `.env`, read via `config('services.openai.key')`
- ⚠️ Failed API calls are logged and shown to the user as a friendly error
- ✏️ Generated draft is displayed in an editable textarea

## 🚀 Setup

1. Clone the repo and install dependencies:
   ```
   composer install
   ```
2. Copy `.env.example` to `.env` and fill in your OpenAI key:
   ```
   cp .env.example .env
   php artisan key:generate
   ```
3. Set up the database:
   ```
   touch database/database.sqlite
   php artisan migrate
   ```
4. Run the app:
   ```
   php artisan serve
   ```
5. Visit `http://127.0.0.1:8000/ai-form`

## 🔐 Environment variables

```
OPENAI_API_KEY=your-openai-api-key-here
OPENAI_API_URL=https://api.openai.com/v1
OPENAI_MODEL=gpt-4o-mini
```

## 🛣️ Routes

- `GET /ai-form` — shows the form
- `POST /ai-generate` — validates input, generates the draft, returns it to the view

## 💭 Reflection

### 1. How did the AI output change when you modified the tone or role in your prompt?

I generated the same title/content type three times, changing only the tone.
`professional` gave [formal, no contractions], `casual` gave [more conversational,
shorter sentences], `humorous` gave [looser, jokes/wordplay]. The role in the
system message clearly shaped the voice, not just word choice.

### 2. How did your prompt differ across the three content types, and why?

`buildPrompt()` changes both the ask and the length limit per type: `blog post`
asks for 3-4 short paragraphs (room to develop an idea), `meta description` asks
for one line under 160 characters (search engine display limit), `email subject
line` asks for one line under 60 characters.
Each limit matches the real format the content is used in.

### 3. What would you improve about the API integration for a production app?

I'd add retry logic for transient failures, since a single timeout or 500 from
OpenAI currently fails the whole request. I'd also add a request timeout so a
slow response doesn't hang the page, and move generation into a queued background
job so it doesn't block the request while the user waits.

