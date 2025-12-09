## Modules
    • Framework: Laravel
    • Database: MongoDB
    • Architecture: Service–Repository Pattern
    • API Tools: Postman or Insomnia
    • Optional Bonus: Docker, JWT Auth


## 1. Entities
    a. Household
    • id
    • owner_name (string, required)
    • address (string, required)
    • block (string, optional)
    • no (string, optional)
    • created_at, updated_at
    b. Waste (Base Class)
    • id
    • household_id (ref Household)
    • pickup_date (datetime, nullable)
    • status (enum: pending, scheduled, completed, canceled)
    • created_at, updated_at
    Waste Subclasses
    • WasteOrganic → Auto-cancel if not picked up after 3 days
    • WastePlastic → Normal rules, no extra fields
    • WastePaper → Normal rules, no extra fields
    • WasteElectronic → Requires safety_check flag before scheduling
    Store in MongoDB with a type field (discriminator), e.g.:
    {
    "_id": "64ffec9b12a",
    "household_id": "64ffec8c2a1",
    "type": "organic",
    "status": "pending",
    "pickup_date": null
    }
    c. Payment
    • id
    • household_id (ref Household)
    • amount (decimal, required)
    • payment_date (datetime)
    • status (enum: pending, paid, failed)

## 2. Project

API for a Community Waste Collection System. The system
manages households, their waste pickup requests, and payments for collection
services. Waste entities is OOP inheritance

## 3. API

    a. Household API
    • POST /api/households → Create new household
    • GET /api/households → List households (search, filter by block/no, paginate)
    • GET /api/households/{id} → Get details
    • PUT /api/households/{id} → Update household
    • DELETE /api/households/{id} → Delete household
    b. Waste Pickup API
    • POST /api/pickups → Create new waste pickup request (type required)
    • GET /api/pickups → List pickups (filter by status, type, household_id,
    paginate)
    • PUT /api/pickups/{id}/schedule → Schedule pickup (set pickup_date, update
    status)
    • PUT /api/pickups/{id}/complete → Mark pickup completed
    • PUT /api/pickups/{id}/cancel → Cancel pickup
    c. Payment API
    • POST /api/payments → Create payment (linked to household)
    • GET /api/payments → List payments (filter by status, household, date range)
    • PUT /api/payments/{id}/confirm → Confirm payment
    d. Reporting API
    • Waste Summary
    GET /api/reports/waste-summary
    → Aggregated pickups grouped by waste type & status
    • Payment Summary
    GET /api/reports/payment-summary
    → Total payments by status + total revenue
    • Household Pickup History
    GET /api/reports/households/{id}/history
    → Pickup requests + payment history for one household

## 4. Business rules and system

    a. Household API
    • POST /api/households → Create new household
    • GET /api/households → List households (search, filter by block/no, paginate)
    • GET /api/households/{id} → Get details
    • PUT /api/households/{id} → Update household
    • DELETE /api/households/{id} → Delete household
    b. Waste Pickup API
    • POST /api/pickups → Create new waste pickup request (type required)
    • GET /api/pickups → List pickups (filter by status, type, household_id,
    paginate)
    • PUT /api/pickups/{id}/schedule → Schedule pickup (set pickup_date, update
    status)
    • PUT /api/pickups/{id}/complete → Mark pickup completed
    • PUT /api/pickups/{id}/cancel → Cancel pickup
    c. Payment API
    • POST /api/payments → Create payment (linked to household)
    • GET /api/payments → List payments (filter by status, household, date range)
    • PUT /api/payments/{id}/confirm → Confirm payment
    d. Reporting API
    • Waste Summary
    GET /api/reports/waste-summary
    → Aggregated pickups grouped by waste type & status
    • Payment Summary
    GET /api/reports/payment-summary
    → Total payments by status + total revenue
    • Household Pickup History
    GET /api/reports/households/{id}/history
    → Pickup requests + payment history for one household

## 5. Requirement
    a. Repository Layer:
    • HouseholdRepository, WasteRepository, PaymentRepository,
    ReportRepository
    b. Service Layer:
    • HouseholdService, WasteService, PaymentService, ReportService
    c. Model Layer:
    • Household, Payment,
    • Waste (base class) + WasteOrganic, WastePlastic, WastePaper,
    WasteElectronic (inheritance)
    d. Controllers using RESTful API style.
    e. Form Request validation for input.
    f. API Resource classes for JSON responses.
    g. Proper HTTP status codes.
    h. At least 1 Feature Test (API) and 1 Unit Test (Service/Repository)

## 6. Results
    a. Laravel project with MongoDB configured.
    b. Source code following the above structure.
    c. Postman/Insomnia collection for testing.
    d. README with:
    • Setup steps
    • How to run migrations/seeding
    • Example API requests

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
