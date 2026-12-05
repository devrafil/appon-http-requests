# Appon HTTP requests API

[Azərbaycanca](README.md) · [English](README.en.md) · [Русский](README.ru.md)

Send a request to any site through Appon and get the answer of the target: status code, headers and body. You can pick a country and use residential IPs or browser rendering.

> This is the public version of the customer API documentation.

**Base URL:** `https://appon.az/api/http-requests`

## Quick start

1. Create an API key in the “API” section of the panel, or use an existing one.

2. Send a POST to the endpoint below with the url in the body and, optionally, a country and other parameters.

In the “HTTP requests” page of the panel you can try requests live, without writing code.

## API docs

Send an HTTP POST request with the endpoint, headers and JSON body shown below. By default the request runs synchronously: the answer comes back once the target has replied. If you send many requests use [async mode](#async-mode): 200 requests are accepted at once.

```http
POST https://appon.az/api/http-requests
Authorization: Bearer <API_KEY>
Content-Type: application/json
Accept: application/json
```

Every request needs your API key in the Authorization header. Without a key the answer is 401; an inactive or expired key gets 403.

### Request example

```json
{
  "url": "https://example.com/api/items",
  "method": "GET",
  "headers": { "Accept": "application/json" },
  "country": "US"
}
```

### Parameters

| Parameter | Type | Default | Description |
|---|---|---|---|
| `url` | `string` | required | Target address (http or https). It must point to a public address, up to 2048 characters. |
| `method` | `string` | `GET` | GET, POST, PUT, PATCH, DELETE or HEAD. |
| `headers` | `object` | - | Headers sent to the target, for example User-Agent, Accept-Language, Cookie. |
| `body` | `string \| object` | - | Request body: text or a JSON object (an object is sent as JSON). Up to 1 MB. |
| `country` | `string` | - | Country the request goes out from: a 2-letter code (US, DE, AZ...). Without it no country is chosen. |
| `residential` | `boolean` | `false` | When true the request goes out over a residential (real user) IP. It raises the price. |
| `render` | `boolean` | `false` | When true the page opens in a real browser and JavaScript runs. It raises the price. |
| `wait_for_selector` | `string` | - | With render only: waits until this CSS selector appears on the page. |
| `wait_until` | `string` | `domcontentloaded` | With render only: load, domcontentloaded or networkidle. |
| `follow_redirects` | `boolean` | `true` | When false redirects are not followed and the first answer is returned. |
| `timeout` | `integer` | `30` | How long to wait for the target, in seconds. At most 30 in sync mode and 60 in async mode. |
| `async` | `boolean` | `false` | When true the request is queued and a request_id is returned. |
| `webhook_url` | `string` | - | Address the async result is POSTed to (a public address). |
| `session` | `string` | - | Session name (letters, digits, `. _ ~ -`; up to 64 characters). Requests with the same name continue with the previous one's cookies, browser data and, where possible, the same IP. See [Sessions and cookies](#sessions-and-cookies). |
| `actions` | `array` | - | Only with `render: true`: browser actions run one after another once the page is open. See [Browser actions and scripts](#browser-actions-and-scripts). |

## Modes and country choice

Choose how the request is sent: the price follows it.

### Plain request

The fastest and cheapest mode. Good for APIs, JSON, simple HTML pages and files. JavaScript does not run.

### Residential IP (residential: true)

The request goes out from real home user addresses. Useful for sites that block datacenter addresses.

### Browser rendering (render: true)

The page opens in a real browser, JavaScript runs and the answer holds the finished HTML. Needed for dynamic pages. Use wait_for_selector to wait for an element and wait_until for the loading stage. Render and residential work together.

```json
{
  "url": "https://example.com/products",
  "render": true,
  "wait_for_selector": ".product-list",
  "wait_until": "networkidle",
  "country": "DE"
}
```

### Choosing a country (country)

Put a 2-letter country code in country: the request goes out from that country and the site shows its content for that country. The most used codes:

```
US, GB, DE, FR, NL, IT, ES, PT, BE, CH, AT, IE, SE, NO, DK, FI, PL, CZ, HU, RO, BG, GR, LT, LV, EE, UA, RU, TR, AZ, GE, AM, KZ, UZ, AE, SA, IL, EG, IN, CN, JP, KR, SG, HK, TH, VN, ID, BR, MX, AR, CA, AU, ZA
```

## Response

```json
{
  "success": true,
  "request_id": 1,
  "data": {
    "ok": true,
    "status": 200,
    "final_url": "https://example.com/api/items",
    "redirects": [],
    "headers": { "content-type": "application/json" },
    "body": "{\"items\":[]}",
    "body_base64": null,
    "truncated": false,
    "took_ms": 420
  },
  "charged": "0.0020 AZN"
}
```

data is the answer of the target: status code, headers and body. A response that is not text comes in body_base64 as base64. A response larger than 2 MB is cut and truncated is true. Responses are not stored on our side.

| Field | Description |
|---|---|
| `success` | Whether the request was processed. |
| `request_id` | The request number (in the history and the status address). |
| `charged` | The amount charged from the balance. |
| `data.ok` | True when the status code of the target is 2xx. |
| `data.status` | HTTP status code of the target. |
| `data.final_url` | The final address after redirects. |
| `data.redirects` | Addresses passed through redirects. |
| `data.headers` | Response headers of the target. |
| `data.body` | Response body (text). |
| `data.body_base64` | A response that is not text (image, file) comes here as base64; body is then empty. |
| `data.truncated` | True when the response was cut because it exceeds the limit. |
| `data.took_ms` | How long the target took, in milliseconds. |
| `data.cookies` | The cookies the browser holds after the request (with a session, all of the session's cookies). |
| `data.session` | Only when `session` was sent: name, number of cookies, number of requests, removal time. |
| `data.actions_ok` | Only when `actions` were sent: true when every action succeeded. |
| `data.actions` | Each action's result: index, type, ok, error, value, image (screenshot, base64 JPEG), tookMs. |

## Async mode

For long requests and many parallel requests add "async": true. In sync mode 5 requests can run at once; in async mode 200 requests are accepted into the queue and worked in parallel. The answer returns at once with a request_id. Optionally give a "webhook_url": the result is POSTed to it. Otherwise collect the result from the status endpoint below.

```json
{
  "url": "https://example.com/slow-page",
  "render": true,
  "async": true,
  "webhook_url": "https://your-site.example/hooks/http"
}
```

```json
{
  "success": true,
  "async": true,
  "request_id": 1,
  "status": "queued",
  "status_url": "https://appon.az/api/http-requests/1"
}
```

### Status request

```http
GET https://appon.az/api/http-requests/<request_id>
Authorization: Bearer <API_KEY>
```

Status is queued, processing, success or failed. The answer of the target can be collected for 24 hours and is then deleted (result_expired becomes true).

```json
{
  "success": true,
  "request": {
    "request_id": 1,
    "status": "success",
    "created_at": "2026-12-04T10:00:00+00:00",
    "completed_at": "2026-12-04T10:00:02+00:00",
    "data": { "ok": true, "status": 200, "body": "..." },
    "result_expired": false,
    "charged": "0.0020 AZN",
    "error": null
  }
}
```

### Webhook

When webhook_url is given the result is POSTed to it when the request ends. The body is the same request object the status address returns (with an added success field). If the webhook does not arrive, read the result from the status address.

## Sessions and cookies

Every request normally opens a clean browser and keeps no cookies. Add `"session": "name"` to the request and the cookies the site sets, localStorage and the browser's User-Agent are kept under that name, and the next request with the same name continues with them. Sign in to a site once instead of starting over with every request. Plain and `render: true` requests can be mixed in one session.

```json
{ "url": "https://example.com/login", "method": "POST", "body": { "email": "me@example.com", "password": "********" }, "session": "my-shop" }
```

```json
{ "url": "https://example.com/account/orders", "session": "my-shop" }
```

In the answer:

```json
{
  "data": {
    "status": 200,
    "body": "...",
    "cookies": [
      { "name": "session_id", "value": "f3a9c1...", "domain": ".example.com", "path": "/", "expires": 1767225600, "httpOnly": true, "secure": true, "sameSite": "Lax" }
    ],
    "session": { "name": "my-shop", "cookies_count": 3, "requests_count": 2, "expires_at": "2026-12-12T15:30:00+04:00" }
  }
}
```

| What is kept | Description |
|---|---|
| Cookies | Every cookie the site sets, httpOnly ones included. Expired cookies and those the site deletes are removed automatically. |
| localStorage | On `render: true` requests, the site's localStorage. |
| User-Agent | The browser identity of the session's first request is used for the later ones. A User-Agent you send in `headers` takes precedence. |
| IP address | On requests with `country` or `residential` the session tries to keep the same outgoing IP: about 30 minutes for residential, up to 26 hours otherwise. The IP can still change; cookies bound to it (such as `cf_clearance`) then have to be obtained again. Without these parameters the IP is not fixed. |

### Managing sessions

| Request | Description |
|---|---|
| `GET /api/http-sessions` | All your sessions: name, number of cookies, last use, removal time. |
| `GET /api/http-sessions/{name}` | The session's cookies, User-Agent and localStorage. |
| `PUT /api/http-sessions/{name}` | Upload your own cookies: creates the session if needed, otherwise replaces its cookies. `user_agent` may be sent too. |
| `DELETE /api/http-sessions/{name}` | Deletes the session and all its cookies. |

```bash
curl -X PUT https://appon.az/api/http-sessions/my-shop \
  -H "Authorization: Bearer YOUR_API_KEY" -H "Content-Type: application/json" \
  -d '{"cookies":[{"name":"session_id","value":"f3a9c1...","domain":".example.com","path":"/","expires":null,"httpOnly":true,"secure":true,"sameSite":"Lax"}],"user_agent":"Mozilla/5.0 ..."}'
```

The cookie format is the one browsers and Playwright/Puppeteer use: `name`, `value` and `domain` are required. A domain starting with a dot (`.example.com`) is sent to subdomains too. `expires` is a Unix time in seconds or `null`. `sameSite`: `Strict`, `Lax` or `None`.

- Sessions are free; requests are charged at the usual price.
- Sending a session's requests one after another is the most reliable. Cookies of simultaneous requests are merged; when both change the same cookie, the last one wins.
- A session does not pass captchas or bot checks and does not fill in forms by itself. Use the service only with sites and accounts you are allowed to use.

## Browser actions and scripts

Add an `actions` list to a `render: true` request: once the page is open the actions run in a real browser in the order given, and the page's final HTML, each action's result and the cookies come back. Together with session you can sign in once with actions and continue with cheap plain requests. A request with actions costs 0.02 AZN. For long scenarios use `async: true` (timeout up to 120 seconds).

```json
{
  "url": "https://example.com/login",
  "render": true,
  "session": "my-shop",
  "async": true,
  "timeout": 90,
  "actions": [
    { "type": "fill", "selector": "input[name=email]", "value": "me@example.com" },
    { "type": "fill", "selector": "input[type=password]", "value": "********" },
    { "type": "click", "selector": "button[type=submit]" },
    { "type": "wait_for", "selector": ".dashboard" },
    { "type": "scroll", "to": "bottom" },
    { "type": "evaluate", "script": "return [...document.querySelectorAll('.price')].map(e => e.textContent.trim())" },
    { "type": "screenshot" }
  ]
}
```

### Action types

| Type | Fields | Description |
|---|---|---|
| `click` | `selector`, `click_count` | Clicks the element (click_count: 2 for a double click). |
| `fill` | `selector`, `value` | Clears the field and writes the text at once. |
| `type` | `selector`, `value`, `delay` | Types the text key by key (delay is ms between keys), for fields that react to the keyboard such as search suggestions. |
| `press` | `key`, `selector` | Presses a key: Enter, Tab, Escape, ArrowDown, Control+A and so on; on the element when selector is given. |
| `select` | `selector`, `value` | Picks a value in a drop-down list. |
| `check` | `selector`, `checked` | Ticks a checkbox or radio button (checked: false unticks it). |
| `hover` | `selector` | Moves the mouse over the element (for drop-down menus). |
| `wait` | `ms` | Waits the given milliseconds (up to 30 000). |
| `wait_for` | `selector` \| `url` \| `state` | Waits until an element appears (state: visible, hidden, attached, detached), the URL changes (url, * allowed) or the page loads (state: load, networkidle). |
| `scroll` | `to` \| `y` \| `selector` | Scrolls to the bottom or top (to: bottom | top), by pixels (y) or to an element (selector); for endlessly loading lists. |
| `goto` | `url`, `wait_until` | Opens another address in the same browser; the cookies stay. |
| `evaluate` | `script` | Runs JavaScript inside the page; the value returned with return (JSON) comes back in value. await may be used. |
| `screenshot` | `full_page` | Returns a JPEG screenshot of the visible part (full_page: true for the whole page) as base64; at most 3 per request. |

Every action may take optional: true (carry on after an error) and timeout (ms). Selectors are CSS; text selectors such as text=Sign in work too. All actions must fit in the request's timeout.

In the answer:

```json
{
  "data": {
    "status": 200,
    "final_url": "https://example.com/dashboard",
    "body": "<html>...</html>",
    "actions_ok": true,
    "actions": [
      { "index": 0, "type": "fill", "ok": true, "tookMs": 85 },
      { "index": 5, "type": "evaluate", "ok": true, "value": ["19 900 ₼", "24 500 ₼"], "tookMs": 3 },
      { "index": 6, "type": "screenshot", "ok": true, "image": "/9j/4AAQSkZJRg...", "contentType": "image/jpeg", "tookMs": 140 }
    ]
  }
}
```

- When an action fails (element not found, time ran out) the remaining actions are skipped, actions_ok is false, and the page's HTML at that moment and the failed action's error come back. The request is still charged, because the browser ran.
- The script runs only inside the opened page, like ordinary browser JavaScript: document, window, fetch and localStorage are available, there is no access to the server or files. The returned value may be up to 1 MB.
- Actions do not pass captchas or bot checks (reCAPTCHA, Turnstile and the like). Mass account registration, sending spam, bypassing captchas or protections and signing in to accounts you are not allowed to use are forbidden; such use gets access blocked.

## Limits

| Limit | Value |
|---|---|
| Longest wait of a sync request | 30 s |
| Longest wait of an async request | 60 s |
| Largest request body | 1 MB |
| Largest response body kept | 2 MB |
| Requests per minute | 120 |
| Sync requests running at once | 5 |
| Async requests queued or running at once | 200 |
| How long an async answer is kept | 24 h |
| Sessions kept | 100 |
| An unused session is removed after | 7 days |
| Browser actions per request | 50 |
| Longest wait of an async request with actions | 120 s |

## Prices

A request is charged when the target answers, whatever the status code (404, 500 and so on). Nothing is charged when the target cannot be reached or the service is temporarily unavailable. A request is charged only once.

Current prices are shown in the [Appon panel](https://appon.az/panel/http-requests). There are four tiers: plain request, residential IP, browser rendering and rendering with browser actions.

### Error codes

| Code | Description |
|---|---|
| `401` | The API key is missing or wrong. |
| `403` | The API key is inactive, expired or not tied to a customer. |
| `402` | Not enough balance (the price of requests in progress counts too). |
| `404` | No such request at the status address, or it is not yours. |
| `422` | A parameter is wrong: the address is not public, timeout is over the limit, the method is wrong and so on. The answer names the field. |
| `429` | The per-minute limit is exceeded or too many requests run at once (5 sync, 200 async). See the Retry-After header. |
| `502` | The target could not be reached. Nothing is charged. |
| `503` | The service is temporarily unavailable. Try again shortly. Nothing is charged. |
| `504` | The request was stopped because it timed out. Nothing is charged. |

## Useful tips

- Try the plain mode first; add residential when the site answers with an empty or blocked page and render when the content is loaded by JavaScript.
- Use async mode for long or slow sites: it does not block and waits up to 60 seconds.
- When you send many requests use async mode: 5 sync requests or 200 async requests are accepted at once. On a 429 wait for Retry-After and retry.
- Instead of polling the status endpoint very often, give a webhook_url or poll every 1-2 seconds.
- The headers and body of your request are not kept: they are deleted as soon as the request ran. The history shows only host, status, price and time.

## Examples

Ready examples are in the [`examples`](examples) folder: cURL, PHP, Python, Node.js.

Machine-readable description: [`openapi.yaml`](openapi.yaml).
