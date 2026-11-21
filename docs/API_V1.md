# Tellar Mobile API (v1)

Base URL: `https://<your-domain>/api/v1`

All endpoints return JSON. Send `Accept: application/json` on every request.
Authenticated endpoints require a Sanctum bearer token:

```
Authorization: Bearer <token>
```

The legacy `/api` endpoints remain online while older app builds migrate. New
mobile work should use `/api/v1`.

## Response envelope

Success:

```json
{
  "success": true,
  "message": "Login successful",
  "data": { },
  "meta": { }
}
```

Failure:

```json
{
  "success": false,
  "message": "The submitted data is invalid.",
  "code": "validation_failed",
  "errors": {
    "email": ["The email field is required."]
  }
}
```

Common status codes: `200`, `201`, `202` (processing), `400`, `401`, `402`
(insufficient wallet balance), `403`, `404`, `409`, `419` (OTP/token expired),
`422` (validation or failed purchase), `429`, `500`, `502` (provider failure),
`503` (provider unavailable).

## Authentication flow

1. `POST /auth/register`

```json
{
  "first_name": "Ada",
  "last_name": "Lovelace",
  "email": "ada@example.com",
  "phone": "08012345678",
  "password": "Secret123!",
  "password_confirmation": "Secret123!",
  "referral_code": "ABC123"
}
```

The response contains `data.verification.payload`. A six digit code is emailed
to the user.

2. `POST /auth/email/verify`

```json
{
  "payload": "<data.verification.payload>",
  "otp": "123456",
  "device_name": "iPhone 15"
}
```

The response contains `data.token` and `data.user`. Store the token securely.

3. `POST /auth/email/resend` with `{ "payload": "..." }` sends a new code.

If login finds an inactive account it returns `403` with code
`account_inactive` and a fresh `data.verification` object.

### Login

`POST /auth/login`

```json
{
  "account": "ada@example.com",
  "password": "Secret123!",
  "device_name": "iPhone 15"
}
```

`account` accepts an email address or an 11-digit phone number. If the account
has email two-factor enabled the API returns `202` with
`data.two_factor_required` and `data.challenge`; finish with
`POST /auth/two-factor/verify` using `{ "challenge": "...", "code": "123456" }`.

### Password reset

1. `POST /auth/forgot-password` with `{ "account": "ada@example.com" }`
2. `POST /auth/reset-password/verify` with `{ "payload": "...", "otp": "123456" }`
   returns `data.reset_token`.
3. `POST /auth/reset-password` with
   `{ "reset_token": "...", "password": "...", "password_confirmation": "..." }`.

### Session

| Method | Path | Purpose |
| --- | --- | --- |
| GET | `/auth/me` | Current user and wallet |
| POST | `/auth/logout` | Revoke the current token |
| POST | `/auth/logout-all` | Revoke every token |
| POST | `/auth/change-password` | Change password, revoke other devices |

## Endpoints

### Public

| Method | Path | Purpose |
| --- | --- | --- |
| GET | `/` | API version and health |
| GET | `/dashboard` | Dashboard; personalised when a token is supplied |
| GET | `/content/onboarding` | Onboarding slides |
| GET | `/catalog/networks` | Airtime networks |
| GET | `/catalog/data-plans` | Data plans; optional `network`, `search` |
| GET | `/catalog/electricity-providers` | Electricity providers |
| POST | `/catalog/electricity/validate-meter` | Verify a meter number |
| GET | `/catalog/esim-plans` | Active eSIM plans |

### Profile and wallet

| Method | Path | Purpose |
| --- | --- | --- |
| GET | `/profile` | Profile |
| PATCH | `/profile` | Update names, phone, WhatsApp, Telegram, notifications |
| DELETE | `/profile` | Close account (requires password) |
| GET | `/wallet` | Balance and totals |
| GET | `/wallet/statement` | Paginated wallet ledger; `from`, `to`, `per_page` |
| POST | `/wallet/top-up` | Start a Paystack top-up for `{ "amount": 5000 }` |

### Transactions

| Method | Path | Purpose |
| --- | --- | --- |
| GET | `/transactions` | Filters: `status`, `type`, `search`, `from`, `to`, `per_page` |
| GET | `/transactions/{id-or-order-id}` | Transaction with event timeline |

### Purchases

All purchases debit the wallet atomically. If the provider fails the amount is
refunded and the response has code `purchase_failed`. Accounts that need KYC
receive `403` with code `kyc_required`.

`POST /purchases/airtime`

```json
{ "phone": "08031234567", "network": "mtn", "amount": 1000 }
```

`POST /purchases/data`

```json
{ "phone": "08031234567", "plan_id": 12 }
```

`plan_id` may be replaced with `product_code` (or `plan`) / `data_size` and
optional `network`.

`POST /purchases/electricity`

```json
{
  "meter_number": "12345678901",
  "provider": "ikeja-electric",
  "amount": 5000,
  "phone": "08031234567"
}
```

`POST /purchases/esim/{plan}`

No body is required; the plan price is debited from the wallet.

### Notifications

| Method | Path | Purpose |
| --- | --- | --- |
| GET | `/notifications` | Paginated; `unread=1` to filter |
| POST | `/notifications/{id}/read` | Mark one read |
| POST | `/notifications/read-all` | Mark all read |
| DELETE | `/notifications/{id}` | Delete one |

### KYC

| Method | Path | Purpose |
| --- | --- | --- |
| GET | `/kyc` | Status and latest submission |
| POST | `/kyc` | Submit as `multipart/form-data` |

`POST /kyc` fields: `full_name`, `id_type`, `id_number`, `address` (optional),
`document` (JPG, PNG or PDF, max 5 MB).

### Favourites

| Method | Path | Purpose |
| --- | --- | --- |
| GET | `/favourites` | Saved recipients |
| POST | `/favourites` | `label`, `service` (`airtime`, `data`, `electricity`), `recipient`, `provider` |
| DELETE | `/favourites/{id}` | Remove |

### Support

| Method | Path | Purpose |
| --- | --- | --- |
| GET | `/support-cases` | Paginated; optional `status` |
| POST | `/support-cases` | `subject`, `message`, optional `transaction_id` |
| GET | `/support-cases/{id}` | One case |

### eSIM

| Method | Path | Purpose |
| --- | --- | --- |
| GET | `/esims` | Owned eSIMs |
| GET | `/esims/{id}` | One eSIM with activation details |
| POST | `/esims/{id}/suspend` | Suspend an active eSIM |
| POST | `/esims/{id}/resume` | Resume a suspended eSIM |
| POST | `/esims/{id}/renew` | Renew using the wallet |

### Developer access

| Method | Path | Purpose |
| --- | --- | --- |
| GET | `/api-tokens` | List tokens |
| POST | `/api-tokens` | Create `{ "name": "Tablet", "abilities": ["*"], "expires_in_days": 90 }` |
| DELETE | `/api-tokens/{id}` | Revoke |
| GET | `/api-usage` | Aggregated usage; optional `days` |
| GET | `/webhooks` | List webhooks |
| POST | `/webhooks` | Create `{ "url": "...", "events": ["transaction.status_changed"] }` |
| DELETE | `/webhooks/{id}` | Remove |

The plain-text API token and the webhook signing secret are only returned once,
in the create response.

## Pagination

Paginated responses return items in `data` and pagination details in `meta`:

```json
{
  "meta": {
    "pagination": {
      "current_page": 1,
      "per_page": 20,
      "total": 48,
      "last_page": 3,
      "has_more": true
    }
  }
}
```
