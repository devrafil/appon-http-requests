#!/usr/bin/env bash
# Usage: API_KEY=... ./curl.sh
curl -X POST "https://appon.az/api/http-requests" \
  -H "Authorization: Bearer $API_KEY" \
  -H "Content-Type: application/json" \
  -d '{"url": "https://example.com/api/items", "method": "GET", "country": "US"}'
