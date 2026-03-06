# BungePulse NSI — API Documentation

## Base URL

```
Production: https://bungepulse.ke/api/v1
Staging:    https://staging.bungepulse.ke/api/v1
```

## Authentication

Public endpoints require no authentication. Analyst and Institution endpoints use Laravel Sanctum bearer tokens.

```
Authorization: Bearer {your-api-token}
```

## Rate Limits

| Tier         | Requests/min | Daily Limit |
|--------------|-------------|-------------|
| Public       | 60          | 5,000       |
| Analyst      | 120         | 20,000      |
| Institution  | 300         | Unlimited   |

## Endpoints

### MPs

#### List MPs
```
GET /api/v1/mps
```

| Parameter     | Type   | Description                     |
|---------------|--------|---------------------------------|
| q             | string | Search query                    |
| party         | string | Filter by party                 |
| county        | string | Filter by county                |
| status        | string | Filter: active, suspended, etc. |
| page          | int    | Page number (default: 1)        |
| per_page      | int    | Items per page (default: 24)    |

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "slug": "john-doe",
      "name": "John Doe",
      "constituency": "Example",
      "county": "Nairobi",
      "party": "Party A",
      "seat_type": "constituency",
      "status": "active",
      "parliament_number": 13
    }
  ],
  "meta": { "current_page": 1, "last_page": 15, "total": 349 }
}
```

#### Get MP Details
```
GET /api/v1/mps/{slug}
```

Returns full MP profile including committees, sponsored bills, moved motions, and attendance summary.

---

### Bills

#### List Bills
```
GET /api/v1/bills
```

| Parameter     | Type   | Description                         |
|---------------|--------|-------------------------------------|
| q             | string | Search query                        |
| status        | string | Filter by status                    |
| category      | string | Filter by category                  |
| sponsor_type  | string | government, private_member, committee |
| page          | int    | Page number                         |

#### Get Bill Details
```
GET /api/v1/bills/{slug}
```

Returns bill with sponsor, committee, hansard entries, and AI risk assessments.

---

### Motions

#### List Motions
```
GET /api/v1/motions
```

#### Get Motion Details
```
GET /api/v1/motions/{slug}
```

---

### Committees

#### List Committees
```
GET /api/v1/committees
```

#### Get Committee Details
```
GET /api/v1/committees/{slug}
```

---

### Budgets

#### List Budgets
```
GET /api/v1/budgets
```

#### Get Budget Details
```
GET /api/v1/budgets/{slug}
```

---

### Hansard

#### List Hansard Entries
```
GET /api/v1/hansard
```

#### Get Hansard Entry
```
GET /api/v1/hansard/{slug}
```

---

### Editorials

#### List Editorials
```
GET /api/v1/editorials
```

#### Get Editorial
```
GET /api/v1/editorials/{slug}
```

---

### Search (Global)

```
GET /api/v1/search?q={query}
```

Searches across MPs, bills, motions, hansard, and editorials simultaneously.

---

## Internal API (n8n ↔ Laravel)

**Base:** `/internal/api/`
**Auth:** `X-Internal-Secret` header required.

| Endpoint                          | Method | Description                     |
|-----------------------------------|--------|---------------------------------|
| `/internal/api/mp-context/{id}`   | GET    | Computed MP profile context     |
| `/internal/api/dimensions`        | GET    | All dimension keyword sets      |
| `/internal/api/dimensions/{key}`  | GET    | Specific dimension keywords     |
| `/internal/api/health`            | GET    | System health check             |

---

## Webhooks

### Paystack
```
POST /webhooks/paystack
```
Verified via `X-Paystack-Signature` HMAC-SHA512 header.

### Telegram
```
POST /webhooks/telegram
```
Verified via `X-Telegram-Bot-Api-Secret-Token` header.

---

## Error Responses

```json
{
  "message": "Resource not found.",
  "status": 404
}
```

| Code | Meaning                    |
|------|----------------------------|
| 401  | Authentication required    |
| 403  | Insufficient plan tier     |
| 404  | Resource not found         |
| 422  | Validation error           |
| 429  | Rate limit exceeded        |
| 500  | Internal server error      |

