# 📊 ARSITEKTUR SISTEM

## Application Flow Diagram

```
┌─────────────────────────────────────────────────────────────┐
│                    BROWSER (User)                           │
│                  http://localhost:8000                      │
└────────────────────────────┬────────────────────────────────┘
                             │ (HTTP Request)
                             ↓
        ┌────────────────────────────────────────┐
        │   VITE Compiler (npm run dev)          │
        │   Port: 5173 ← CSS/JS Assets           │
        │   ✅ Handles styling & interactivity  │
        └────────────────┬───────────────────────┘
                         │ (Link assets to HTML)
                         ↓
┌────────────────────────────────────────────────────────────┐
│        LARAVEL WEB SERVER (php artisan serve)              │
│                 Port: 8000                                 │
├────────────────────────────────────────────────────────────┤
│  ┌──────────────────────────────────────────────────────┐ │
│  │  ROUTE HANDLER (routes/web.php)                      │ │
│  │  GET /mahasiswa → MahasiswaWebController@index       │ │
│  └──────────────────┬───────────────────────────────────┘ │
│                     ↓                                      │
│  ┌──────────────────────────────────────────────────────┐ │
│  │  WEB CONTROLLER (MahasiswaWebController)             │ │
│  │  Function: Render Views & Call API                  │ │
│  │                                                      │ │
│  │  $response = Http::get('/api/mahasiswa')            │ │
│  │  return view('mahasiswa.index', $data)              │ │
│  └──────────────────┬───────────────────────────────────┘ │
│                     ↓                                      │
│               ┌──────────────┐                            │
│               │ HTTP REQUEST │                            │
│               └──────┬───────┘                            │
│                      ↓                                     │
│  ┌──────────────────────────────────────────────────────┐ │
│  │  ROUTE HANDLER (routes/api.php)                      │ │
│  │  GET /api/mahasiswa → Api\MahasiswaController@index  │ │
│  └──────────────────┬───────────────────────────────────┘ │
│                     ↓                                      │
│  ┌──────────────────────────────────────────────────────┐ │
│  │  API CONTROLLER (Api/MahasiswaController)            │ │
│  │  Function: CRUD Operations & Return JSON            │ │
│  │                                                      │ │
│  │  $mahasiswa = Mahasiswa::where(...)->get();          │ │
│  │  return response()->json(['data' => $mahasiswa]);    │ │
│  └──────────────────┬───────────────────────────────────┘ │
│                     ↓                                      │
│  ┌──────────────────────────────────────────────────────┐ │
│  │  MODEL (App\Models\Mahasiswa)                        │ │
│  │  Database Representation & Relationships             │ │
│  └──────────────────┬───────────────────────────────────┘ │
│                     ↓                                      │
└────────────────────┼────────────────────────────────────────┘
                     │ (SQL Query)
                     ↓
        ┌────────────────────────────┐
        │  MYSQL DATABASE            │
        │  Database: tugas_api        │
        │  Table: mahasiswas         │
        │  ✅ Data Persistence       │
        └────────────────────────────┘
```

---

## Request/Response Cycle Dalam Detail

### 1️⃣ USER CLICKS "LIHAT DATA MAHASISWA"
```
Browser URL: http://localhost:8000/mahasiswa
             ↓
             HTTP GET Request ke port 8000
```

### 2️⃣ LARAVEL ROUTER MATCHES ROUTE
```
Route matching di routes/web.php:
Route::get('/mahasiswa', [MahasiswaWebController::class, 'index']);
             ↓
             Controller method: index()
```

### 3️⃣ WEB CONTROLLER CALLS API
```php
// MahasiswaWebController@index
public function index(Request $request)
{
    $url = 'http://127.0.0.1:8000/api/mahasiswa';
    $response = Http::get($url);  // ← HTTP Call
    $mahasiswa = $response->json()['data'];
    return view('mahasiswa.index', compact('mahasiswa'));
}
```

