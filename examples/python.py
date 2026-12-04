# pip install requests
import os
import requests

response = requests.post(
    "https://appon.az/api/http-requests",
    headers={"Authorization": "Bearer " + os.environ["API_KEY"]},
    json={"url": "https://example.com/api/items", "method": "GET", "country": "US"},
    timeout=40,
)

result = response.json()
print(result["data"]["status"])
print(result["data"]["body"])
