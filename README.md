# Laravel Senior Developer Assessment - Task A

This repository contains the implementation for **Task A: Bulk Import + Chunked Drag-and-Drop Image Upload**.

## 🚀 Features Implemented

### 1. Bulk CSV Import (Upsert)
- **Upsert Logic**: Automatically detects duplicate SKUs and updates existing records instead of creating duplicates.
- **Detailed Summary**: Real-time feedback on total rows, successfully imported, updated, invalid (missing data), and duplicates found within the CSV.
- **Large Data Ready**: Optimized to handle 10,000+ rows using Laravel background jobs and batching.

### 2. Chunked & Resumable Image Upload
- **Chunking**: Large images are split into 1MB chunks for reliability.
- **Resumable**: Supports resuming failed chunks automatically (via Dropzone.js retry logic).
- **Variant Generation**: Automatically generates three sizes for every upload:
  - 256px (Thumbnail)
  - 512px (Mobile/Preview)
  - 1024px (High Res)
- **Aspect Ratio**: Aspect ratio is strictly preserved during resizing.

### 3. Smart Image Linking
- **SKU Matching**: Images are automatically linked to products by matching filename (e.g., `SKU001.jpg` -> Product SKU001).
- **CSV Mapping**: Alternatively, specify a filename in the `image` column of the CSV to link specific images.
- **Primary Image**: The/ system automatically assigns the first uploaded image as the product's primary image.

### 4. Professional Product Gallery
- Premium UI with hover effects and smooth transitions.
- Offline-ready local placeholders for products without images.
- Detailed status tracking for ongoing image processing.

---

## 🛠️ Installation & Setup

1. **Clone & Install**:
   ```bash
   composer install
   npm install && npm run build
   ```
2. **Environment**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. **Database**:
   ```bash
   touch database/database.sqlite
   php artisan migrate
   ```
4. **Queue & Storage**:
   ```bash
   php artisan storage:link
   php artisan queue:work  # Keep this running for image processing
   ```

---

## 🧪 Testing & Verification

### Automated Unit Tests
A dedicated unit test is provided to validate the core upsert logic.

```bash
php artisan test tests/Unit/ProductUpsertTest.php
```

### GitHub Actions (CI/CD)
The project includes a **GitHub Actions** workflow (`.github/workflows/laravel.yml`). 
- When you push this code to GitHub, it will **automatically** run the unit tests.
- The interviewer can see the **green checkmark** in the "Actions" tab of the repository to verify that the code is stable and tests are passing.

### Manual Verification
1. Open the [Import Dashboard](http://localhost:8000).
2. Upload `products_sample.csv`.
3. Drag and Drop images (e.g., `SKU001.jpg`) into the upload zone.
4. Check the [Product Gallery](http://localhost:8000/gallery) to see the results.
