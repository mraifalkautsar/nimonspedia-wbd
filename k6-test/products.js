import http from 'k6/http';
import { check, sleep, group } from 'k6';
import { Trend } from 'k6/metrics';

// Base URL of the application. Adjust if needed.
const BASE_URL = __ENV.BASE_URL || 'http://localhost:8000';

// Custom trends to track duration of each endpoint type
const getAllProductsTrend = new Trend('get_all_products_duration');
const getProductsWithRangeTrend = new Trend('get_products_with_range_duration');
const getProductsWithFilterTrend = new Trend('get_products_with_filter_duration');
const getProductsWithSearchTrend = new Trend('get_products_with_search_duration');

export const options = {
  stages: [
    { duration: '30s', target: 20 }, // Ramp-up to 20 virtual users over 30 seconds
    { duration: '1m', target: 20 },  // Stay at 20 virtual users for 1 minute
    { duration: '10s', target: 0 },  // Ramp-down to 0 users
  ],
  thresholds: {
    'http_req_failed': ['rate<0.01'],   // http errors should be less than 1%
    'http_req_duration': ['p(95)<500'], // 95% of requests should be below 500ms
    'get_all_products_duration': ['p(95)<400'],
    'get_products_with_range_duration': ['p(95)<450'],
    'get_products_with_filter_duration': ['p(95)<450'],
    'get_products_with_search_duration': ['p(95)<450'],
  },
};

export default function () {
  group('1. Get All Products', function () {
    const res = http.get(`${BASE_URL}/api/products/search`);
    check(res, { 'status is 200': (r) => r.status === 200 });
    getAllProductsTrend.add(res.timings.duration);
  });

  sleep(1);

  group('2. Get Products with Price Range', function () {
    const minPrice = 10000;
    const maxPrice = 100000;
    const res = http.get(`${BASE_URL}/api/products/search?min_price=${minPrice}&max_price=${maxPrice}`);
    check(res, { 'status is 200': (r) => r.status === 200 });
    getProductsWithRangeTrend.add(res.timings.duration);
  });

  sleep(1);

  group('3. Get Products with Category Filter', function () {
    // Assuming '1' and '2' are valid category IDs in your database
    const categoryIds = [1, 2];
    const res = http.get(`${BASE_URL}/api/products/search?categories[]=${categoryIds[0]}&categories[]=${categoryIds[1]}`);
    check(res, { 'status is 200': (r) => r.status === 200 });
    getProductsWithFilterTrend.add(res.timings.duration);
  });

  sleep(1);

  group('4. Get Products with Search Keyword', function () {
    const keywords = ['sepatu', 'baju', 'tas'];
    const keyword = keywords[Math.floor(Math.random() * keywords.length)];
    const res = http.get(`${BASE_URL}/api/products/search?keyword=${encodeURIComponent(keyword)}`);
    check(res, { 'status is 200': (r) => r.status === 200 });
    getProductsWithSearchTrend.add(res.timings.duration);
  });

  sleep(1);
}
