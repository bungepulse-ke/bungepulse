# BungePulse NSI — Deployment Guide

## Prerequisites

- Docker & Docker Compose v2+
- Domain with DNS configured (e.g. `bungepulse.ke`)
- SSL certificate (Let's Encrypt recommended)
- Minimum 4GB RAM, 2 vCPUs VPS
- API keys: Anthropic, Paystack, Twilio, Telegram

## Quick Deploy

```bash
# 1. Clone
git clone https://github.com/bungepulse/bungepulse-nsi.git
cd bungepulse-nsi

# 2. Configure
cp .env.example .env
nano .env  # Fill in all credentials

# 3. Deploy
chmod +x deploy.sh scripts/*.sh
./deploy.sh
```

## Step-by-Step

### 1. Environment Setup

Copy `.env.example` to `.env` and configure all sections:

```bash
cp .env.example .env
```

**Critical variables:**
- `APP_KEY` — Generated automatically by deploy script
- `DB_PASSWORD` — Strong MySQL password
- `MEILISEARCH_KEY` — Random master key
- `INTERNAL_API_SECRET` — Shared secret for n8n ↔ Laravel
- `N8N_ENCRYPTION_KEY` — n8n encryption key
- `AI_API_KEY` — Anthropic Claude API key
- `PAYSTACK_SECRET_KEY` — Paystack secret key

### 2. Build & Start

```bash
docker-compose build --no-cache
docker-compose up -d
```

### 3. Initialize Database

```bash
docker-compose exec app php artisan migrate --force
docker-compose exec app php artisan scout:sync-index-settings
```

### 4. Import n8n Workflows

1. Navigate to `http://your-domain:5678`
2. Create admin account
3. Add credentials in Settings → Credentials:
   - **MySQL**: host=`db`, port=`3306`, user/pass from `.env`
   - **Anthropic API**: Header Auth with `x-api-key`
   - **Twilio**: Account SID + Auth Token
   - **Telegram**: Bot Token
4. Import each JSON from `n8n/workflows/`
5. Activate all workflows

### 5. SSL Setup (Production)

```bash
# Install certbot
apt install certbot python3-certbot-nginx

# Get certificate
certbot certonly --standalone -d bungepulse.ke -d www.bungepulse.ke

# Copy certs
cp /etc/letsencrypt/live/bungepulse.ke/fullchain.pem nginx/ssl/
cp /etc/letsencrypt/live/bungepulse.ke/privkey.pem nginx/ssl/
```

Update `nginx/conf.d/bungepulse.conf` to add the SSL server block.

### 6. Cache & Optimize

```bash
docker-compose exec app php artisan config:cache
docker-compose exec app php artisan route:cache
docker-compose exec app php artisan view:cache
docker-compose exec app php artisan optimize
```

## Monitoring

### Logs

```bash
# Laravel logs
docker-compose exec app tail -f storage/logs/laravel.log

# Nginx access/error logs
docker-compose logs -f nginx

# Queue worker
docker-compose logs -f queue

# n8n execution logs
docker-compose logs -f n8n
```

### Health Checks

```bash
# Laravel health
curl http://localhost/health

# Meilisearch health
curl http://localhost:7700/health

# n8n health
curl http://localhost:5678/healthz
```

## Backup Strategy

```bash
# Run daily backup
./scripts/backup.sh

# Backup MySQL
docker-compose exec db mysqldump -u root -p$DB_PASSWORD bungepulse > backup.sql

# Backup n8n
docker cp bungepulse_n8n:/home/node/.n8n ./backups/n8n/
```

## Scaling

| Component    | Scale Strategy                              |
|-------------|---------------------------------------------|
| Laravel App  | Add replicas behind Nginx load balancer     |
| Queue Worker | Scale `queue` service: `--scale queue=3`    |
| Redis        | Redis Cluster for HA                        |
| MySQL        | Master-replica replication                  |
| Meilisearch  | Meilisearch Cloud for managed scaling       |
| n8n          | Single instance (stateful orchestrator)     |

## Troubleshooting

| Issue                     | Solution                                              |
|---------------------------|-------------------------------------------------------|
| 502 Bad Gateway           | Check `app` container: `docker-compose logs app`      |
| Queue jobs stuck          | Restart queue: `docker-compose restart queue`         |
| Search not working        | Reindex: `php artisan scout:import "App\Models\Mp"` |
| n8n webhook fails         | Check `INTERNAL_API_SECRET` matches in both services  |
| Meilisearch OOM           | Increase `MEILI_HTTP_PAYLOAD_SIZE_LIMIT`              |

