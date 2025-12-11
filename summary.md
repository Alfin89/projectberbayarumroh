# Umroh Management Website: Complete AI Agent Prompt

## Master Instruction for AI Agent

```
You are an expert Laravel developer tasked with creating a complete Umroh (Islamic pilgrimage) management website. This system will serve both as a public-facing website and administrative dashboard for managing pilgrimage services.

GENERATE A COMPLETE, PRODUCTION-READY UMROH MANAGEMENT WEBSITE WITH ALL FILES AND FUNCTIONALITY.

Technology Stack:
- Backend: Laravel 9.x (Full-stack, not API-only)
- Frontend: Blade templates with Tailwind CSS 3.x
- Database: MySQL
- Authentication: Laravel Breeze
- File Storage: Local storage for images
- Admin Panel: Custom Laravel admin dashboard
```

## Project Requirements Specification

### SYSTEM OVERVIEW
Create a comprehensive Umroh management system with:

**Public Website Features:**
- Homepage with hero section
- Paket Umroh & Haji listings
- Gallery with photo categories
- Blog/Articles system
- Registration form for Jamaah
- Contact information
- About Us page

**Admin Dashboard Features:**
- User management
- Paket management (CRUD)
- Jamaah management (CRUD)  
- Blog management (CRUD)
- Gallery management (CRUD)
- Dashboard analytics
- Settings management

### DATABASE SCHEMA SPECIFICATION

```sql
-- Users table (Laravel default + role)
users:
- id (bigint, primary key)
- name (varchar 255)
- email (varchar 255, unique)
- email_verified_at (timestamp, nullable)
- password (varchar 255)
- role (enum: 'admin', 'user', default 'user')
- phone (varchar 20, nullable)
- address (text, nullable)
- created_at, updated_at

-- Paket Umroh/Haji
pakets:
- id (bigint, primary key)
- nama_paket (varchar 255)
- jenis_paket (enum: 'umroh', 'haji')
- harga (decimal 15,2)
- durasi (varchar 100) // contoh: "10 Hari 9 Malam"
- keberangkatan (date)
- kuota (int)
- tersedia (int)
- deskripsi (text)
- fasilitas (text) // JSON or text
- image (varchar 255, nullable)
- status (enum: 'aktif', 'nonaktif', default 'aktif')
- created_at, updated_at

-- Jamaah (Pendaftar)
jamaahs:
- id (bigint, primary key)
- paket_id (bigint, foreign key)
- nama_lengkap (varchar 255)
- email (varchar 255)
- phone (varchar 20)
- alamat (text)
- jenis_kelamin (enum: 'L', 'P')
- tempat_lahir (varchar 255)
- tanggal_lahir (date)
- no_ktp (varchar 16)
- no_passport (varchar 20, nullable)
- status_pendaftaran (enum: 'pending', 'approved', 'rejected', default 'pending')
- tanggal_daftar (timestamp, default current_timestamp)
- keterangan (text, nullable)
- created_at, updated_at

-- Blog/Articles
blogs:
- id (bigint, primary key)
- user_id (bigint, foreign key) // author
- title (varchar 255)
- slug (varchar 255, unique)
- excerpt (text, nullable)
- content (longtext)
- image (varchar 255, nullable)
- status (enum: 'draft', 'published', default 'draft')
- published_at (timestamp, nullable)
- created_at, updated_at

-- Gallery
galleries:
- id (bigint, primary key)
- title (varchar 255)
- description (text, nullable)
- image (varchar 255)
- kategori (enum: 'umroh', 'haji', 'fasilitas', 'kegiatan')
- status (enum: 'aktif', 'nonaktif', default 'aktif')
- created_at, updated_at

-- Settings (untuk konfigurasi website)
settings:
- id (bigint, primary key)
- key (varchar 255, unique)
- value (text)
- description (text, nullable)
- created_at, updated_at
```

### FRONTEND DESIGN SPECIFICATIONS

