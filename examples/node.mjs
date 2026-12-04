// Node.js 18+
const response = await fetch("https://appon.az/api/http-requests", {
  method: "POST",
  headers: {
    Authorization: `Bearer ${process.env.API_KEY}`,
    "Content-Type": "application/json",
  },
  body: JSON.stringify({
    url: "https://example.com/api/items",
    method: "GET",
    country: "US",
  }),
});

const result = await response.json();
console.log(result.data.status);
console.log(result.data.body);
