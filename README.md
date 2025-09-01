# Task Scheduler

A lightweight internal task scheduling tool with a RESTful Laravel backend and responsive Vue.js frontend.

## Features

- **Task Management**: Create, update, delete, and search tasks
- **User Management**: Manage users with availability status
- **Authentication**: Secure login with Laravel Sanctum
- **Responsive UI**: Modern Bootstrap-based interface
- **Real-time Updates**: Dynamic task and user status updates

## Tech Stack

### Backend
- **Laravel 10** - PHP framework
- **MySQL** - Database
- **Laravel Sanctum** - API authentication
- **Eloquent ORM** - Database operations

### Frontend
- **Vue.js 3** - JavaScript framework
- **TypeScript** - Type safety
- **Pinia** - State management
- **Bootstrap 5** - UI framework
- **Vite** - Build tool

## Installation

### Prerequisites
- PHP 8.1+
- Node.js 16+
- MySQL 8.0+
- Composer
- npm

### Backend Setup

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd task-scheduler-backend
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database configuration**
   ```bash
   # Update .env with your database credentials
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=task_scheduler
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. **Run migrations and seeders**
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Start the server**
   ```bash
   php artisan serve --host=0.0.0.0 --port=8001
   ```

### Frontend Setup

1. **Navigate to frontend directory**
   ```bash
   cd task-scheduler-frontend
   ```

2. **Install dependencies**
   ```bash
   npm install
   ```

3. **Start development server**
   ```bash
   npm run dev
   ```

## Usage

### Default Credentials

**Admin User:**
- Email: `admin@example.com`
- Password: `password`

**Regular Users:**
- Email: `user1@example.com`, `user2@example.com`, etc.
- Password: `password`

### Features

1. **Login**: Access the application at `http://localhost:3000`
2. **Dashboard**: View task statistics and recent activity
3. **Tasks**: Create, edit, and manage tasks
4. **Users**: Manage users (admin only)
5. **Availability**: Toggle user availability status

## API Endpoints

### Authentication
- `POST /api/login` - User login
- `POST /api/logout` - User logout
- `GET /api/me` - Get current user

### Tasks
- `GET /api/tasks` - List tasks
- `POST /api/tasks` - Create task
- `PUT /api/tasks/{id}` - Update task
- `DELETE /api/tasks/{id}` - Delete task
- `GET /api/task-statuses` - Get task statuses

### Users
- `GET /api/users` - List users (admin only)
- `POST /api/users` - Create user (admin only)
- `PUT /api/users/{id}` - Update user (admin only)
- `DELETE /api/users/{id}` - Delete user (admin only)
- `PATCH /api/users/{id}/toggle-availability` - Toggle availability

## Project Structure

```
task-scheduler/
├── task-scheduler-backend/          # Laravel API
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/         # API controllers
│   │   │   ├── Requests/           # Form requests
│   │   │   ├── Resources/          # API resources
│   │   │   └── Middleware/          # Custom middleware
│   │   ├── Models/                 # Eloquent models
│   │   └── Services/               # Business logic
│   ├── database/
│   │   ├── migrations/             # Database migrations
│   │   └── seeders/                # Database seeders
│   └── routes/api.php              # API routes
└── task-scheduler-frontend/         # Vue.js frontend
    ├── src/
    │   ├── api/                    # API client
    │   ├── components/             # Vue components
    │   ├── stores/                 # Pinia stores
    │   ├── views/                  # Page components
    │   └── types/                  # TypeScript types
    └── package.json
```

## Development

### Backend Development
- Run tests: `php artisan test`
- Generate API documentation: `php artisan route:list`
- Clear cache: `php artisan cache:clear`

### Frontend Development
- Build for production: `npm run build`
- Preview production build: `npm run preview`
- Type checking: `npm run type-check`

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## License

This project is open source and available under the [MIT License](LICENSE).