### 4️⃣ API REQUEST HANDLED
```
Internal HTTP Request ke /api/mahasiswa
             ↓
Route di routes/api.php:
Route::get('/', [MahasiswaController::class, 'index']);
             ↓
API Controller Method: index()
```

### 5️⃣ API CONTROLLER QUERIES DATABASE
```php
// Api/MahasiswaController@index
public function index(Request $request)
{
    $mahasiswa = Mahasiswa::all();  // ← SELECT * FROM mahasiswas
    return response()->json(['data' => $mahasiswa]);
}
```

### 6️⃣ DATABASE RETURNS DATA
```
MySQL:
SELECT * FROM mahasiswas;
             ↓
             [
               { nim: '12345678', nama: 'John Doe', ... },
               { nim: '87654321', nama: 'Jane Doe', ... }
             ]
```

### 7️⃣ API RESPONSE BACK
```json
{
  "success": true,
  "data": [
    { "nim": "12345678", "nama": "John Doe", ... },
    { "nim": "87654321", "nama": "Jane Doe", ... }
  ]
}
```

### 8️⃣ CONTROLLER RENDERS VIEW
```php
// Extract data
$mahasiswa = $response->json()['data'];

// Pass to view
return view('mahasiswa.index', compact('mahasiswa'));
```

### 9️⃣ BLADE TEMPLATE CONVERTS TO HTML
```blade
@foreach($mahasiswa as $mhs)
  <tr>
    <td>{{ $mhs['nim'] }}</td>
    <td>{{ $mhs['nama'] }}</td>
  </tr>
@endforeach
```

### 🔟 VITE LOADS CSS/JS
```html
@vite(['resources/css/app.css', 'resources/js/app.js'])
<!-- Vite automatically loads from http://localhost:5173 -->
```

### 1️⃣1️⃣ BROWSER RENDERS HTML + CSS
```
HTML + CSS + JS → Styled Page ✅
```

---

## Component Relationships

```
┌─────────────────────────────────────────────────────────┐
│              ROUTES                                     │
│  ┌────────────┐  ┌───────────────┐  ┌──────────────┐  │
│  │  web.php   │  │   api.php     │  │  console.php │  │
│  └─────┬──────┘  └───────┬───────┘  └──────────────┘  │
│        │                 │                             │
│        └─────┬───────────┘                             │
│              ↓                                         │
│  ┌───────────────────────────────────────────────┐   │
│  │         CONTROLLERS                           │   │
│  │  ┌────────────────────┐  ┌────────────────┐  │   │
│  │  │ MahasiswaWeb       │  │ Api/Mahasiswa  │  │   │
│  │  │ Controller         │  │ Controller     │  │   │
│  │  │ (Render Views)     │  │ (Return JSON)  │  │   │
│  │  └────────┬───────────┘  └────────┬───────┘  │   │
│  │           │                       │          │   │
│  └───────────┼───────────────────────┼──────────┘   │
│              │                       │               │
│  ┌───────────┴───────────────────────┴──────────┐   │
│  │         MODELS / DATABASE                    │   │
│  │  ┌──────────────────────────────────────┐   │   │
│  │  │  Mahasiswa Model                     │   │   │
│  │  │  (Laravel Eloquent ORM)              │   │   │
│  │  │  ↓                                   │   │   │
│  │  │  MySQL: mahasiswas table             │   │   │
│  │  └──────────────────────────────────────┘   │   │
│  └──────────────────────────────────────────────┘   │
│              ↓                                      │
│  ┌──────────────────────────────────────────────┐  │
│  │         VIEWS (Blade Templates)              │  │
│  │  ┌──────────────┐  ┌──────────────────────┐ │  │
│  │  │ layouts/     │  │ mahasiswa/           │ │  │
│  │  │ app.blade.php│  │ index.blade.php      │ │  │
│  │  │              │  │ create.blade.php     │ │  │
│  │  │              │  │ edit.blade.php       │ │  │
│  │  │              │  │ show.blade.php       │ │  │
│  │  └──────────────┘  └──────────────────────┘ │  │
│  └──────────────────────────────────────────────┘  │
│              ↓                                      │
│  ┌──────────────────────────────────────────────┐  │
│  │    ASSETS (CSS/JS) via Vite                 │  │
│  │  ├ resources/css/app.css                    │  │
│  │  ├ resources/js/app.js                      │  │
│  │  └ Tailwind CSS Framework                   │  │
│  └──────────────────────────────────────────────┘  │
│              ↓                                      │
│  ┌──────────────────────────────────────────────┐  │
│  │         HTML + CSS + JS Browser              │  │
│  │         (Rendered Page to User)              │  │
│  └──────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────┘
```

