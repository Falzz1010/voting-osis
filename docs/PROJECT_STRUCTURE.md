# 📁 Project Structure

## Core Directories

```
osis-voting/
├── app/
│   ├── Filament/          # Admin panel resources
│   │   ├── Resources/     # CRUD resources
│   │   └── Widgets/       # Dashboard widgets
│   ├── Livewire/          # Real-time components
│   ├── Models/            # Eloquent models
│   └── Policies/          # Authorization policies
├── database/
│   ├── migrations/        # Database schema
│   └── seeders/           # Sample data
├── resources/
│   └── views/
│       └── livewire/      # Livewire views
└── routes/
    └── web.php            # Application routes
```

## Key Files

- `app/Models/User.php` - User model dengan role
- `app/Models/Election.php` - Pemilihan model
- `app/Models/Candidate.php` - Kandidat model
- `app/Models/Vote.php` - Vote model
- `app/Livewire/VotingPage.php` - Voting component
- `app/Filament/Widgets/StatsOverview.php` - Dashboard stats
- `app/Filament/Widgets/VotingChart.php` - Results chart

## Database Schema

**users** - Admin, Panitia, Siswa
**roles** - Role definitions
**elections** - Pemilihan data
**candidates** - Kandidat data
**votes** - Voting records
**activity_logs** - Audit trail