**Design Theme:**
- Islamic/Arabic inspired design
- Color palette: Green (#22C55E), Gold (#F59E0B), White, Dark Gray
- Clean, modern, and professional
- Mobile-first responsive design

**Required Pages:**

#### Public Pages:
1. **Homepage (welcome)**
   - Hero section dengan video/image background
   - Paket unggulan (featured packages)
   - Statistik (jamaah terlayani, tahun berpengalaman, dll)
   - Testimonial section
   - Latest blog posts

2. **Paket Umroh & Haji**
   - Filter berdasarkan jenis (umroh/haji), harga, durasi
   - Card design untuk setiap paket
   - Detail paket dengan modal/dedicated page
   - Tombol daftar langsung

3. **Gallery**
   - Grid layout dengan lightbox
   - Filter berdasarkan kategori
   - Lazy loading untuk performance

4. **Blog**
   - List view dengan pagination
   - Category filter
   - Search functionality
   - Single blog post view

5. **Daftar Jamaah**
   - Form pendaftaran dengan validation
   - File upload untuk dokumen
   - Success/thank you page

6. **About Us**
   - Company profile
   - Vision & Mission
   - Team members
   - Achievements/certifications

7. **Contact**
   - Contact form
   - Map integration (optional)
   - Office information

#### Admin Dashboard Pages:
1. **Dashboard**
   - Statistics cards (total jamaah, paket, blog posts, etc.)
   - Recent registrations
   - Charts (monthly registrations, popular packages)

2. **Paket Management**
   - CRUD operations
   - Image upload
   - Status management
   - Kuota tracking

3. **Jamaah Management**
   - List all registrations
   - Filter by status, paket, date
   - Approve/reject functionality
   - Export to Excel/PDF

4. **Blog Management**
   - CRUD operations
   - Rich text editor (TinyMCE/CKEditor)
   - SEO fields (meta title, description)
   - Draft/publish system

5. **Gallery Management**
   - Upload multiple images
   - Categorization
   - Bulk operations

6. **Users Management**
   - User roles (admin/user)
   - CRUD operations

7. **Settings**
   - Website configuration
   - Contact information
   - Social media links

### TECHNICAL REQUIREMENTS

#### Laravel Backend:
```
app/
├── Http/
│   ├── Controllers/
│   │   ├── HomeController.php
│   │   ├── PaketController.php
│   │   ├── JamaahController.php
│   │   ├── BlogController.php
│   │   ├── GalleryController.php
│   │   └── Admin/
│   │       ├── DashboardController.php
│   │       ├── PaketController.php
│   │       ├── JamaahController.php
│   │       ├── BlogController.php
│   │       ├── GalleryController.php
│   │       ├── UserController.php
│   │       └── SettingController.php
│   ├── Requests/
│   │   ├── StorePaketRequest.php
│   │   ├── StoreJamaahRequest.php
│   │   └── StoreBlogRequest.php
│   └── Middleware/
│       └── AdminMiddleware.php
├── Models/
│   ├── User.php
│   ├── Paket.php
│   ├── Jamaah.php
│   ├── Blog.php
│   ├── Gallery.php
│   └── Setting.php
└── View/Components/
    ├── Layout/
    │   ├── App.php
    │   └── Admin.php
    └── Card/
        └── Paket.php
```

#### Blade Views Structure:
```
resources/views/
├── layouts/
│   ├── app.blade.php (public layout)
│   ├── admin.blade.php (admin layout)
│   └── guest.blade.php (auth pages)
├── components/
│   ├── navigation.blade.php
│   ├── footer.blade.php
│   ├── paket-card.blade.php
│   └── admin/
│       ├── sidebar.blade.php
│       └── header.blade.php
├── public/
│   ├── welcome.blade.php (homepage)
│   ├── paket/
│   │   ├── index.blade.php
│   │   └── show.blade.php
│   ├── gallery/
│   │   └── index.blade.php
│   ├── blog/
│   │   ├── index.blade.php
│   │   └── show.blade.php
│   ├── jamaah/
│   │   ├── create.blade.php
│   │   └── success.blade.php
│   ├── about.blade.php
│   └── contact.blade.php
└── admin/
    ├── dashboard.blade.php
    ├── paket/
    │   ├── index.blade.php
    │   ├── create.blade.php
    │   ├── edit.blade.php
    │   └── show.blade.php
    ├── jamaah/
    │   ├── index.blade.php
    │   └── show.blade.php
    ├── blog/
    │   ├── index.blade.php
    │   ├── create.blade.php
    │   ├── edit.blade.php
    │   └── show.blade.php
    ├── gallery/
    │   ├── index.blade.php
    │   ├── create.blade.php
    │   └── edit.blade.php
    ├── users/
    │   ├── index.blade.php
    │   ├── create.blade.php
    │   └── edit.blade.php
    └── settings/
        └── index.blade.php
```

### ROUTING SPECIFICATION

```php
// Web Routes (routes/web.php)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/paket', [PaketController::class, 'index'])->name('paket.index');
Route::get('/paket/{paket}', [PaketController::class, 'show'])->name('paket.show');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{blog}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/daftar-jamaah', [JamaahController::class, 'create'])->name('jamaah.create');
Route::post('/daftar-jamaah', [JamaahController::class, 'store'])->name('jamaah.store');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('paket', Admin\PaketController::class);
    Route::resource('jamaah', Admin\JamaahController::class);
    Route::resource('blog', Admin\BlogController::class);
    Route::resource('gallery', Admin\GalleryController::class);
    Route::resource('users', Admin\UserController::class);
    Route::get('/settings', [Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [Admin\SettingController::class, 'update'])->name('settings.update');
    
    // Special routes
    Route::patch('/jamaah/{jamaah}/approve', [Admin\JamaahController::class, 'approve'])->name('jamaah.approve');
    Route::patch('/jamaah/{jamaah}/reject', [Admin\JamaahController::class, 'reject'])->name('jamaah.reject');
    Route::get('/export/jamaah', [Admin\JamaahController::class, 'export'])->name('jamaah.export');
});

// Auth Routes (Laravel Breeze)
require __DIR__.'/auth.php';
```

### TAILWIND CSS STYLING GUIDELINES

**Color Palette:**
```css
primary: #22C55E (green-500)
secondary: #F59E0B (amber-500)  
accent: #10B981 (emerald-500)
neutral: #6B7280 (gray-500)
```

**Component Classes:**
```css
/* Custom CSS untuk website */
.btn-primary: bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg
.btn-secondary: bg-amber-500 hover:bg-amber-600 text-white px-6 py-3 rounded-lg
.card: bg-white rounded-lg shadow-md border border-gray-200
.hero-section: bg-gradient-to-r from-green-500 to-emerald-500
```

### FUNCTIONALITY REQUIREMENTS

#### Authentication & Authorization:
- Laravel Breeze for authentication
- Role-based access (admin/user)
- Admin middleware protection
- Password reset functionality

#### File Upload:
- Image upload for pakets, blogs, gallery
- File validation (size, type)
- Image optimization/resizing
- Storage in public/storage

#### Search & Filter:
- Paket search by name, price range
- Blog search by title, content
- Gallery filter by category
- Jamaah filter by status, date

#### Data Export:
- Export jamaah data to Excel/PDF
- Print-friendly views
- Backup functionality

#### Email Notifications:
- Welcome email for new jamaah
- Admin notification for new registrations
- Status change notifications

### SEEDERS & SAMPLE DATA

```php
// Database Seeders dengan sample data realistis
UserSeeder: 1 admin user, 5 regular users
PaketSeeder: 10 paket umroh, 5 paket haji
BlogSeeder: 15 artikel tentang umroh/haji
GallerySeeder: 30 images dengan berbagai kategori
JamaahSeeder: 25 pendaftar dengan status berbeda
SettingSeeder: Basic website settings
```

### VALIDATION RULES

```php
// Paket validation
'nama_paket' => 'required|string|max:255',
'jenis_paket' => 'required|in:umroh,haji',
'harga' => 'required|numeric|min:0',
'durasi' => 'required|string|max:100',
'keberangkatan' => 'required|date|after:today',
'kuota' => 'required|integer|min:1',
'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'

// Jamaah validation
'nama_lengkap' => 'required|string|max:255',
'email' => 'required|email|unique:jamaahs,email',
'phone' => 'required|string|max:20',
'no_ktp' => 'required|string|size:16|unique:jamaahs,no_ktp',
'tanggal_lahir' => 'required|date|before:-17 years'
```

### PERFORMANCE OPTIMIZATIONS

1. **Database Optimizations:**
   - Proper indexing on frequently queried columns
   - Eager loading for relationships
   - Query optimization for dashboard

2. **Frontend Optimizations:**
   - Image lazy loading
   - Tailwind CSS purging
   - Minification of assets

3. **Caching:**
   - View caching for static pages
   - Query caching for statistics
   - File caching for uploaded images

### SECURITY REQUIREMENTS

1. **Input Sanitization:**
   - XSS protection
   - CSRF tokens
   - SQL injection prevention

2. **File Upload Security:**
   - File type validation
   - Size limitations
   - Secure file naming

3. **Authentication Security:**
   - Rate limiting for login attempts
   - Secure password hashing
   - Session management

## GENERATION INSTRUCTIONS

**GENERATE ALL FILES WITH:**

1. **Complete Laravel application** with all MVC components
2. **All Blade templates** with proper Tailwind CSS styling
3. **Database migrations** with proper relationships
4. **Seeders** with realistic Indonesian sample data
5. **Form validation** with proper error handling
6. **Image upload functionality** with file management
7. **Admin dashboard** with full CRUD operations
8. **Responsive design** for all screen sizes
9. **Authentication system** with role-based access
10. **Search and filter** functionality

**SPECIFIC REQUIREMENTS:**
- All text content in Bahasa Indonesia
- Islamic-themed design elements
- Mobile-responsive tables and forms
- Breadcrumb navigation
- Flash messages for user feedback
- Proper error handling
- SEO-friendly URLs
- Clean, maintainable code structure

**OUTPUT FORMAT:**
Generate complete, working Laravel application with all files, properly structured and ready to run after `composer install` and database setup.

**QUALITY ASSURANCE:**
- PSR-12 compliant PHP code
- Semantic HTML structure  
- Accessible forms and navigation
- Cross-browser compatible CSS
- Proper data validation
- Security best practices implemented
