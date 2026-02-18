# CRM Application

A modern, full-featured Customer Relationship Management system built with **Laravel 11**, **React 19**, **Inertia.js**, and **TailwindCSS**. Features a stunning dark glassmorphism UI with real-time CRUD operations, dynamic dashboard analytics, and AI-powered lead scoring.

---

## ✨ Features

- **Dashboard** — Real-time KPIs, sales funnel, monthly revenue charts, top performers, recent activity
- **Leads Management** — Full pipeline tracking with status, source, value, AI scoring
- **Contacts Management** — Contact CRM with email, phone, position, company linking
- **Companies Management** — Company directory with industry, website, address details
- **Deals Management** — Deal pipeline with stages, probability, value tracking
- **Tasks Management** — Task board with priority, status, due dates, mark-complete
- **Authentication** — Login, register, logout with session-based auth
- **REST API** — Full API with Sanctum token auth (`/api/v1/*`)
- **Validation** — All fields required with descriptive error messages
- **Dark Theme** — Premium glassmorphism design with smooth animations

---

## 🛠 Tech Stack

| Layer       | Technology                                            |
|-------------|-------------------------------------------------------|
| Backend     | PHP 8.2+, Laravel 11                                  |
| Frontend    | React 19, Inertia.js 2, TailwindCSS 3                |
| Database    | SQLite (default) / MySQL / PostgreSQL                 |
| Auth        | Laravel Sanctum (session + token)                     |
| Build       | Vite 6, PostCSS                                       |
| Charts      | Chart.js 4 + react-chartjs-2                          |
| Icons       | Heroicons 2                                           |
| Packages    | Spatie Permission, Spatie Activity Log, L5-Swagger     |

---

## 📁 Directory Structure

```
crm/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/V1/           # REST API controllers
│   │   │   ├── AuthController    # Login/Register/Logout
│   │   │   ├── CrudController    # CRUD for all modules
│   │   │   └── PageController    # Inertia page rendering
│   │   ├── Middleware/            # Inertia middleware
│   │   ├── Requests/             # Form request validators
│   │   └── Resources/            # API resources (JSON transformers)
│   ├── Models/                   # Eloquent models (User, Lead, Contact, etc.)
│   ├── Repositories/
│   │   ├── Interfaces/           # Repository contracts
│   │   └── Eloquent/             # Repository implementations
│   ├── Services/                 # Business logic (LeadService, DashboardService, etc.)
│   └── Providers/                # Service providers
├── database/
│   ├── factories/                # Model factories for seeding
│   ├── migrations/               # Database schema migrations
│   └── seeders/                  # Data seeders
├── resources/
│   ├── css/                      # TailwindCSS stylesheets
│   ├── js/
│   │   ├── Components/           # Reusable React components (Modal, etc.)
│   │   ├── Layouts/              # App layout with sidebar navigation
│   │   ├── Pages/
│   │   │   ├── Auth/             # Login & Register pages
│   │   │   ├── Dashboard.jsx     # Analytics dashboard
│   │   │   ├── Leads.jsx         # Leads CRUD page
│   │   │   ├── Contacts.jsx      # Contacts CRUD page
│   │   │   ├── Companies.jsx     # Companies CRUD page
│   │   │   ├── Deals.jsx         # Deals CRUD page
│   │   │   └── Tasks.jsx         # Tasks CRUD page
│   │   ├── app.jsx               # React app entry point
│   │   └── bootstrap.js          # Axios configuration
│   └── views/                    # Blade templates (app shell)
├── routes/
│   ├── web.php                   # Inertia web routes
│   └── api.php                   # REST API routes
├── config/                       # Laravel configuration files
├── public/                       # Public assets & compiled builds
└── storage/                      # Logs, cache, sessions
```

---

## 🚀 Installation & Setup

### Prerequisites

- PHP 8.2+
- Composer
- Node.js 18+ & NPM
- SQLite (default) or MySQL/PostgreSQL

### Step-by-Step Setup

```bash
# 1. Clone the repository
git clone <repository-url> crm
cd crm

# 2. Install PHP dependencies
composer install

# 3. Install Node.js dependencies
npm install

# 4. Create environment file
cp .env.example .env

# 5. Generate application key
php artisan key:generate

# 6. Create SQLite database (or configure MySQL in .env)
touch database/database.sqlite

# 7. Run database migrations
php artisan migrate

# 8. Seed the database with sample data
php artisan db:seed

# 9. Build frontend assets
npm run build

# 10. Start the development server
php artisan serve
```

### Development Mode

For hot-reloading during development, run both servers:

```bash
# Terminal 1 — Vite dev server (hot reload)
npm run dev

# Terminal 2 — Laravel server
php artisan serve
```

The application will be available at `http://localhost:8000`.

### Default Login Credentials

| Email              | Password   | Role  |
|--------------------|------------|-------|
| admin@crm.local    | password   | Admin |

---

## 🔑 Environment Configuration

Key `.env` variables:

```env
APP_NAME="CRM"
APP_URL=http://localhost:8000
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database/database.sqlite
```

For MySQL, update:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crm_database
DB_USERNAME=root
DB_PASSWORD=your_password
```

---

## 📡 API Endpoints

The REST API is available at `/api/v1/` with Sanctum token authentication.

```
POST   /api/v1/login          # Get auth token
POST   /api/v1/register       # Register user

GET    /api/v1/dashboard       # Dashboard stats
GET    /api/v1/leads           # List leads
POST   /api/v1/leads           # Create lead
GET    /api/v1/leads/{id}      # Get lead
PUT    /api/v1/leads/{id}      # Update lead
DELETE /api/v1/leads/{id}      # Delete lead

# Same pattern for /contacts, /companies, /deals, /tasks
```

---

## � AI Lead Scoring

The CRM includes a built-in AI lead scoring engine (`AiService`) that automatically calculates a score (0–100) for each lead based on **5 weighted factors**:

| Factor              | Max Points | How It Works                                                   |
|---------------------|------------|----------------------------------------------------------------|
| Deal Value          | 30         | Higher value = higher score ($100k+ = 30pts, $1k = 5pts)     |
| Activity (Notes)    | 25         | More conversation notes = more engagement (5pts per note)      |
| Source Quality      | 20         | Referral=20, Website=15, Social=12, Email=10, Cold Call=8      |
| Recency             | 15         | Days since last activity (≤1 day=15, ≤7 days=9, >30 days=0)  |
| Status Progression  | 10         | Proposal=10, Qualified=8, Contacted=5, New=3                  |

The score is automatically recalculated on every lead create/update.

Additional AI features:
- **Sentiment Analysis** — Analyzes lead notes for positive/neutral/negative sentiment
- **Follow-up Email Generation** — Generates context-aware email templates based on lead status
- **Note Summarization** — Extracts key themes and keywords from conversation history

---

## �🧪 Testing

```bash
# Run PHP tests
php artisan test

# Run with coverage
php artisan test --coverage
```

---

## 📝 Available Commands

| Command                    | Description                         |
|----------------------------|-------------------------------------|
| `php artisan serve`        | Start development server            |
| `npm run dev`              | Start Vite hot-reload server        |
| `npm run build`            | Build production assets             |
| `php artisan migrate`      | Run database migrations             |
| `php artisan db:seed`      | Seed database with sample data      |
| `php artisan migrate:fresh --seed` | Reset & reseed database     |
| `php artisan route:list`   | List all registered routes          |
| `php artisan test`         | Run test suite                      |

---

## 📄 License

This project is proprietary software.
