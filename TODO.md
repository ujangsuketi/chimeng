# TODO: Secure API Token by Using Backend Proxy

## Completed Steps
- [x] Update js/main.js to remove API_TOKEN and token header, change API_URL to backend proxy

## Pending Steps
- [ ] Implement backend server proxy at https://your-backend.com/api-proxy to receive POST requests, add X-API-TOKEN header with "7b3e1a9c8d5f4b2e6a1d0c8f5b3a4e9d0c8f7b6a5e4d3c2b1a0f9e8d7c6b5a4e", and forward to https://test.nakerpisan.site/api-data.php
- [ ] Replace "https://your-backend.com/api-proxy" in js/main.js with your actual backend URL
- [ ] Test the frontend to ensure requests go through backend proxy
