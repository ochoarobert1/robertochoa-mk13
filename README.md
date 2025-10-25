# Headless WordPress + Vue.js Setup

This project provides a Docker Compose setup for running a headless WordPress backend with a Vue.js frontend.

## Services

- **WordPress**: Headless CMS (Port 8080)
- **MySQL**: Database for WordPress
- **Vue.js**: Frontend application (Port 3000)

## Quick Start

1. Start the services:
```bash
docker-compose up -d
```

2. Access WordPress admin:
   - URL: http://localhost:8080/wp-admin
   - Complete the WordPress installation

3. Access Vue.js frontend:
   - URL: http://localhost:3000

## WordPress Setup

After starting the containers:

1. Go to http://localhost:8080 and complete WordPress installation
2. Install and activate the "Application Passwords" plugin for API authentication
3. Create some posts to test the API connection

## API Endpoints

WordPress REST API is available at:
- Posts: http://localhost:8080/wp-json/wp/v2/posts
- Pages: http://localhost:8080/wp-json/wp/v2/pages

## Development

- WordPress files are persisted in Docker volumes
- Vue.js files are mounted for hot reloading
- Database data is persisted in Docker volumes

## Environment Variables

Edit `.env` file to change database credentials.