# AI Yoga Automation Suite

Production-ready WordPress plugin that adds AI chatbot, lead management, WhatsApp automation, AI content generation, and SEO helpers for yoga businesses.

## Installation

1. Upload `ai-yoga-automation-suite` to `/wp-content/plugins/`.
2. Activate **AI Yoga Automation Suite** from Plugins page.
3. Go to **AI Yoga Suite** admin menu.
4. Add OpenAI key + module settings.
5. Configure WhatsApp provider (Webhook or Twilio).
6. Test chatbot on frontend and content generator in admin.

## Modules Included

- AI Chatbot (floating UI + REST API)
- Lead Management (DB table + status + CSV export)
- WhatsApp Automation (Twilio/Webhook + follow-up)
- AI Event/Retreat Generator (creates draft pages)
- AI Blog Generator (creates draft posts)
- SEO Optimization (meta + schema + slug cleaning)
- Settings Panel (API keys, prompts, toggles, language)

## Example Prompts

### Chatbot Prompt
```
You are the admissions assistant for our yoga school. Answer clearly about fees, schedule, and certification. Ask for name, email, and phone if user asks about enrollment.
```

### Event Generator Prompt (internal)
```
Generate a complete SEO-friendly yoga retreat page including title, meta description, day-wise schedule, benefits, and CTA.
```

### Blog Generator Prompt (internal)
```
Write a 1500+ word SEO blog with H1/H2/H3 headings, FAQ section, and conversion-focused CTA.
```

## Security & Performance

- Uses nonce checks for admin/AJAX actions.
- Sanitizes and escapes user input and output.
- Lightweight JS/CSS loaded only where needed.
- Uses asynchronous APIs (REST/AJAX) to avoid blocking.

## Notes

- Configure cron for reliable follow-up scheduling.
- Use real WhatsApp provider credentials in production.
- Recommended to pair with SMTP plugin for reliable emails.
