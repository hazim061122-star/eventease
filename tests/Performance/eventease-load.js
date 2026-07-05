import http from 'k6/http';
import { check } from 'k6';

export const options = {
  scenarios: {
    one_hundred_users: {
      executor: 'constant-vus',
      vus: 100,
      duration: '60s',
    },
  },
  thresholds: {
    http_req_failed: ['rate<0.01'],
    http_req_duration: ['p(95)<3000'],
  },
};

const baseUrl = __ENV.BASE_URL || 'http://127.0.0.1:8000';
const username = __ENV.TEST_USERNAME || 'admin';
const password = __ENV.TEST_PASSWORD || 'password123';

export function setup() {
  const loginPage = http.get(`${baseUrl}/login`);
  const token = loginPage.html().find('input[name="_token"]').attr('value');
  const response = http.post(`${baseUrl}/login`, { _token: token, username, password }, { redirects: 0 });
  check(response, { 'login accepted': (r) => r.status === 302 });
  return { cookies: http.cookieJar().cookiesForURL(baseUrl) };
}

export default function (data) {
  const params = { cookies: {} };
  for (const [name, values] of Object.entries(data.cookies)) params.cookies[name] = values[0];
  const dashboard = http.get(`${baseUrl}/dashboard`, params);
  check(dashboard, { 'dashboard loaded': (r) => r.status === 200, 'under 3 seconds': (r) => r.timings.duration < 3000 });
}