---

## Data Model (Database)

```
┌─────────────────────────────────────────────────────┐
│  TABLE: mahasiswas                                  │
├─────────────────────────────────────────────────────┤
│ Column          │ Type         │ Constraints        │
├─────────────────────────────────────────────────────┤
│ nim             │ VARCHAR(255) │ PRIMARY KEY        │
│ nama            │ VARCHAR(255) │ NOT NULL           │
│ jenis_kelamin   │ CHAR(1)      │ L or P             │
│ alamat          │ TEXT         │ NOT NULL           │
│ tanggal_lahir   │ DATE         │ NOT NULL           │
│ program_studi   │ VARCHAR(255) │ NOT NULL           │
│ angkatan        │ YEAR         │ NOT NULL           │
│ email           │ VARCHAR(255) │ UNIQUE, NOT NULL   │
│ status          │ VARCHAR(50)  │ Enum               │
│ agama           │ VARCHAR(50)  │ Enum               │
│ created_at      │ TIMESTAMP    │ Auto               │
│ updated_at      │ TIMESTAMP    │ Auto               │
└─────────────────────────────────────────────────────┘
```

---

## File Structure (Key Files)

```
tugas-api/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── MahasiswaWebController.php      ← Web Controller
│   │       └── Api/
│   │           └── MahasiswaController.php     ← API Controller
│   └── Models/
│       └── Mahasiswa.php                       ← Database Model
│
├── routes/
│   ├── web.php                                 ← Web Routes
│   └── api.php                                 ← API Routes
│
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php                   ← Base Template
│   │   └── mahasiswa/
│   │       ├── index.blade.php                 ← List View
│   │       ├── create.blade.php                ← Add Form
│   │       ├── edit.blade.php                  ← Edit Form
│   │       └── show.blade.php                  ← Detail View
│   ├── css/
│   │   └── app.css                             ← Tailwind CSS
│   └── js/
│       └── app.js                              ← JavaScript
│
├── database/
│   ├── migrations/
│   │   └── create_mahasiswas_table.php         ← Schema
│   └── seeders/
│       └── MahasiswaSeeder.php                 ← Dummy Data
│
├── .env                                        ← Configuration
├── vite.config.js                              ← Vite Config
└── package.json                                ← NPM Config
```

---

## Development Ports & Services

```
┌──────────────────────────────────────────────────┐
│  SERVICE               │  PORT  │  URL           │
├──────────────────────────────────────────────────┤
│  Vite Dev Server       │ 5173   │ localhost:5173 │
│  Laravel PHP Server    │ 8000   │ localhost:8000 │
│  MySQL Database        │ 3306   │ localhost:3306 │
│  phpMyAdmin (XAMPP)    │ 80     │ localhost/pma/ │
└──────────────────────────────────────────────────┘
```

---

## Tech Stack Summary

| Layer | Technology | Role |
|-------|-----------|------|
| **Backend** | Laravel 11 | Web framework & API |
| **Frontend** | Blade + Tailwind | Templates & Styling |
| **Build Tool** | Vite | Asset compilation |
| **Database** | MySQL | Data persistence |
| **Package Manager** | Composer (PHP) | PHP dependencies |
| **Build Tool** | NPM (Node) | JavaScript dependencies |

---

**This diagram helps you understand how all components work together!** 🎯
