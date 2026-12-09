# Sistem Temu Kembali Citra (CBIR) - Laravel & Python

Tugas Praktikum - Daniel Sinaga (TRMG 5B)

## Panduan Instalasi & Konfigurasi

### 1. Clone Repository
```bash
git clone https://github.com/sinaganiel/cbir-dbm5b.git
cd cbir-dbm5b
```

### 2. Setup Backend Laravel (dbm5b)
```bash
cd dbm5b
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan storage:link
```

### 3. Setup Service Ekstraksi Fitur Python (python-cbir)
```bash
cd ../python-cbir
python -m venv venv
venv\Scripts\activate
pip install -r requirements.txt
python app.py
```
