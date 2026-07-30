#!/bin/sh
set -e

envsubst '${API_BASE_URL}' < /usr/share/nginx/html/js/config.template.js > /usr/share/nginx/html/js/config.js

echo "Frontend configured with API_BASE_URL=${API_BASE_URL}"

exec "$@"